<?php

namespace App\Http\Controllers;

use App\Models\RegistoAuditoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RegistoAuditoriaController extends Controller
{
    public function index(Request $request)
    {
        $dados = $request->validate(['acao' => ['nullable', Rule::in(array_keys(RegistoAuditoria::ACOES))]]);

        return view('auditoria.registos.index', [
            'items' => RegistoAuditoria::auditavelPor($request->user())->with('ator.departamento')
                ->when($dados['acao'] ?? null, fn ($q, $acao) => $q->where('acao', $acao))
                ->latest('created_at')->latest('id')->paginate(20)->withQueryString(),
        ]);
    }

    public function show(Request $request, RegistoAuditoria $registoAuditoria)
    {
        abort_unless(RegistoAuditoria::auditavelPor($request->user())->whereKey($registoAuditoria->id)->exists(), 403);

        return view('auditoria.registos.show', ['item' => $registoAuditoria]);
    }
}
