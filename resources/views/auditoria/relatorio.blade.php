<!doctype html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <title>Relatório de auditoria {{ $de->emLisboa('Y-m-d') }} a {{ $ate->emLisboa('Y-m-d') }}</title>
    <style>
        body { font: 14px/1.5 system-ui, sans-serif; color: #1e293b; max-width: 720px; margin: 32px auto; padding: 0 24px; }
        h1 { font-size: 22px; margin: 0; } h2 { font-size: 15px; margin: 24px 0 6px; }
        table { width: 100%; border-collapse: collapse; } td { border-top: 1px solid #cbd5e1; padding: 5px 0; } td:last-child { text-align: right; font-weight: 600; }
        button { margin-top: 16px; padding: 8px 16px; font: inherit; } @media print { button, .ajuda { display: none; } }
    </style>
</head>
<body>
    <h1>Relatório de auditoria</h1>
    <p>{{ $de->emLisboa('d/m/Y') }} a {{ $ate->emLisboa('d/m/Y') }} · {{ auth()->user()->perfil === 'gestor' ? 'Administradores' : 'Departamentos' }} · Gerado por {{ auth()->user()->nome }} em {{ now()->emLisboa() }}</p>
    <button onclick="window.print()">Imprimir ou guardar em PDF</button>
    <p class="ajuda">Na janela de impressão, escolhe «Guardar como PDF».</p>
    @include('auditoria.dados')
</body>
</html>
