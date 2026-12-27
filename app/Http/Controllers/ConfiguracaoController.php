<?php

namespace App\Http\Controllers;

use App\Models\Configuracao;
use App\Models\Dispositivo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ConfiguracaoController extends Controller
{
    public function edit()
    {
        return view('configuracao', ['valores' => Configuracao::site()]);
    }

    public function update(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:60'],
            'cor' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'logotipo' => ['nullable', 'file', 'mimetypes:image/png,image/jpeg,image/svg+xml', 'extensions:png,jpg,jpeg,svg', 'max:5120'],
            'icone' => ['nullable', 'file', 'mimetypes:image/png,image/x-icon,image/vnd.microsoft.icon', 'extensions:png,ico', 'max:1024'],
            'exigir_dispositivo' => ['nullable', 'boolean'],
            'repor' => ['nullable', 'boolean'],
        ]);

        $exigir = $request->boolean('exigir_dispositivo');

        if ($exigir && ! Dispositivo::permite($request, $request->user())) {
            return back()->withInput()->withErrors(['exigir_dispositivo' => 'Ativa esta opção no próprio servidor ou num dispositivo já aprovado e associado a ti; caso contrário ficavas sem acesso.']);
        }

        $valores = Configuracao::site();
        $antigos = [];

        foreach (['logotipo', 'icone'] as $campo) {
            $novo = $request->file($campo)?->store('marca', 'local');

            if ($novo || $request->boolean('repor')) {
                $antigos[] = $valores[$campo];
                $valores[$campo] = $novo;
            }
        }

        $cor = strtolower($dados['cor']);
        $valores['nome'] = $dados['nome'];
        $valores['cor'] = $request->boolean('repor') || $cor === '#0758a3' ? null : $cor;
        $valores['exigir_dispositivo'] = $exigir;

        Configuracao::updateOrCreate(['chave' => 'site'], ['valor' => $valores]);
        Storage::disk('local')->delete(array_filter($antigos));

        return redirect()->route('configuracao.edit')->with('status', 'Configuração guardada.');
    }

    /** Logótipo e ícone, também usados antes de iniciar sessão. */
    public function marca(string $tipo)
    {
        $caminho = Configuracao::site()[$tipo];
        abort_unless($caminho && Storage::disk('local')->exists($caminho), 404);

        return response()->file(Storage::disk('local')->path($caminho), [
            'Content-Type' => match (pathinfo($caminho, PATHINFO_EXTENSION)) {
                'svg' => 'image/svg+xml',
                'png' => 'image/png',
                'ico' => 'image/x-icon',
                default => 'image/jpeg',
            },
            // Impede a execução de scripts num SVG aberto diretamente.
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; sandbox",
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
