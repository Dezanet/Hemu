<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Protocolo</th>
            <th>Prontuário</th>
            <th>Setor</th>
            <th>Prioridade</th>
            <th>Status</th>
            <th>Início coleta</th>
            <th>Fim coleta</th>
        </tr>
    </thead>
    <tbody>
        @foreach($chamados as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->protocolo }}</td>
                <td>{{ $c->prontuario }}</td>
                <td>{{ $c->leito_unidade }}</td>
                <td>{{ $c->prioridade }}</td>
                <td>{{ $c->status }}</td>
                <td>{{ optional($c->inicio_coleta_at)->format('d/m/Y H:i') }}</td>
                <td>{{ optional($c->fim_coleta_at)->format('d/m/Y H:i') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
