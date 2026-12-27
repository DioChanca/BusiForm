<?php

use App\Models\RegistoAuditoria;
use App\Models\Utilizador;
use App\Support\ExecutarCopia;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

Artisan::command('busiform:copia', function () {
    $copia = ExecutarCopia::executar('automatica');
    $copia->estado === 'concluida' ? $this->info('Cópia concluída: storage/app/'.$copia->caminho) : $this->error((string) $copia->mensagem);

    return $copia->estado === 'concluida' ? 0 : 1;
})->purpose('Cria uma cópia de segurança da base de dados e dos ficheiros');

Artisan::command('busiform:limpar-auditoria', function () {
    $this->info(RegistoAuditoria::where('created_at', '<', now()->subYear())->delete().' registo(s) com mais de 1 ano removido(s).');
})->purpose('Remove os registos de auditoria com mais de 1 ano');

Artisan::command('busiform:repor-palavra-passe', function () {
    $conta = Utilizador::whereIn('perfil', ['gestor', 'administrador'])->where('email', $this->ask('Email da conta'))->first();

    if (! $conta) {
        $this->error('Não existe uma conta ativa de gestor ou administrador com esse email.');

        return 1;
    }

    $password = (string) $this->secret('Nova palavra-passe');
    $validador = Validator::make(['password' => $password], ['password' => ['required', 'max:72', Password::min(8)->mixedCase()->numbers()->symbols()]]);

    if ($validador->fails()) {
        $this->error($validador->errors()->first());

        return 1;
    }

    if ($password !== (string) $this->secret('Confirma a nova palavra-passe')) {
        $this->error('A confirmação não coincide.');

        return 1;
    }

    $conta->update(['password' => $password, 'alterar_password' => false, 'password_temporaria_expira_em' => null, 'tentativas_login' => 0, 'bloqueado_ate' => null]);
    $this->info('Palavra-passe alterada.');

    return 0;
})->purpose('Repõe a palavra-passe do gestor ou de um administrador');

// Precisa de uma tarefa do sistema a executar "php artisan schedule:run" todos os minutos.
Schedule::command('busiform:copia')->dailyAt('02:00')->timezone('Europe/Lisbon');
Schedule::command('busiform:limpar-auditoria')->dailyAt('03:00')->timezone('Europe/Lisbon');
