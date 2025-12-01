<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Chamados</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 4px; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h2>Relatório de Chamados</h2>
    <p>Gerado em: {{ $geradoEm }}</p>
    <p>Total de chamados: {{ $total }}</p>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Protocolo</th>
            <th>Prontuário</th>
            <th>Solicitante</th>
            <th>Leito/Unidade</th>
            <th>Prioridade</th>
            <th>Status</th>
            <th>Início coleta</th>
            <th>Fim coleta</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($itens as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->protocolo }}</td>
                <td>{{ $c->prontuario }}</td>
                <td>{{ $c->solicitante_nome }}</td>
                <td>{{ $c->leito_unidade }}</td>
                <td>{{ $c->prioridade }}</td>
                <td>{{ $c->status }}</td>
                <td>{{ optional($c->inicio_coleta_at)->format('d/m/Y H:i') }}</td>
                <td>{{ optional($c->fim_coleta_at)->format('d/m/Y H:i') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
