<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Ticket;
use App\Models\Utilizador;
use App\Support\CicloTicket;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TicketController extends Controller
{
    /** Só imagens, até 5 MB cada. */
    public const REGRAS_ANEXOS = [
        'anexos' => ['nullable', 'array', 'max:5'],
        'anexos.*' => ['file', 'mimetypes:image/png,image/jpeg,application/pdf', 'extensions:png,jpg,jpeg,pdf', 'max:5120'],
    ];

    public function index(Request $request)
    {
        $dados = $request->validate(['estado' => ['nullable', Rule::in(['aberto', 'pendente', 'fechado'])]]);
        $utilizador = $request->user();
        $consulta = Ticket::with('departamentoDestino', 'responsavel.departamento', 'destinatarios.departamento')
            ->when($dados['estado'] ?? null, fn ($q, $estado) => $q->where('estado', $estado));

        // O gestor e o administrador acompanham o estado de todos os pedidos.
        if (! in_array($utilizador->perfil, ['gestor', 'administrador'], true)) {
            $consulta->envolvendo($utilizador);
        }

        return view('tickets.index', ['items' => $consulta->latest()->latest('id')->paginate(20)->withQueryString()]);
    }

    public function create(Request $request)
    {
        return view('tickets.form', [
            'departamentos' => Departamento::orderBy('nome')->pluck('nome', 'id'),
            'utilizadores' => Utilizador::opcoes(Utilizador::whereKeyNot($request->user()->id)),
            'equipamentos' => $request->user()->equipamentosAtivos()->with('tipo')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $utilizador = $request->user();
        $dados = $request->validate([
            'assunto' => ['required', 'string', 'max:200'],
            'descricao' => ['required', 'string', 'max:20000'],
            'departamento_destino_id' => ['nullable', 'required_without:destinatarios', Rule::exists('departamentos', 'id')->withoutTrashed()],
            'destinatarios' => ['nullable', 'array', 'max:50'],
            'destinatarios.*' => ['integer', 'distinct', Rule::notIn([$utilizador->id]), Rule::exists('utilizadores', 'id')->withoutTrashed()],
            'prazo_em' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:'.now('Europe/Lisbon')->toDateString()],
            'equipamentos' => ['nullable', 'array'],
            'equipamentos.*' => ['integer', Rule::in($utilizador->equipamentosAtivos()->pluck('equipamentos.id'))],
        ] + self::REGRAS_ANEXOS, [
            'departamento_destino_id.required_without' => 'Escolhe um departamento, uma ou mais pessoas, ou ambos.',
            'prazo_em.after_or_equal' => 'A data limite não pode ser anterior a hoje.',
        ]);

        $ticket = DB::transaction(function () use ($request, $utilizador, $dados) {
            $ticket = Ticket::abrir($utilizador, [
                'assunto' => $dados['assunto'],
                'descricao' => $dados['descricao'],
                'departamento_destino_id' => $dados['departamento_destino_id'] ?? null,
                // O prazo termina no fim do dia escolhido, na hora de Lisboa.
                'prazo_em' => isset($dados['prazo_em']) ? Carbon::parse($dados['prazo_em'], 'Europe/Lisbon')->endOfDay()->utc() : null,
            ]);
            $ticket->destinatarios()->sync($dados['destinatarios'] ?? []);
            $ticket->equipamentos()->sync($dados['equipamentos'] ?? []);
            $ticket->guardarAnexos($request->file('anexos', []));

            return $ticket;
        });

        $this->avisar($ticket->quemTrata(), 'Novo pedido: '.$ticket->assunto, 'tickets.show', $ticket);

        return redirect()->route('tickets.show', $ticket)->with('status', 'Pedido enviado.');
    }

    public function show(Ticket $ticket)
    {
        $this->authorize('view', $ticket);

        return view('tickets.show', [
            'item' => $ticket->load('autor.departamento', 'responsavel.departamento', 'destinatarios.departamento', 'departamentoDestino'),
            'utilizadores' => Utilizador::opcoes(Utilizador::whereNotIn('id', array_filter([auth()->id(), $ticket->autor_id]))),
            'departamentos' => Departamento::orderBy('nome')->pluck('nome', 'id'),
        ]);
    }

    public function assume(Request $request, Ticket $ticket)
    {
        $this->tratar($ticket, fn (Ticket $t) => $t->update(['responsavel_id' => $request->user()->id]));
        $this->avisar([$ticket->autor], $request->user()->nome.' está a tratar o teu pedido: '.$ticket->assunto, 'tickets.show', $ticket);

        return back()->with('status', 'Ficaste responsável por este pedido.');
    }

    /** Indica ao autor o que falta para o pedido avançar. */
    public function pending(Request $request, Ticket $ticket)
    {
        $dados = $request->validate(['falta' => ['required', 'string', 'max:20000']], ['falta.required' => 'Indica o que falta para o pedido avançar.']);

        $this->tratar($ticket, function (Ticket $t) use ($request, $dados) {
            $t->update(['estado' => $this->transitar($t, 'pendente'), 'responsavel_id' => $request->user()->id]);
            $t->mensagens()->create(['autor_id' => $request->user()->id, 'conteudo' => $dados['falta']]);
        });
        $this->avisar([$ticket->autor], 'Falta informação no teu pedido: '.$ticket->assunto, 'tickets.show', $ticket);

        return back()->with('status', 'Pedido marcado como pendente.');
    }

    public function resume(Ticket $ticket)
    {
        $this->tratar($ticket, fn (Ticket $t) => $t->update(['estado' => $this->transitar($t, 'aberto')]));
        $this->avisar([$ticket->autor], 'O teu pedido voltou a ser tratado: '.$ticket->assunto, 'tickets.show', $ticket);

        return back()->with('status', 'Pedido novamente aberto.');
    }

    public function transfer(Request $request, Ticket $ticket)
    {
        $dados = $request->validate([
            'responsavel_id' => ['nullable', 'required_without:departamento_destino_id', 'prohibits:departamento_destino_id', Rule::notIn([$ticket->autor_id, $request->user()->id]), Rule::exists('utilizadores', 'id')->withoutTrashed()],
            'departamento_destino_id' => ['nullable', Rule::exists('departamentos', 'id')->withoutTrashed()],
        ], [
            'responsavel_id.required_without' => 'Escolhe a pessoa ou o departamento que vai receber o pedido.',
            'responsavel_id.prohibits' => 'Escolhe só uma pessoa ou só um departamento.',
        ]);

        $this->tratar($ticket, function (Ticket $t) use ($dados) {
            if ($dados['responsavel_id'] ?? null) {
                $t->destinatarios()->syncWithoutDetaching([$dados['responsavel_id']]);
                $t->update(['responsavel_id' => $dados['responsavel_id']]);
            } else {
                $t->destinatarios()->detach();
                $t->update(['responsavel_id' => null, 'departamento_destino_id' => $dados['departamento_destino_id']]);
            }
            $this->auditar('ticket.transferido', $t, ['numero' => $t->numero] + $dados);
        });

        $ticket->refresh();
        $this->avisar($ticket->quemTrata(), 'Recebeste um pedido transferido: '.$ticket->assunto, 'tickets.show', $ticket);
        $this->avisar([$ticket->autor], 'O teu pedido foi transferido: '.$ticket->assunto, 'tickets.show', $ticket);

        return redirect()->route('tickets.index')->with('status', 'Pedido transferido.');
    }

    public function close(Request $request, Ticket $ticket)
    {
        $this->tratar($ticket, function (Ticket $t) use ($request) {
            $t->update(['estado' => $this->transitar($t, 'fechado'), 'fechado_em' => now(), 'responsavel_id' => $request->user()->id]);
            $this->auditar('ticket.fechado', $t, ['numero' => $t->numero]);
        });
        $this->avisar([$ticket->autor], 'O teu pedido foi fechado: '.$ticket->assunto, 'tickets.show', $ticket);

        return back()->with('status', 'Pedido fechado.');
    }

    /** Bloqueia o pedido, para duas pessoas não o tratarem ao mesmo tempo. */
    private function tratar(Ticket $ticket, Closure $acao): void
    {
        DB::transaction(function () use ($ticket, $acao) {
            $atual = Ticket::whereKey($ticket->id)->lockForUpdate()->firstOrFail();
            $this->authorize('tratar', $atual);
            $acao($atual);
        });
    }

    private function transitar(Ticket $ticket, string $destino): string
    {
        try {
            return CicloTicket::transitar($ticket->estado, $destino);
        } catch (\DomainException) {
            throw ValidationException::withMessages(['estado' => 'O pedido já não está num estado que permita esta ação.']);
        }
    }
}
