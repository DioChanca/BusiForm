<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Documento;
use App\Models\Subsecao;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PesquisaController extends Controller
{
    /** Procura pelo nome da subsecção ou do documento, só no que a pessoa pode ver. */
    public function index(Request $request)
    {
        $dados = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'departamento' => ['nullable', 'integer'],
            'desde' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $pesquisa = trim($dados['q'] ?? '');
        $utilizador = $request->user();
        $subsecoes = $documentos = collect();

        if ($pesquisa !== '') {
            $termo = '%'.addcslashes($pesquisa, '%_\\').'%';
            $desde = isset($dados['desde']) ? Carbon::parse($dados['desde'], 'Europe/Lisbon')->startOfDay()->utc() : null;
            $filtrar = fn ($consulta) => $consulta->with('departamento')
                ->when($dados['departamento'] ?? null, fn ($q, $id) => $q->where('departamento_id', $id))
                ->when($desde, fn ($q) => $q->where('created_at', '>=', $desde))
                ->limit(50)->get();

            $subsecoes = $filtrar(Subsecao::acessivelA($utilizador)->where('nome', 'like', $termo)->orderBy('nome'));
            $documentos = $filtrar(Documento::acessivelA($utilizador)->whereNull('arquivado_em')->where('titulo', 'like', $termo)->orderBy('titulo'));
        }

        return view('pesquisa', [
            'pesquisa' => $pesquisa,
            'subsecoes' => $subsecoes,
            'documentos' => $documentos,
            'departamentos' => Departamento::orderBy('nome')->pluck('nome', 'id'),
        ]);
    }
}
