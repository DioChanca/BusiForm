@props(['nome', 'rotulo', 'html'])
@php
    $botoes = [
        [['formatBlock', 'p', 'Texto', 'Texto normal'], ['formatBlock', 'h2', 'Título', 'Título'], ['formatBlock', 'h3', 'Subtítulo', 'Subtítulo']],
        [['bold', '', 'N', 'Negrito'], ['italic', '', 'I', 'Itálico'], ['underline', '', 'S', 'Sublinhado']],
        [['insertUnorderedList', '', '• Lista', 'Lista com pontos'], ['insertOrderedList', '', '1. Lista', 'Lista numerada'], ['formatBlock', 'blockquote', '❝', 'Citação']],
        [['ligacao', '', 'Ligação', 'Inserir ligação'], ['imagem', '', 'Imagem', 'Inserir imagem']],
        [['undo', '', '↶', 'Anular'], ['redo', '', '↷', 'Refazer'], ['removeFormat', '', 'Limpar', 'Limpar formatação']],
    ];
    $estilos = ['bold' => 'font-extrabold', 'italic' => 'italic', 'underline' => 'underline'];
@endphp
<div data-editor>
    <p class="text-sm font-semibold" id="editor-{{ $nome }}">{{ $rotulo }}</p>
    <div class="mt-1 rounded-xl border border-slate-300 bg-white focus-within:border-teal-600">
        <div role="toolbar" aria-label="Formatação" class="flex flex-wrap items-center gap-1 rounded-t-xl border-b border-slate-200 bg-slate-50 p-1.5">
            @foreach ($botoes as $grupo)
            @foreach ($grupo as [$comando, $valor, $texto, $ajuda])
            <button type="button" data-comando="{{ $comando }}" data-valor="{{ $valor }}" title="{{ $ajuda }}" aria-label="{{ $ajuda }}" class="min-h-8 min-w-8 rounded-lg px-2 text-xs text-slate-700 hover:bg-slate-200 aria-pressed:bg-teal-100 aria-pressed:text-teal-800 {{ $estilos[$comando] ?? 'font-semibold' }}">{{ $texto }}</button>
            @endforeach
            @unless ($loop->last)<span class="mx-0.5 h-5 w-px bg-slate-300" aria-hidden="true"></span>@endunless
            @endforeach
            <input type="file" accept="image/*" multiple hidden data-ficheiro>
        </div>
        <div data-area contenteditable="true" role="textbox" aria-multiline="true" aria-labelledby="editor-{{ $nome }}" class="texto-rico max-h-[60vh] min-h-64 overflow-y-auto px-4 py-3 text-sm leading-6 focus:outline-none">{!! $html !!}</div>
    </div>
    <p data-aviso role="alert" class="mt-1 text-xs font-semibold text-rose-700" hidden></p>
    <p class="mt-1 text-xs text-slate-500">Podes colar ou arrastar imagens para o texto. São reduzidas automaticamente e só as vê quem tem acesso à subsecção.</p>
    <noscript><p class="mt-1 text-xs text-rose-700">Para alterar o texto é preciso ter o JavaScript ligado.</p></noscript>
    <textarea name="{{ $nome }}" hidden>{{ $html }}</textarea>
</div>