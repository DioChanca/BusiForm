@extends('layouts.app')
@section('title', 'O teu espaço')
@section('content')
@include('users._dashboard', ['profile' => 'Consultor', 'heading' => 'O teu espaço', 'description' => 'Encontra informação autorizada, acompanha os teus pedidos e consulta os equipamentos associados.', 'areas' => [['title' => 'Documentos', 'description' => 'Pesquisar e consultar ficheiros disponíveis para ti.', 'url' => '/documentos', 'icon' => '▤'], ['title' => 'Políticas', 'description' => 'Consultar informação e regras da empresa.', 'url' => '/politicas', 'icon' => '◫'], ['title' => 'Os meus pedidos', 'description' => 'Criar um pedido e acompanhar as respostas.', 'url' => '/tickets', 'icon' => '◷'], ['title' => 'Os meus equipamentos', 'description' => 'Ver os dispositivos associados ao teu perfil.', 'url' => '/equipamentos', 'icon' => '▣'], ['title' => 'Memorandos', 'description' => 'Consultar partilhas e propor alterações em ramos.', 'url' => '/memorandos', 'icon' => '▧']]])
@endsection
