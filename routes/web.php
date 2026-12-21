<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('/login', 'auth.login')->name('login');
Route::view('/install', 'auth.setup')->name('install');


foreach ([
    'documentos' => 'Documentos',
    'politicas' => 'Políticas',
    'tickets' => 'Pedidos de suporte',
    'tickets/create' => 'Abrir pedido de suporte',
    'memorandos' => 'Memorandos',
    'equipamentos' => 'Equipamentos',
    'departamentos' => 'Departamentos',
    'auditoria' => 'Auditoria',
    'notificacoes' => 'Notificações',
    'administradores' => 'Administradores',
    'dispositivos' => 'Dispositivos',
    'copias-seguranca' => 'Cópias de segurança',
    'configuracao' => 'Personalização',
    'utilizadores' => 'Utilizadores',
    'subsecoes' => 'Subsecções',
    'recuperar-acesso' => 'Recuperar acesso',
] as $path => $section) {
    Route::view('/'.$path, 'placeholder', ['section' => $section]);
}
