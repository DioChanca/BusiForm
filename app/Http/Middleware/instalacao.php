<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Utilizador;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class EnsureInstalled
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            // A instalação fica concluída quando existe pelo menos uma conta local.
            $isInstalled = Schema::hasTable('utilizadores') && Utilizador::query()->exists();

            // Se NÃO estiver instalado e NÃO estivermos na rota de instalação, redireciona para /install
            if (!$isInstalled && !$request->is('install*')) {
                return redirect('/install');
            }

            // Se JÁ estiver instalado e tentarmos aceder a /install, redireciona para o login
            if ($isInstalled && $request->is('install*')) {
                return redirect('/login');
            }

        } catch (\Exception $e) {
            // Se houver erro de ligação à BD ou tabela emfalta, força a ir para o install
            if (!$request->is('install*')) {
                return redirect('/install');
            }
        }

        return $next($request);
    }
}
