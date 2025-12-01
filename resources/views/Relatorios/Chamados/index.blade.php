@extends('layouts.app')

@section('content')
<div class="report-page">
    {{-- Cabeçalho --}}
    <div class="report-header">
        <div>
            <h1>Relatório de Chamados</h1>
        </div>

        <div class="report-header-actions">
            <a href="{{ route('gerente.dashboard') }}" class="back-btn">
                <span class="back-icon">‹</span>
                <span class="back-text">Voltar</span>
            </a>
        </div>
    </div>

  
    <div class="report-grid">

        <div class="card card-filtros">
            <div class="card-title">Filtros</div>

            <form method="GET" action="{{ route('relatorios.chamados.index') }}" class="filters-form">
                <div class="filters-row">
    <div class="field">
        <label>Status</label>
        <select name="status">
            <option value="">Todos</option>
            @foreach (['AGUARDANDO_COLETA' => 'Aguardando', 'COLETANDO' => 'Em coleta', 'FINALIZADO' => 'Finalizado'] as $value => $label)
                <option value="{{ $value }}" @selected(($f['status'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label>Prioridade</label>
        <select name="prioridade">
            <option value="">Todas</option>
            @foreach (['BAIXA' => 'Baixa', 'MEDIA' => 'Média', 'ALTA' => 'Alta', 'URGENTE' => 'Urgente'] as $value => $label)
                <option value="{{ $value }}" @selected(($f['prioridade'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label>Setor / Leito</label>
        <input type="text" name="setor" value="{{ $f['setor'] ?? '' }}" placeholder="Ex: UTI, Enfermaria...">
    </div>
</div>

<div class="filters-row">
    <div class="field">
        <label>Protocolo</label>
        <input type="text" name="protocolo" value="{{ $f['protocolo'] ?? '' }}" placeholder="Ex: HEMU-20251125-0001">
    </div>

    <div class="field">
        <label>Solicitante</label>
        <input type="text" name="solicitante_nome" value="{{ $f['solicitante_nome'] ?? '' }}" placeholder="Nome do solicitante">
    </div>

    <div class="field">
        <label>Data início (de)</label>
        <input type="date" name="data_inicio_de" value="{{ $f['data_inicio_de'] ?? '' }}">
    </div>

    <div class="field">
        <label>Data início (até)</label>
        <input type="date" name="data_inicio_ate" value="{{ $f['data_inicio_ate'] ?? '' }}">
    </div>

    <div class="field field-actions">
        <button type="submit" class="btn-primary">Filtrar</button>
        <a href="{{ route('relatorios.chamados.index') }}" class="btn-link">Limpar</a>
    </div>
</div>



                <div class="filters-row filters-exports">
                    <span>Exportar:</span>

                    <a href="{{ route('relatorios.chamados.export.csv', request()->query()) }}" class="btn-outline">
                        CSV
                    </a>

                    <a href="{{ route('relatorios.chamados.export.pdf', request()->query()) }}"
                       class="btn-outline"
                       target="_blank" rel="noopener">
                        PDF
                    </a>
                </div>
            </form>
        </div>

        {{-- Métricas --}}
        <div class="card card-metricas">
            <div class="card-title">Visão geral</div>

            <div class="metric-grid">
                <div class="metric-card">
                    <span class="metric-label">Total de chamados</span>
                    <span class="metric-value">{{ $total }}</span>
                </div>

                <div class="metric-card">
                    <span class="metric-label">Média de tempo (min)</span>
                    <span class="metric-value">
                        {{ $mediaMin ? number_format($mediaMin, 1, ',', '.') : '-' }}
                    </span>
                </div>

                <div class="metric-card">
                    <span class="metric-label">SLA ({{ $slaMin }} min) dentro do prazo</span>
                    <span class="metric-value">
                        {{ $slaPerc !== null ? $slaPerc.'%' : '-' }}
                    </span>
                </div>
            </div>

            @if(!empty($porStatus))
                <div class="metric-status">
                    <span class="metric-label">Por status:</span>
                    <div class="metric-status-tags">
                        @foreach($porStatus as $status => $qtd)
                            <span class="status-tag">
                                {{ ucfirst(strtolower($status)) }}: {{ $qtd }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    
@if(($porSetor ?? collect())->count())
    <div class="card card-resumo-setor" style="grid-column: 1 / -1; margin-top: 10px;">
        <div class="card-title">Resumo por setor / leito</div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Setor / Leito</th>
                        <th>Total de chamados</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($porSetor as $linha)
                        <tr>
                            <td>{{ $linha->leito_unidade ?? 'Não informado' }}</td>
                            <td>{{ $linha->total }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td><strong>Total geral</strong></td>
                        <td><strong>{{ $total }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endif


    
    <div class="card card-table">
        <div class="card-title">Detalhamento dos chamados</div>

        <div class="table-wrapper">
            <table>
                <thead>
                <tr>
                    <th>#</th>
                    <th>Protocolo</th>
                    <th>Prontuário</th>
                    <th>Setor / Leito</th>
                    <th>Prioridade</th>
                    <th>Status</th>
                    <th>Início coleta</th>
                    <th>Fim coleta</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($chamados as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td>{{ $c->protocolo }}</td>
                        <td>{{ $c->prontuario }}</td>
                        <td>{{ $c->leito_unidade }}</td>
                        <td>
                            <span class="badge prioridade-{{ strtolower($c->prioridade) }}">
                                {{ ucfirst(strtolower($c->prioridade)) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge status-{{ strtolower($c->status) }}">
                                {{ ucfirst(strtolower($c->status)) }}
                            </span>
                        </td>
                        <td>{{ optional($c->inicio_coleta_at)->format('d/m/Y H:i') }}</td>
                        <td>{{ optional($c->fim_coleta_at)->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">Nenhum chamado encontrado para os filtros informados.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-pagination">
            {{ $chamados->links() }}
        </div>
    </div>
</div>




<style>
    .report-page {
        max-width: 1200px;
        margin: 0 auto;
        padding: 24px 16px 40px;
    }

    
    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 24px;
    }

    .report-header h1 {
        font-size: 28px;
        margin: 0 0 4px;
    }

    /* Botão VOLTAR estilizado */
    .back-btn{
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:7px 14px;
        border-radius:999px;
        background:#f3e8ff;
        color:#5b21b6;
        font-size:14px;
        font-weight:600;
        text-decoration:none;
        border:1px solid #e5defd;
        box-shadow:0 4px 10px rgba(0,0,0,.04);
        transition:background .15s, transform .15s, box-shadow .15s;
    }

    .back-btn .back-icon{
        width:22px;
        height:22px;
        border-radius:999px;
        display:grid;
        place-items:center;
        background:#5b21b6;
        color:#fff;
        font-size:15px;
        line-height:1;
        font-weight:bold;
    }

    .back-btn:hover{
        background:#e9ddff;
        transform:translateY(-1px);
        box-shadow:0 6px 14px rgba(0,0,0,.06);
    }

    .report-grid {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(0, 1.4fr);
        gap: 16px;
        margin-bottom: 20px;
    }

    .card {
        background: #fff;
        border-radius: 16px;
        padding: 16px 18px 18px;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
    }

    .card-title {
        font-weight: 600;
        margin-bottom: 12px;
    }

    .filters-form {
        display: flex;
        flex-direction: column;
        gap: 12px;
        font-size: 14px;
    }

    .filters-row {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .field {
        display: flex;
        flex-direction: column;
        min-width: 140px;
        flex: 1;
    }

    .field label {
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .field input,
    .field select {
        border-radius: 999px;
        border: 1px solid #d1d5db;
        padding: 6px 10px;
        font-size: 14px;
    }

    .metric-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin-top: 6px;
    }

    .metric-card {
        background: #f9fafb;
        border-radius: 12px;
        padding: 10px 12px;
    }

    .metric-label {
        font-size: 12px;
        color: #6b7280;
        display: block;
        margin-bottom: 2px;
    }

    .metric-value {
        font-size: 18px;
        font-weight: 600;
    }

    .metric-status-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 4px;
    }

    .status-tag {
        font-size: 11px;
        padding: 4px 8px;
        border-radius: 999px;
        background: #f3f4f6;
    }

    /* tabela */
    .table-wrapper {
        margin-top: 10px;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    th, td {
        padding: 6px 8px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        white-space: nowrap;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 500;
    }

    .prioridade-baixa    { background: #ecfdf3; color: #166534; }
    .prioridade-media    { background: #eff6ff; color: #1d4ed8; }
    .prioridade-alta     { background: #fef3c7; color: #92400e; }
    .prioridade-urgente  { background: #fee2e2; color: #b91c1c; }

    .status-aberto           { background: #dbeafe; color: #1d4ed8; }
    .status-em_andamento     { background: #fef3c7; color: #92400e; }
    .status-finalizado       { background: #dcfce7; color: #166534; }

    @media (max-width: 900px) {
        .report-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>

@endsection
