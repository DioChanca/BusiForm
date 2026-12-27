<?php

use App\Http\Controllers\AutorizacaoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConfiguracaoController;
use App\Http\Controllers\CopiaSegurancaController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\AnexoController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\EquipamentoController;
use App\Http\Controllers\DispositivoController;
use App\Http\Controllers\TipoEquipamentoController;
use App\Http\Controllers\MemorandoController;
use App\Http\Controllers\RamoMemorandoController;
use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\InstalacaoController;
use App\Http\Controllers\NotificacaoController;
use App\Http\Controllers\PesquisaController;
use App\Http\Controllers\PoliticaController;
use App\Http\Controllers\PedidoPerfilController;
use App\Http\Controllers\PrivacidadeController;
use App\Http\Controllers\RegistoAuditoriaController;
use App\Http\Controllers\ReparacaoController;
use App\Http\Controllers\SubsecaoController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketMensagemController;
use App\Http\Controllers\UtilizadorController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest')->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/recuperar-acesso', [AuthController::class, 'showRecovery'])->name('password.request');
Route::post('/recuperar-acesso', [AuthController::class, 'requestRecovery'])->name('password.email');

Route::get('/install', [InstalacaoController::class, 'show'])->name('install');
Route::get('/install/configuracao', [InstalacaoController::class, 'configuracao'])->name('install.configuracao');
Route::get('/install/gestor', [InstalacaoController::class, 'gestor'])->name('install.gestor');
Route::post('/install/gestor', [InstalacaoController::class, 'guardarGestor'])->name('install.gestor.store');
Route::get('/install/concluido', [InstalacaoController::class, 'concluido'])->name('install.concluido');
Route::post('/install', [InstalacaoController::class, 'store'])->name('install.store');
Route::get('/privacidade', [PrivacidadeController::class, 'index'])->name('privacidade');
Route::get('/marca/{tipo}', [ConfiguracaoController::class, 'marca'])->whereIn('tipo', ['logotipo', 'icone'])->name('site.marca');

