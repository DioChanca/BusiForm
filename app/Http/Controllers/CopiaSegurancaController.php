<?php

namespace App\Http\Controllers;

use App\Models\CopiaSeguranca;
use App\Support\ExecutarCopia;
use Illuminate\Http\Request;

class CopiaSegurancaController extends Controller
{
    public function index()
    {
        return view('copias.index', ['items' => CopiaSeguranca::latest()->latest('id')->paginate(20)]);
    }

    public function store(Request $request)
    {
        $copia = ExecutarCopia::executar('manual', $request->user()->id);

        return $copia->estado === 'concluida'
            ? redirect()->route('copias-seguranca.index')->with('status', 'Cópia de segurança concluída.')
            : redirect()->route('copias-seguranca.index')->withErrors(['copia' => $copia->mensagem]);
    }
}
