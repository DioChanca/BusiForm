<?php

namespace App\Support;

use App\Models\Departamento;
use App\Models\Subsecao;
use App\Models\Utilizador;

/** Departamentos e subsecções da barra de navegação, só com o que a pessoa pode abrir. */
final class Navegacao
{
    public static function para(?Utilizador $utilizador): array
    {
        if (! $utilizador) {
            return ['departamentos' => collect(), 'porPai' => collect(), 'subsecaoAtual' => null, 'departamentoAtual' => null];
        }

        $subsecoes = Subsecao::acessivelA($utilizador)
            ->orderBy('ordem')->orderBy('nome')
            ->get(['id', 'nome', 'departamento_id', 'subsecao_pai_id']);

        $subsecao = request()->route('subsecao');
        $departamento = request()->route('departamento');

        return [
            'departamentos' => Departamento::orderBy('nome')->get(['id', 'nome']),
            // As de primeiro nível ficam em "d<departamento>"; as outras, no id da subsecção de cima.
            'porPai' => $subsecoes->groupBy(fn (Subsecao $s) => $s->subsecao_pai_id ?? 'd'.$s->departamento_id),
            'subsecaoAtual' => $subsecao instanceof Subsecao ? $subsecao->id : null,
            'departamentoAtual' => $subsecao instanceof Subsecao ? $subsecao->departamento_id
                : ($departamento instanceof Departamento ? $departamento->id : null),
        ];
    }
}
