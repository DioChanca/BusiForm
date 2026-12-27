<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\PedidoPerfil;
use App\Models\Utilizador;
use App\Support\FotoPerfil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UtilizadorController extends Controller
{
    public function index()
    {
        $consulta = Utilizador::withTrashed()->with('departamento')->orderBy('nome');

        if (auth()->user()->perfil !== 'gestor') {
            $consulta->whereIn('perfil', $this->perfisGeridos());
        }

        return view('utilizadores.index', ['utilizadores' => $consulta->paginate(20), 'geridos' => $this->perfisGeridos()]);
    }

    public function showProfile()
    {
        return view('perfil', [
            'item' => auth()->user(),
            'pendente' => auth()->user()->pedidosPerfil()->where('estado', 'pendente')->first(),
        ]);
    }

    public function photo(Request $request)
    {
        $caminho = $request->user()->foto_path;
        abort_unless($caminho && Storage::disk('local')->exists($caminho), 404);

        return response()->file(Storage::disk('local')->path($caminho), ['Cache-Control' => 'private, max-age=3600']);
    }

    /** As alterações só entram em vigor depois de aprovadas. */
    public function requestProfileUpdate(Request $request)
    {
        $utilizador = $request->user();
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('utilizadores')->ignore($utilizador)],
            'telefone' => ['nullable', 'string', 'max:40'],
            'foto' => ['nullable', 'file', 'mimetypes:image/png,image/jpeg', 'extensions:png,jpg,jpeg', 'max:2048', 'dimensions:max_width=6000,max_height=6000'],
        ]);

        if ($utilizador->pedidosPerfil()->where('estado', 'pendente')->exists()) {
            return back()->withErrors(['perfil' => 'Já tens um pedido à espera de aprovação.']);
        }

        $valores = array_filter(
            ['nome' => $dados['nome'], 'email' => $dados['email'], 'telefone' => $dados['telefone'] ?? null],
            fn ($valor, $campo) => $valor !== $utilizador->$campo,
            ARRAY_FILTER_USE_BOTH,
        );

        if ($request->hasFile('foto')) {
            $valores['foto_path'] = FotoPerfil::guardar($request->file('foto'));
        }

        if ($valores === []) {
            return back()->with('status', 'Não alteraste nenhum dado.');
        }

        $pedido = PedidoPerfil::create(['utilizador_id' => $utilizador->id, 'valores_propostos' => $valores]);
        $this->auditar('perfil.pedido', $utilizador, ['campos' => implode(', ', array_keys($valores))]);
        $this->avisar(
            Utilizador::whereIn('perfil', $utilizador->perfil === 'administrador' ? ['administrador', 'gestor'] : ['administrador'])->get(),
            $utilizador->nome.' pediu uma alteração de perfil', 'pedidos-perfil.show', $pedido,
        );

        return redirect()->route('perfil.show')->with('status', 'Pedido enviado para aprovação.');
    }

    public function create()
    {
        return $this->formulario(new Utilizador);
    }

    public function store(Request $request)
    {
        $password = $this->temporaria();
        $utilizador = Utilizador::create($this->validar($request) + $this->camposTemporarios($password));
        $this->auditar('utilizador.criado', $utilizador, ['conta' => $utilizador->nome_utilizador]);

        return $this->mostrarPassword($utilizador, $password);
    }

    public function show(Utilizador $utilizador)
    {
        return redirect()->route('utilizadores.edit', $utilizador);
    }

    public function edit(Utilizador $utilizador)
    {
        $this->garantirGestao($utilizador);

        return $this->formulario($utilizador);
    }

    public function update(Request $request, Utilizador $utilizador)
    {
        $this->garantirGestao($utilizador);
        $utilizador->update($this->validar($request, $utilizador));
        $this->auditar('utilizador.alterado', $utilizador, ['conta' => $utilizador->nome_utilizador]);

        return redirect()->route('utilizadores.index')->with('status', 'Conta atualizada.');
    }

    public function destroy(Utilizador $utilizador)
    {
        $this->garantirGestao($utilizador);
        $utilizador->delete();
        $this->auditar('utilizador.desativado', $utilizador, ['conta' => $utilizador->nome_utilizador]);

        return redirect()->route('utilizadores.index')->with('status', 'Conta desativada.');
    }

    public function reactivate(Utilizador $utilizador)
    {
        $this->garantirGestao($utilizador);

        if ($utilizador->departamento_id && ! $utilizador->departamento) {
            return back()->withErrors(['utilizador' => 'O departamento desta conta está arquivado.']);
        }

        if ($utilizador->perfil === 'chefe_departamento' && Utilizador::where('perfil', 'chefe_departamento')->where('departamento_id', $utilizador->departamento_id)->exists()) {
            return back()->withErrors(['utilizador' => 'Este departamento já tem um chefe.']);
        }

        $utilizador->restore();
        $this->auditar('utilizador.reativado', $utilizador, ['conta' => $utilizador->nome_utilizador]);

        return redirect()->route('utilizadores.index')->with('status', 'Conta reativada.');
    }

    public function resetPassword(Utilizador $utilizador)
    {
        // O gestor pode redefinir qualquer conta; o administrador só as que gere.
        abort_if($utilizador->perfil === 'gestor', 403);
        if (auth()->user()->perfil !== 'gestor') {
            $this->garantirGestao($utilizador);
        }

        $password = $this->temporaria();
        $utilizador->update($this->camposTemporarios($password) + ['tentativas_login' => 0, 'bloqueado_ate' => null]);
        $this->auditar('utilizador.password', $utilizador, ['conta' => $utilizador->nome_utilizador]);

        return $this->mostrarPassword($utilizador, $password);
    }

    private function perfisGeridos(): array
    {
        return auth()->user()->perfil === 'gestor' ? ['administrador'] : ['chefe_departamento', 'departamento', 'consultor'];
    }

    private function garantirGestao(Utilizador $utilizador): void
    {
        abort_unless(in_array($utilizador->perfil, $this->perfisGeridos(), true), 403);
    }

    private function formulario(Utilizador $utilizador)
    {
        return view('utilizadores.form', [
            'utilizador' => $utilizador,
            'perfis' => $this->perfisGeridos(),
            'departamentos' => Departamento::orderBy('nome')->get(),
        ]);
    }

    private function validar(Request $request, ?Utilizador $utilizador = null): array
    {
        return $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'nome_utilizador' => ['required', 'string', 'regex:/^\S{4,30}$/u', Rule::unique('utilizadores')->ignore($utilizador)],
            'email' => ['required', 'email', 'max:255', Rule::unique('utilizadores')->ignore($utilizador)],
            'telefone' => ['nullable', 'string', 'max:40'],
            'perfil' => ['required', Rule::in($this->perfisGeridos())],
            'departamento_id' => array_merge(
                ['nullable', 'required_if:perfil,chefe_departamento,departamento,consultor', Rule::exists('departamentos', 'id')->withoutTrashed()],
                // Um único chefe ativo por departamento.
                $request->input('perfil') === 'chefe_departamento'
                    ? [Rule::unique('utilizadores', 'departamento_id')->where('perfil', 'chefe_departamento')->whereNull('deleted_at')->ignore($utilizador)]
                    : [],
            ),
        ], [
            'departamento_id.unique' => 'Este departamento já tem um chefe.',
        ]);
    }

    private function temporaria(): string
    {
        return 'Bf#7'.Str::random(8);
    }

    private function camposTemporarios(string $password): array
    {
        return ['password' => $password, 'alterar_password' => true, 'password_temporaria_expira_em' => now()->addDay()];
    }

    private function mostrarPassword(Utilizador $utilizador, string $password)
    {
        return redirect()->route('utilizadores.index')
            ->with('temporaria', "Palavra-passe temporária de {$utilizador->nome_utilizador}: {$password} (só aparece agora e expira em 24 horas)");
    }
}
