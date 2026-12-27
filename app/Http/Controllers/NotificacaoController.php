<?php

namespace App\Http\Controllers;

use App\Models\Notificacao;
use Illuminate\Http\Request;

class NotificacaoController extends Controller
{
    public function index(Request $request)
    {
        return view('notificacoes.index', ['items' => $request->user()->notifications()->paginate(20)]);
    }

    /** Marca como lida e abre a página a que a notificação se refere. */
    public function markRead(Request $request, Notificacao $notificacao)
    {
        abort_unless($notificacao->notifiable_type === $request->user()->getMorphClass() && (int) $notificacao->notifiable_id === $request->user()->id, 403);
        $notificacao->markAsRead();

        return redirect()->to($notificacao->data['url'] ?? route('notificacoes.index'));
    }

    public function markAllRead(Request $request)
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return redirect()->route('notificacoes.index');
    }
}
