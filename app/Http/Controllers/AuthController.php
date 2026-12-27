<?php

namespace App\Http\Controllers;

use App\Models\Configuracao;
use App\Models\Dispositivo;
use App\Models\Ticket;
use App\Models\Utilizador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    private const MAX_TENTATIVAS = 5;
    private const MINUTOS_BLOQUEIO = 15;

    public function login(Request $request)
    {
        $dados = $request->validate([
            'identificador' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'identificador.required' => 'Indica o email ou o nome de utilizador.',
            'password.required' => 'Indica a palavra-passe.',
        ]);

        // As contas desativadas (soft delete) ficam automaticamente de fora.
        $encontrado = Utilizador::where('email', $dados['identificador'])->first()
            ?? Utilizador::where('nome_utilizador', $dados['identificador'])->first();

        $utilizador = $encontrado ? DB::transaction(function () use ($encontrado, $dados) {
            $conta = Utilizador::whereKey($encontrado->id)->lockForUpdate()->first();

            if (! $conta || $conta->bloqueado_ate?->isFuture()) {
                return null;
            }

            if (! Hash::check($dados['password'], $conta->password)) {
                $this->registarFalha($conta);

                return null;
            }

            if ($conta->alterar_password && $conta->password_temporaria_expira_em?->isPast()) {
                return null;
            }

            $conta->update(['tentativas_login' => 0, 'bloqueado_ate' => null]);

            return $conta;
        }) : null;

        // A mensagem é sempre igual, para não revelar que contas existem.
        if (! $utilizador) {
            return back()
                ->withErrors(['identificador' => 'Não foi possível iniciar sessão. Confirma os dados. Após 5 tentativas falhadas, a conta fica bloqueada durante 15 minutos.'])
                ->onlyInput('identificador');
        }

        if (Configuracao::site()['exigir_dispositivo'] && ! Dispositivo::permite($request, $utilizador)) {
            return back()->withErrors(['identificador' => $this->recusarDispositivo($request, $utilizador)])->onlyInput('identificador');
        }

        Auth::login($utilizador);
        $request->session()->regenerate();
        Dispositivo::where('endereco_ip', $request->ip())->update(['ultimo_acesso_em' => now()]);
        $this->auditar('sessao.iniciada', $utilizador);

        return redirect()->intended(route('home'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /** Um dispositivo desconhecido fica pendente e o gestor é avisado uma vez. */
    private function recusarDispositivo(Request $request, Utilizador $utilizador): string
    {
        $dispositivo = Dispositivo::createOrFirst(['endereco_ip' => $request->ip()], [
            'nome_dispositivo' => 'Detetado no login de '.$utilizador->nome_utilizador,
            'estado' => 'pendente',
        ]);

        if ($dispositivo->wasRecentlyCreated) {
            $this->avisar(Utilizador::where('perfil', 'gestor')->get(), 'Dispositivo por aprovar: '.$dispositivo->endereco_ip, 'dispositivos.show', $dispositivo);
        }

        return $dispositivo->estado === 'pendente'
            ? 'Este equipamento está à espera de aprovação do gestor.'
            : 'Este equipamento não está autorizado para a tua conta. Fala com o gestor.';
    }

    private function registarFalha(Utilizador $conta): void
    {
        $tentativas = $conta->tentativas_login + 1;

        if ($tentativas < self::MAX_TENTATIVAS) {
            $conta->update(['tentativas_login' => $tentativas]);

            return;
        }

        $conta->update(['tentativas_login' => 0, 'bloqueado_ate' => now()->addMinutes(self::MINUTOS_BLOQUEIO)]);

        $gestor = Utilizador::where('perfil', 'gestor')->first();

        if (! $gestor || $gestor->is($conta)) {
            return;
        }

        $ticket = Ticket::abrir($conta, [
            'assunto' => 'Conta bloqueada por tentativas de login falhadas',
            'descricao' => 'A conta "'.$conta->nome_utilizador.'" falhou '.self::MAX_TENTATIVAS.' tentativas seguidas de login.',
        ]);
        $ticket->destinatarios()->syncWithoutDetaching([$gestor->id]);
        $this->avisar([$gestor], 'Conta bloqueada: '.$conta->nome_utilizador, 'tickets.show', $ticket);
    }

    public function showRecovery() { return view('auth.recuperar'); }
    public function requestRecovery(Request $request)
    {
        $id = $request->validate(['identificador' => ['required', 'string', 'max:255']])['identificador'];

        $conta = Utilizador::where('email', $id)->first()
            ?? Utilizador::where('nome_utilizador', $id)->first();

        if ($conta && $conta->perfil !== 'gestor') {
            $this->criarTicketRecuperacao($conta);
        }

        // Resposta sempre igual, para não revelar que contas existem.
        return back()->with('status', 'Se a conta existir, o pedido foi enviado ao administrador.');
    }

    private function criarTicketRecuperacao(Utilizador $conta): void
    {
        $assunto = 'Esqueci-me da palavra-passe';

        // Só um pedido em aberto por conta.
        if (Ticket::where('autor_id', $conta->id)->where('assunto', $assunto)->where('estado', '!=', 'fechado')->exists()) {
            return;
        }

        // A conta de um administrador só pode ser redefinida pelo gestor.
        $destinatarios = Utilizador::where('perfil', $conta->perfil === 'administrador' ? 'gestor' : 'administrador')->pluck('id');

        if ($destinatarios->isEmpty()) {
            $destinatarios = Utilizador::where('perfil', 'gestor')->pluck('id');
        }

        $ticket = Ticket::abrir($conta, [
            'assunto' => $assunto,
            'descricao' => 'O utilizador "'.$conta->nome_utilizador.'" esqueceu-se da palavra-passe e pede uma nova.',
        ]);
        $ticket->destinatarios()->syncWithoutDetaching($destinatarios->all());
        $this->avisar($ticket->quemTrata(), 'Pedido de recuperação de acesso: '.$conta->nome_utilizador, 'tickets.show', $ticket);
    }
}
