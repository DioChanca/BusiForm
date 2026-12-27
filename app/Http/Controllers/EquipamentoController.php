<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Equipamento;
use App\Models\Reparacao;
use App\Models\TipoEquipamento;
use App\Models\Utilizador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EquipamentoController extends Controller
{
    public const ESTADOS = ['ativo', 'em_reparacao', 'armazem', 'abatido'];

    public function index()
    {
        return view('equipamentos.index', ['items' => Equipamento::with('tipo', 'departamento', 'utilizadoresAtivos.departamento', 'reparacaoAberta')->latest()->paginate(20)]);
    }

    public function create()
    {
        return $this->formulario(new Equipamento(['estado' => 'ativo']));
    }

    public function store(Request $request)
    {
        [$dados, $reparacao] = $this->validar($request);
        $associacao = $request->validate([
            'todo_departamento' => ['nullable', 'boolean'],
            'pessoas' => ['nullable', 'array', 'max:50'],
            'pessoas.*' => ['integer', 'distinct', Rule::exists('utilizadores', 'id')->withoutTrashed()],
        ]);
        $modo = TipoEquipamento::find($dados['tipo_equipamento_id'])->modo_associacao;
        $dados['todo_departamento'] = $request->boolean('todo_departamento');
        if ($dados['todo_departamento']) {
            $this->exigirDepartamento($modo, $dados['departamento_id'] ?? null, 'todo_departamento');
        }
        $pessoas = $dados['todo_departamento'] ? [] : ($associacao['pessoas'] ?? []);

        if (count($pessoas) > 1 && $modo === 'pessoa') {
            throw ValidationException::withMessages(['pessoas' => 'Este tipo de equipamento só pode ter uma pessoa associada.']);
        }

        $equipamento = DB::transaction(function () use ($request, $dados, $reparacao, $pessoas) {
            $equipamento = Equipamento::create($dados);
            $equipamento->utilizadores()->attach($pessoas, ['associado_por' => $request->user()->id, 'associado_em' => now()]);
            if ($reparacao) {
                $equipamento->enviarParaReparacao($reparacao, $request->user());
            }

            return $equipamento;
        });
        $this->guardarFatura($request, $equipamento);

        return redirect()->route('equipamentos.show', $equipamento)->with('status', 'Equipamento registado.');
    }

    public function show(Equipamento $equipamento)
    {
        return view('equipamentos.show', [
            'item' => $equipamento->load('tipo', 'departamento', 'utilizadoresAtivos.departamento', 'dispositivo', 'tickets', 'reparacoes', 'reparacaoAberta'),
            // Com departamento definido, só aparecem as pessoas desse departamento.
            'pessoas' => Utilizador::opcoes(Utilizador::whereNotIn('id', $equipamento->utilizadoresAtivos->modelKeys())
                ->when($equipamento->departamento_id, fn ($q, $id) => $q->where('departamento_id', $id))),
        ]);
    }

    public function edit(Equipamento $equipamento)
    {
        return $this->formulario($equipamento);
    }

    public function update(Request $request, Equipamento $equipamento)
    {
        [$dados, $reparacao] = $this->validar($request, $equipamento);

        if (TipoEquipamento::find($dados['tipo_equipamento_id'])->modo_associacao === 'pessoa' && ($equipamento->todo_departamento || $equipamento->utilizadoresAtivos()->count() > 1)) {
            throw ValidationException::withMessages(['tipo_equipamento_id' => 'Este tipo só aceita uma pessoa. Remove primeiro as associações a mais.']);
        }

        // Sem departamento, deixa de fazer sentido estar associado a todo ele.
        if (empty($dados['departamento_id'])) {
            $dados['todo_departamento'] = false;
        }

        DB::transaction(function () use ($request, $equipamento, $dados, $reparacao) {
            $equipamento->update($dados);
            if ($reparacao) {
                $equipamento->enviarParaReparacao($reparacao, $request->user());
            }
        });
        $this->guardarFatura($request, $equipamento);

        return redirect()->route('equipamentos.show', $equipamento)->with('status', 'Equipamento atualizado.');
    }

    public function destroy(Equipamento $equipamento)
    {
        DB::transaction(function () use ($equipamento) {
            DB::table('equipamento_utilizador')->where('equipamento_id', $equipamento->id)->whereNull('desassociado_em')->update(['desassociado_em' => now()]);
            $equipamento->reparacaoAberta()->update(['concluida_em' => now('Europe/Lisbon')->toDateString(), 'resultado' => 'Equipamento arquivado durante a reparação.']);
            $equipamento->delete();
        });

        return redirect()->route('equipamentos.index')->with('status', 'Equipamento arquivado.');
    }

    public function associar(Request $request, Equipamento $equipamento)
    {
        if ($request->input('utilizador_id') === 'departamento') {
            $this->exigirDepartamento($equipamento->tipo->modo_associacao, $equipamento->departamento_id, 'utilizador_id');
            DB::transaction(function () use ($equipamento) {
                $equipamento->update(['todo_departamento' => true]);
                DB::table('equipamento_utilizador')->where('equipamento_id', $equipamento->id)->whereNull('desassociado_em')->update(['desassociado_em' => now()]);
            });

            return back()->with('status', 'Equipamento associado a todo o departamento.');
        }

        $dados = $request->validate(['utilizador_id' => ['required', Rule::exists('utilizadores', 'id')->withoutTrashed()]]);

        DB::transaction(function () use ($request, $equipamento, $dados) {
            if (Equipamento::whereKey($equipamento->id)->lockForUpdate()->first()->todo_departamento) {
                throw ValidationException::withMessages(['utilizador_id' => 'O equipamento já está associado a todo o departamento.']);
            }
            $ativos = $equipamento->utilizadoresAtivos()->get();

            if ($ativos->contains('id', $dados['utilizador_id'])) {
                throw ValidationException::withMessages(['utilizador_id' => 'Esta pessoa já está associada ao equipamento.']);
            }
            if ($equipamento->tipo->modo_associacao === 'pessoa' && $ativos->isNotEmpty()) {
                throw ValidationException::withMessages(['utilizador_id' => 'Este tipo de equipamento só pode ter uma pessoa associada.']);
            }

            $equipamento->utilizadores()->attach($dados['utilizador_id'], ['associado_por' => $request->user()->id, 'associado_em' => now()]);
        });

        return back()->with('status', 'Pessoa associada ao equipamento.');
    }

    public function desassociar(Equipamento $equipamento, Utilizador $utilizador)
    {
        // Fecha a associação em vez de a apagar, para manter o histórico.
        $equipamento->utilizadoresAtivos()->updateExistingPivot($utilizador->id, ['desassociado_em' => now()]);

        return back()->with('status', 'Associação terminada.');
    }

    public function desassociarDepartamento(Equipamento $equipamento)
    {
        $equipamento->update(['todo_departamento' => false]);

        return back()->with('status', 'Associação terminada.');
    }

    private function exigirDepartamento(string $modo, ?int $departamento, string $campo): void
    {
        if ($modo !== 'departamento' || ! $departamento) {
            throw ValidationException::withMessages([$campo => 'Para associar todo o departamento, escolhe o departamento e um tipo de equipamento "de um departamento".']);
        }
    }

    public function fatura(Equipamento $equipamento)
    {
        $disco = Storage::disk('local');
        abort_unless($equipamento->fatura_caminho && $disco->exists($equipamento->fatura_caminho), 404);

        return response()->file($disco->path($equipamento->fatura_caminho), [
            'Content-Type' => $disco->mimeType($equipamento->fatura_caminho),
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /** Guarda a fatura nova ou retira a atual; o ficheiro anterior só é apagado depois. */
    private function guardarFatura(Request $request, Equipamento $equipamento): void
    {
        if (! $request->hasFile('fatura') && ! $request->boolean('retirar_fatura')) {
            return;
        }

        $anterior = $equipamento->fatura_caminho;
        $equipamento->update(['fatura_caminho' => $request->file('fatura')?->store('faturas', 'local')]);

        if ($anterior) {
            Storage::disk('local')->delete($anterior);
        }
    }

    private function formulario(Equipamento $equipamento)
    {
        return view('equipamentos.form', [
            'item' => $equipamento,
            'pessoas' => $equipamento->exists ? collect() : Utilizador::with('departamento')->orderBy('nome')->get(),
            'departamentos' => Departamento::orderBy('nome')->pluck('nome', 'id'),
            'tipos' => TipoEquipamento::where('ativo', true)->orWhere('id', $equipamento->tipo_equipamento_id)->orderBy('nome')->get(),
        ]);
    }

    /** Devolve os dados do equipamento e, se for para reparar, os da reparação. */
    private function validar(Request $request, ?Equipamento $equipamento = null): array
    {
        // Com uma reparação em curso, o estado só muda ao concluí-la.
        $emCurso = (bool) $equipamento?->reparacaoAberta()->exists();
        $regrasReparacao = ! $emCurso && $request->input('estado') === 'em_reparacao' ? Reparacao::regras() : [];
        $dados = $request->validate([
            'tipo_equipamento_id' => ['required', Rule::exists('tipos_equipamento', 'id')],
            'departamento_id' => ['nullable', Rule::exists('departamentos', 'id')->withoutTrashed()],
            'marca' => ['required', 'string', 'max:255'],
            'modelo' => ['nullable', 'string', 'max:255'],
            'numero_serie' => ['nullable', 'string', 'max:255', Rule::unique('equipamentos')->ignore($equipamento)->withoutTrashed()],
            'endereco_ip' => ['nullable', 'ip', Rule::unique('equipamentos')->ignore($equipamento)->withoutTrashed()],
            'estado' => $emCurso ? ['exclude'] : ['required', Rule::in(self::ESTADOS)],
            'data_aquisicao' => ['nullable', 'date'],
            'fornecedor' => ['nullable', 'string', 'max:255'],
            'garantia_ate' => ['nullable', 'date'],
            'fatura' => ['nullable', 'file', 'mimetypes:application/pdf,image/png,image/jpeg', 'extensions:pdf,png,jpg,jpeg', 'max:10240'],
            'retirar_fatura' => ['nullable', 'boolean'],
        ] + $regrasReparacao);

        return [
            array_diff_key($dados, ['fatura' => true, 'retirar_fatura' => true] + $regrasReparacao),
            array_intersect_key($dados, $regrasReparacao),
        ];
    }
}
