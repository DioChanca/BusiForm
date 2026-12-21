@extends('layouts.app')
@section('title', 'O teu departamento')
@section('content')
@include('users._dashboard', ['profile' => 'Editor', 'heading' => 'O teu departamento', 'description' => 'Mantém a informação do departamento organizada e acompanha os pedidos que lhe são dirigidos.', 'areas' => [['title' => 'Subsecções', 'description' => 'Organizar páginas e conteúdos do departamento.', 'url' => '/subsecoes', 'icon' => '▱'], ['title' => 'Documentos', 'description' => 'Publicar, substituir e consultar o arquivo.', 'url' => '/documentos', 'icon' => '▤'], ['title' => 'Pedidos recebidos', 'description' => 'Responder e acompanhar tickets do departamento.', 'url' => '/tickets', 'icon' => '◷'], ['title' => 'Equipamentos', 'description' => 'Consultar equipamentos associados ao departamento.', 'url' => '/equipamentos', 'icon' => '▣'], ['title' => 'Memorandos', 'description' => 'Ler memorandos partilhados e deixar sugestões.', 'url' => '/memorandos', 'icon' => '▧']]])
@endsection
