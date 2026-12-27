<?php

namespace App\Http\Middleware;

use App\Models\Utilizador;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Database\SQLiteDatabaseDoesNotExistException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PDOException;
use Symfony\Component\HttpFoundation\Response;

class EncaminharInstalacao
{
    public function handle(Request $request, Closure $next): Response
    {
        $instalador = $request->is('install', 'install/*');
        if (! $instalador && (! $request->isMethod('GET') || ! $request->is('/', 'login'))) {
            return $next($request);
        }

        $temGestor = false;

        try {
            $instalado = Schema::hasTable('migrations')
                && Schema::hasTable('utilizadores')
                && (config('session.driver') !== 'database'
                    || Schema::hasTable(config('session.table', 'sessions')));
            if ($instalado) {
                $ficheiros = app('migrator')->getMigrationFiles(database_path('migrations'));
                $executadas = DB::table('migrations')->pluck('migration')->all();
                $instalado = count(array_diff(array_keys($ficheiros), $executadas)) === 0;
            }
            if ($instalado) {
                $temGestor = Utilizador::withTrashed()->where('perfil', 'gestor')->exists();
            }
        } catch (PDOException|SQLiteDatabaseDoesNotExistException $exception) {
            $instalado = false;
        }

        // 1. Sem base de dados preparada: só o assistente, e ainda sem a conta de Gestor.
        if (! $instalado && (! $instalador || $request->is('install/gestor', 'install/concluido'))) {
            return redirect()->route('install');
        }

        // 2. Base de dados pronta, mas sem Gestor: é obrigatório criar a conta.
        if ($instalado && ! $temGestor && ! $request->is('install/gestor')) {
            return redirect()->route('install.gestor');
        }

        // 3. Instalação completa: o assistente fica fechado.
        if ($temGestor && $instalador && ! $request->is('install/concluido')) {
            return redirect()->route('login');
        }

        if ($instalador) {
            // A instalação precisa de sessões antes de existir a tabela sessions.
            config(['session.driver' => 'file']);
        }

        return $next($request);
    }
}
