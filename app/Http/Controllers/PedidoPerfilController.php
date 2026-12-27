<?php

namespace App\Http\Controllers;

use App\Models\PedidoPerfil;
use App\Models\Utilizador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PedidoPerfilController extends Controller
{
    public function index(Request $request)
    {
        $utilizador = $request->user();

        $consulta = PedidoPerfil::with('utilizador.departamento')->orderByRaw("case when estado = 'pendente' then 0 else 1 end")->latest()->latest('id');

        if ($utilizador->perfil !== 'administrador') {
            $consulta->where(fn ($q) => $q->where('utilizador_id', $utilizador->id)
                ->when($utilizador->perfil === 'gestor', fn ($q) => $q->orWhereHas('utilizador', fn ($q) => $q->where('perfil', 'administrador'))));
        }

        return view('pedidos-perfil.index', ['items' => $consulta->paginate(20)]);
    }

    public function show(PedidoPerfil $pedidoPerfil)
    {
        $this->authorize('view', $pedidoPerfil);

        return view('pedidos-perfil.show', ['item' => $pedidoPerfil]);
    }

    public function foto(PedidoPerfil $pedidoPerfil)
    {
        $this->authorize('view', $pedidoPerfil);
        $caminho = $pedidoPerfil->valores_propostos['foto_path'] ?? null;
        abort_unless($caminho && Storage::disk('local')->exists($caminho), 404);

        return response()->file(Storage::disk('local')->path($caminho), ['Cache-Control' => 'private, no-store']);
    }

    public function decide(Request $request, PedidoPerfil $pedidoPerfil)
    {
        $dados = $request->validate([
            'estado' => ['required', Rule::in(['aprovado', 'recusado'])],
            'observacao' => ['nullable', 'required_if:estado,recusado', 'string', 'max:2000'],
        ], ['observacao.required_if' => 'Indica o motivo da recusa.']);

        $fotoSobrante = DB::transaction(function () use ($request, $pedidoPerfil, $dados) {
            $pedido = PedidoPerfil::whereKey($pedidoPerfil->id)->lockForUpdate()->firstOrFail();
            $this->authorize('decidir', $pedido);

            $conta = $pedido->utilizador;
            $valores = $pedido->valores_propostos;
            $sobrante = $valores['foto_path'] ?? null;

            if ($dados['estado'] === 'aprovado') {
                // O email pode ter sido ocupado depois de o pedido ser feito.
                if (isset($valores['email']) && Utilizador::withTrashed()->where('email', $valores['email'])->whereKeyNot($conta->id)->exists()) {
                    throw ValidationException::withMessages(['estado' => 'O email pedido já está a ser usado noutra conta.']);
                }
                $sobrante = isset($valores['foto_path']) ? $conta->foto_path : null;
                $conta->update($valores);
            }

            $pedido->update($dados + ['aprovador_id' => $request->user()->id, 'decidido_em' => now()]);
            $this->auditar('perfil.'.$dados['estado'], $conta, ['pedido' => $pedido->id]);
            $this->avisar([$conta], 'O teu pedido de alteração de perfil foi '.$dados['estado'], 'pedidos-perfil.show', $pedido);

            return $sobrante;
        });

        if ($fotoSobrante) {
            Storage::disk('local')->delete($fotoSobrante);
        }

        return redirect()->route('pedidos-perfil.index')->with('status', 'Pedido '.$dados['estado'].'.');
    }
}