// O middleware "perfil" limita a área; as Policies limitam cada registo.
Route::middleware(['auth', \App\Http\Middleware\ExigirNovaPassword::class])->group(function () {
    Route::get('/', [InicioController::class, 'index'])->name('home');
    Route::get('/empresa', [EmpresaController::class, 'index'])->middleware('perfil:gestor,administrador,chefe_departamento,consultor')->name('empresa.index');

    Route::get('/pesquisa', [PesquisaController::class, 'index'])->name('pesquisa.index');

    Route::get('/palavra-passe', [\App\Http\Controllers\PasswordController::class, 'edit'])->name('password.change');
    Route::put('/palavra-passe', [\App\Http\Controllers\PasswordController::class, 'update'])->name('password.update');
    Route::resource('departamentos', DepartamentoController::class)->except('show')->middleware('perfil:administrador');
    Route::resource('departamentos', DepartamentoController::class)->only('show')->middleware('perfil:administrador,chefe_departamento,departamento,consultor');
    Route::patch('/utilizadores/{utilizador}/password', [UtilizadorController::class, 'resetPassword'])->middleware('perfil:gestor,administrador')->name('utilizadores.password');
    Route::resource('utilizadores', UtilizadorController::class)
        ->parameters(['utilizadores' => 'utilizador'])
        ->middleware('perfil:gestor,administrador');
    Route::patch('/utilizadores/{utilizador}/reativar', [UtilizadorController::class, 'reactivate'])
        ->withTrashed()
        ->middleware('perfil:gestor,administrador')
        ->name('utilizadores.reativar');
    Route::get('/perfil', [UtilizadorController::class, 'showProfile'])->name('perfil.show');
    Route::get('/perfil/foto', [UtilizadorController::class, 'photo'])->name('perfil.foto');
    Route::put('/perfil', [UtilizadorController::class, 'requestProfileUpdate'])->name('perfil.update');
    Route::get('/pedidos-perfil', [PedidoPerfilController::class, 'index'])->name('pedidos-perfil.index');
    Route::get('/pedidos-perfil/{pedidoPerfil}', [PedidoPerfilController::class, 'show'])->name('pedidos-perfil.show');
    Route::get('/pedidos-perfil/{pedidoPerfil}/foto', [PedidoPerfilController::class, 'foto'])->name('pedidos-perfil.foto');
    Route::patch('/pedidos-perfil/{pedidoPerfil}/decisao', [PedidoPerfilController::class, 'decide'])->name('pedidos-perfil.decide');
    // O chefe (e o administrador, na Administração) cria e remove; o departamento só edita o conteúdo.
    Route::resource('subsecoes', SubsecaoController::class)->parameters(['subsecoes' => 'subsecao'])
        ->only(['create', 'store', 'destroy'])->middleware('perfil:chefe_departamento,administrador');
    Route::resource('subsecoes', SubsecaoController::class)->parameters(['subsecoes' => 'subsecao'])
        ->only(['edit', 'update'])->middleware('perfil:chefe_departamento,administrador,departamento');
    Route::resource('subsecoes', SubsecaoController::class)->parameters(['subsecoes' => 'subsecao'])
        ->only(['index', 'show']);
    Route::resource('documentos', DocumentoController::class)->except(['index', 'show'])->middleware('perfil:administrador,departamento,chefe_departamento');
    Route::resource('documentos', DocumentoController::class)->only(['index', 'show']);
    Route::get('/documentos/{documento}/ficheiro', [DocumentoController::class, 'ficheiro'])->name('documentos.ficheiro');
    Route::post('/documentos/{documento}/autorizacoes', [AutorizacaoController::class, 'documento'])->name('documentos.autorizacoes.store');
    Route::get('/subsecoes/{subsecao}/imagens/{imagem}', [SubsecaoController::class, 'imagem'])->where('imagem', \App\Support\TextoRico::NOME_IMAGEM)->name('subsecoes.imagem');
    Route::post('/subsecoes/{subsecao}/autorizacoes', [AutorizacaoController::class, 'subsecao'])->name('subsecoes.autorizacoes.store');
    Route::post('/politicas/{politica}/autorizacoes', [AutorizacaoController::class, 'politica'])->name('politicas.autorizacoes.store');
    Route::delete('/autorizacoes/{autorizacao}', [AutorizacaoController::class, 'destroy'])
        ->name('autorizacoes.destroy');

    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/mensagens', [TicketMensagemController::class, 'store'])->name('tickets.mensagens.store');
    Route::post('/tickets/{ticket}/assumir', [TicketController::class, 'assume'])->name('tickets.assumir');
    Route::post('/tickets/{ticket}/pendente', [TicketController::class, 'pending'])->name('tickets.pendente');
    Route::post('/tickets/{ticket}/retomar', [TicketController::class, 'resume'])->name('tickets.retomar');
    Route::post('/tickets/{ticket}/transferir', [TicketController::class, 'transfer'])->name('tickets.transferir');
    Route::post('/tickets/{ticket}/fechar', [TicketController::class, 'close'])->name('tickets.fechar');
    Route::get('/anexos/{anexo}', [AnexoController::class, 'show'])->name('anexos.show');

    Route::get('/notificacoes', [NotificacaoController::class, 'index'])->name('notificacoes.index');
    Route::patch('/notificacoes/lidas', [NotificacaoController::class, 'markAllRead'])->name('notificacoes.lidas');
    Route::patch('/notificacoes/{notificacao}/lida', [NotificacaoController::class, 'markRead'])->name('notificacoes.lida');
    Route::get('/auditoria', [AuditoriaController::class, 'index'])->name('auditoria.index')->middleware('perfil:gestor,administrador');
    Route::post('/auditoria/exportar-pdf', [AuditoriaController::class, 'exportPdf'])->name('auditoria.exportar-pdf')->middleware('perfil:gestor,administrador');
    Route::get('/auditoria/registos', [RegistoAuditoriaController::class, 'index'])->name('auditoria.registos.index')->middleware('perfil:gestor,administrador');
    Route::get('/auditoria/registos/{registoAuditoria}', [RegistoAuditoriaController::class, 'show'])->name('auditoria.registos.show')->middleware('perfil:gestor,administrador');

    Route::get('/configuracao', [ConfiguracaoController::class, 'edit'])->middleware('perfil:gestor')->name('configuracao.edit');
    Route::put('/configuracao', [ConfiguracaoController::class, 'update'])->middleware('perfil:gestor')->name('configuracao.update');
    Route::get('/copias-seguranca', [CopiaSegurancaController::class, 'index'])->middleware('perfil:gestor')->name('copias-seguranca.index');
    Route::post('/copias-seguranca', [CopiaSegurancaController::class, 'store'])->middleware('perfil:gestor')->name('copias-seguranca.store');

    Route::resource('politicas', PoliticaController::class)->except(['index', 'show'])->middleware('perfil:administrador,chefe_departamento');
    Route::resource('politicas', PoliticaController::class)->only(['index', 'show'])->middleware('perfil:administrador,chefe_departamento,departamento,consultor');
    Route::resource('tipos-equipamento', TipoEquipamentoController::class)->parameters(['tipos-equipamento' => 'tipoEquipamento'])->middleware('perfil:gestor');
    Route::resource('equipamentos', EquipamentoController::class)->middleware('perfil:gestor');
    Route::get('/equipamentos/{equipamento}/fatura', [EquipamentoController::class, 'fatura'])->middleware('perfil:gestor')->name('equipamentos.fatura');
    Route::post('/equipamentos/{equipamento}/utilizadores', [EquipamentoController::class, 'associar'])->middleware('perfil:gestor')->name('equipamentos.utilizadores.store');
    Route::delete('/equipamentos/{equipamento}/todo-departamento', [EquipamentoController::class, 'desassociarDepartamento'])->middleware('perfil:gestor')->name('equipamentos.departamento.destroy');
    Route::delete('/equipamentos/{equipamento}/utilizadores/{utilizador}', [EquipamentoController::class, 'desassociar'])->middleware('perfil:gestor')->name('equipamentos.utilizadores.destroy');
    Route::post('/equipamentos/{equipamento}/reparacoes', [ReparacaoController::class, 'store'])->middleware('perfil:gestor')->name('equipamentos.reparacoes.store');
    Route::patch('/equipamentos/{equipamento}/reparacoes/concluir', [ReparacaoController::class, 'concluir'])->middleware('perfil:gestor')->name('equipamentos.reparacoes.concluir');
    Route::resource('dispositivos', DispositivoController::class)->middleware('perfil:gestor');
    Route::get('/memorandos/pesquisa', [MemorandoController::class, 'search'])->name('memorandos.search');
    Route::resource('memorandos', MemorandoController::class);
    Route::post('/memorandos/{memorando}/participantes', [MemorandoController::class, 'invite'])->name('memorandos.participantes.store');
    Route::delete('/memorandos/{memorando}/participantes/{participante}', [MemorandoController::class, 'removeParticipant'])->name('memorandos.participantes.destroy');
    Route::get('/memorandos/{memorando}/versao', [MemorandoController::class, 'versao'])->name('memorandos.versao');
    Route::post('/memorandos/{memorando}/fixar', [MemorandoController::class, 'finalize'])->name('memorandos.finalizar');
    Route::post('/memorandos/{memorando}/ramos', [RamoMemorandoController::class, 'store'])->name('memorandos.ramos.store');
    Route::put('/memorandos/{memorando}/ramos/{ramo}', [RamoMemorandoController::class, 'update'])->name('memorandos.ramos.update');
});
