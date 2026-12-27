<?php

namespace App\Http\Controllers;

use App\Models\Memorando;
use App\Models\RamoMemorando;
use Illuminate\Http\Request;

class RamoMemorandoController extends Controller
{
    /** Cada participante tem um único ramo: guardar de novo cria uma nova versão. */
    public function store(Request $request, Memorando $memorando)
    {
        $this->authorize('sugerir', $memorando);
        $dados = $request->validate(['conteudo' => ['required', 'string', 'max:100000']]);
        $participante = $memorando->participantes()->where('utilizador_id', $request->user()->id)->firstOrFail();

        $ramo = $memorando->ramos()->firstOrNew(['participante_id' => $participante->id]);
        $ramo->fill(['conteudo' => $dados['conteudo'], 'versao' => $ramo->exists ? $ramo->versao + 1 : 1])->save();

        $this->avisar([$memorando->autor], $request->user()->nome.' deixou sugestões em "'.$memorando->titulo.'"', 'memorandos.show', $memorando);

        return redirect()->route('memorandos.show', $memorando)->with('status', 'Sugestões guardadas no teu ramo.');
    }

    public function update(Request $request, Memorando $memorando, RamoMemorando $ramo)
    {
        abort_unless($ramo->memorando_id === $memorando->id, 404);
        abort_unless($ramo->participante->utilizador_id === $request->user()->id, 403);

        return $this->store($request, $memorando);
    }
}
