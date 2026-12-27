<?php

namespace App\Http\Controllers;

use App\Models\Configuracao;
use App\Models\Utilizador;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PDO;
use Throwable;

class InstalacaoController extends Controller
{
    public function show() { return view('instalacao.inicio'); }
    public function configuracao() { return view('auth.setup'); }

    public function gestor()
    {
        return view('instalacao.gestor');
    }

    public function guardarGestor(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nome' => ['required', 'string', 'max:255'],
            'nome_utilizador' => ['required', 'string', 'regex:/^\S{4,30}$/u'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:utilizadores,email'],
            'password' => ['required', 'string', 'max:72', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ], [
            'required' => 'Preenche o campo :attribute.',
            'max' => 'O campo :attribute é demasiado longo.',
            'email' => 'Indica um email válido.',
            'unique' => 'Este :attribute já está em uso.',
            'confirmed' => 'A confirmação da palavra-passe não coincide.',
            'nome_utilizador.regex' => 'O nome de utilizador deve ter entre 4 e 30 caracteres, sem espaços.',
            'password.min' => 'A palavra-passe deve ter pelo menos 8 caracteres.',
            'password.mixed' => 'A palavra-passe deve ter maiúsculas e minúsculas.',
            'password.numbers' => 'A palavra-passe deve ter pelo menos um número.',
            'password.symbols' => 'A palavra-passe deve ter pelo menos um carácter especial.',
        ], [
            'nome' => 'nome completo',
            'nome_utilizador' => 'nome de utilizador',
            'password' => 'palavra-passe',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput($request->except('password', 'password_confirmation'));
        }

        $dados = $validator->validated();

        // O bloqueio desta linha impede dois pedidos simultâneos de criarem dois Gestores.
        Configuracao::firstOrCreate(['chave' => 'instalacao_gestor']);

        $criado = DB::transaction(function () use ($dados) {
            Configuracao::where('chave', 'instalacao_gestor')->lockForUpdate()->first();

            if (Utilizador::withTrashed()->where('perfil', 'gestor')->exists()) {
                return false;
            }

            Utilizador::create($dados + ['perfil' => 'gestor', 'alterar_password' => false]);

            return true;
        });

        if (! $criado) {
            return redirect()->route('login');
        }

        return redirect()->route('install.concluido')->with('instalacao_concluida', true);
    }

    public function concluido(Request $request)
    {
        if (! $request->session()->get('instalacao_concluida')) {
            return redirect()->route('login');
        }

        return view('instalacao.concluida');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'db_host' => ['required', 'string', 'max:253', 'regex:/^[a-zA-Z0-9.:-]+$/'],
            'db_port' => ['required', 'integer', 'between:1,65535'],
            'db_database' => ['required', 'string', 'regex:/^[a-zA-Z0-9_]{1,64}$/'],
            'db_username' => ['required', 'string', 'max:255', 'not_regex:/[\x00-\x1F\x7F]/'],
            'db_password' => ['nullable', 'string', 'max:1024', 'not_regex:/[\x00-\x1F\x7F]/'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput($request->except('db_password'));
        }

        $dados = $validator->validated();
        $fase = 'ligacao';

        try {
            $env = base_path('.env');
            if (! is_file($env) || ! is_writable($env)) {
                return back()->withErrors(['instalacao' => 'O ficheiro .env precisa de existir e permitir escrita.'])
                    ->withInput($request->except('db_password'));
            }

            $pdo = new PDO(
                'mysql:host='.$dados['db_host'].';port='.$dados['db_port'].';charset=utf8mb4',
                $dados['db_username'],
                $dados['db_password'] ?? '',
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            $fase = 'criacao';
            $pdo->exec('CREATE DATABASE IF NOT EXISTS `'.$dados['db_database'].'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');

            $fase = 'configuracao';
            $this->guardarLigacao($env, $dados);
            Artisan::call('config:clear');
            config([
                'database.default' => 'mysql',
                'database.connections.mysql.url' => null,
                'database.connections.mysql.host' => $dados['db_host'],
                'database.connections.mysql.port' => $dados['db_port'],
                'database.connections.mysql.database' => $dados['db_database'],
                'database.connections.mysql.username' => $dados['db_username'],
                'database.connections.mysql.password' => $dados['db_password'] ?? '',
                'database.connections.mysql.unix_socket' => '',
            ]);
            DB::purge('mysql');

            $fase = 'migracoes';
            if (Artisan::call('migrate', ['--database' => 'mysql', '--force' => true, '--no-interaction' => true]) !== 0) {
                throw new \RuntimeException('Falha nas migrações: '.Artisan::output());
            }
        } catch (Throwable $exception) {
            if ($fase === 'migracoes') {
                report($exception);
            }
            $mensagem = match ($fase) {
                'ligacao' => 'Não foi possível ligar ao MySQL. Confirma o servidor, a porta e os dados de acesso.',
                'criacao' => 'Não foi possível criar a base de dados. Confirma o nome e as permissões no MySQL.',
                'configuracao' => 'Não foi possível guardar a ligação no ficheiro .env.',
                default => 'Não foi possível concluir as migrações. Consulta o registo da aplicação e a lista de migrações.',
            };

            if ($fase === 'migracoes' && app()->isLocal()) {
                $detalhe = $exception instanceof QueryException
                    ? ($exception->errorInfo[2] ?? 'Consulta de migração falhou.')
                    : $exception->getMessage();
                $mensagem .= ' Detalhe local: '.$detalhe;
            }

            return back()->withErrors(['instalacao' => $mensagem])->withInput($request->except('db_password'));
        }

        return redirect()->route('install.gestor')->with('instalacao_concluida', true);
    }

    private function guardarLigacao(string $ficheiro, array $dados): void
    {
        $conteudo = file_get_contents($ficheiro);
        if ($conteudo === false) {
            throw new \RuntimeException('Não foi possível ler o ficheiro.');
        }

        $valores = [
            'DB_CONNECTION' => 'mysql',
            'DB_URL' => '',
            'DB_HOST' => $dados['db_host'],
            'DB_PORT' => (string) $dados['db_port'],
            'DB_DATABASE' => $dados['db_database'],
            'DB_USERNAME' => $dados['db_username'],
            'DB_PASSWORD' => $dados['db_password'] ?? '',
            'DB_SOCKET' => '',
        ];

        foreach ($valores as $chave => $valor) {
            $linha = $chave.'="'.addcslashes($valor, "\\\"\$").'"';
            $padrao = '/^\h*(?:export\h+)?'.preg_quote($chave, '/').'\h*=.*$/m';
            if (preg_match($padrao, $conteudo)) {
                $conteudo = preg_replace_callback($padrao, fn () => $linha, $conteudo);
            } else {
                $conteudo = rtrim($conteudo).PHP_EOL.$linha.PHP_EOL;
            }
        }

        if (file_put_contents($ficheiro, $conteudo, LOCK_EX) === false) {
            throw new \RuntimeException('Não foi possível escrever o ficheiro.');
        }
    }
}
