<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    public function index(Request $request)
    {
        $dados = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $pesquisa = $dados['q'] ?? '';
        $utilizador = $request->user();

        $departamentos = Departamento::query()
            ->with(['subsecoes' => fn ($q) => $q->acessivelA($utilizador)->whereNull('subsecao_pai_id')->orderBy('ordem')->orderBy('nome')])
            ->when($pesquisa !== '', fn ($query) => $query->where('nome', 'like', '%'.addcslashes($pesquisa, '%_\\').'%'))
            ->orderBy('nome')
            ->paginate(20)
            ->withQueryString();

        return view('empresa.index', compact('departamentos', 'pesquisa'));
    }
}
