@extends('layouts.app')

@section('content')
<style>
  /* ---- Escudo anti-chevron apenas nesta página ---- */
  .page-chamados, .page-chamados * { position: relative; }
  .page-chamados::before, .page-chamados::after,
  .page-chamados .hero::before, .page-chamados .hero::after,
  .page-chamados [class*="chevron"], .page-chamados [class*="Chevron"],
  .page-chamados .chevron, .page-chamados .chevron-bg, .page-chamados .backdrop-chev{
    content:none!important; display:none!important; background:none!important; -webkit-mask:none!important; mask:none!important;
  }
  .page-chamados [style*="mask:"], .page-chamados [style*="-webkit-mask:"]{
    -webkit-mask:none!important; mask:none!important; background:none!important;
  }
  .page-chamados *::before, .page-chamados *::after{
    background:none!important; -webkit-mask:none!important; mask:none!important;
  }
  .page-chamados{ overflow:hidden; }

  /* ---- Estilos da página ---- */
  .page{max-width:1260px;margin:0 auto;padding:0 16px}
  .kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin:18px 0}
  .card{background:#fff;border:1px solid #eef2f7;border-radius:14px;padding:14px;box-shadow:0 14px 30px rgba(2,8,23,.06)}
  .kpi .v{font-size:28px;font-weight:800;margin-top:4px}
  .muted{color:#6b7280}

  /* Wrapper da tabela: deixa rolar sem cortar a borda direita */
  .table-wrap{
    overflow-x:auto;      /* rolagem horizontal se faltar espaço */
    overflow-y:visible;
    border-radius:14px;
  }

  /* Tabela: nunca esconda overflow (em alguns browsers tabela ignora overflow no próprio elemento) */
  table{
    width:100%;
    border-collapse:separate;
    border-spacing:0;
    background:#fff;
    border:1px solid #eef2f7;
    border-radius:14px;
  }
  th,td{padding:12px 14px;border-bottom:1px solid #f1f5f9}
  th{text-align:left;background:#f8fafc;font-weight:700}

  .empty{padding:14px 16px;background:#fff;border:1px solid #eef2f7;border-radius:14px;box-shadow:0 14px 30px rgba(2,8,23,.06)}

  /* badges */
  .badge{display:inline-block;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:700}
  .b-red{background:#fee2e2;color:#991b1b}
  .b-blue{background:#e0f2fe;color:#075985}
  .b-green{background:#dcfce7;color:#065f46}
  .b-gray{background:#f1f5f9;color:#334155}

  /* ações */
  .td-right{text-align:-webkit-auto;}

  /* Coluna de Ações: não cortar conteúdo NUNCA */
  td.col-acoes{
    width:360px;          /* ajuste se quiser 340–400 */
    overflow:visible !important;
    white-space:normal;   /* permite quebrar para baixo */
  }

  .acoes-wrap{
    display:flex;
    justify-content:left;
    align-items:center;
    gap:8px;
    flex-wrap:wrap;       /* quando não couber lado a lado, quebra para baixo */
  }

  .btn-sm{
    padding:6px 10px;
    border-radius:8px;
    border:1px solid #e5e7eb;
    background:#fff;
    font-weight:600;
    white-space:nowrap;
  }
  .btn-start{background:#e0f2fe;border-color:#cfe7fb}
  .btn-finish{background:#dcfce7;border-color:#c8f7d8}
  .btn-finish-outline{background:#fff}
  .btn-undo{background:#fff}

  /* Cada form ocupa uma “coluna” de ~150px; ao quebrar, fica um embaixo do outro */
  .acoes-wrap form{ display:flex; width:150px; }
  .acoes-wrap .btn-sm{ flex:1 1 auto; text-align:center; }
</style>

<div class="page page-chamados">
  <h2 style="margin:18px 0 6px">Painel de Chamados</h2>

  <div class="kpis">
    <div class="card kpi"><div class="muted">Total em aberto</div><div class="v">{{ $total }}</div></div>
    <div class="card kpi"><div class="muted">Urgentes</div><div class="v">{{ $urgentes }}</div></div>
    <div class="card kpi"><div class="muted">Rotina</div><div class="v">{{ $rotina }}</div></div>
    <div class="card kpi"><div class="muted">Outros</div><div class="v">{{ $outros }}</div></div>
  </div>

  @if ($chamados->count() === 0)
    <div class="empty">Ainda não há chamados aqui.</div>
  @else
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Protocolo</th>
            <th>Prontuário</th>
            <th>Solicitante</th>
            <th>Setor</th>
            <th>Tipo de coleta</th>
            <th>Prioridade</th>
            <th>Status</th>
            <th>Criado</th>
            <th class="td-right col-acoes">Ações</th>
          </tr>
        </thead>
        <tbody>
          @forelse($chamados as $c)
            <tr>
              <td>{{ $c->protocolo }}</td>
              <td>{{ $c->prontuario }}</td>
              <td>{{ $c->solicitante_nome }}</td>
              <td>{{ $c->leito_unidade }}</td>
              <td>{{ $c->tipo_coleta }}</td>

              {{-- PRIORIDADE: URGENTE e ALTA em vermelho --}}
              <td>
                @php $prio = strtoupper($c->prioridade ?? ''); @endphp
                @if(in_array($prio, ['URGENTE','ALTA']))
                  <span class="badge b-red">{{ $prio }}</span>
                @elseif($prio === 'BAIXA')
                  <span class="badge b-blue">BAIXA</span>
                @elseif($prio === 'MEDIA' || $prio === 'MÉDIA')
                  <span class="badge b-gray">MÉDIA</span>
                @else
                  <span class="badge b-gray">{{ $c->prioridade }}</span>
                @endif
              </td>

              {{-- STATUS --}}
              <td>
                @php $st = $c->status; @endphp
                @if($st === 'FINALIZADO')
                  <span class="badge b-green">FINALIZADO</span>
                @elseif($st === 'COLETANDO')
                  <span class="badge b-blue">COLETANDO</span>
                @else
                  <span class="badge b-gray">{{ str_replace('_',' ', $st) }}</span>
                @endif
              </td>

              <td>{{ optional($c->created_at)->format('d/m/Y H:i') }}</td>

              {{-- AÇÕES --}}
              <td class="td-right col-acoes">
                <div class="acoes-wrap">
                  @php $s = $c->status; @endphp

                  @if ($s === 'AGUARDANDO_COLETA')
                    <form method="POST" action="{{ route('chamados.status', $c) }}">
                      @csrf @method('PATCH')
                      <input type="hidden" name="status" value="COLETANDO">
                      <button class="btn-sm btn-start" title="Iniciar coleta">Iniciar</button>
                    </form>

                    <form method="POST" action="{{ route('chamados.status', $c) }}">
                      @csrf @method('PATCH')
                      <input type="hidden" name="status" value="FINALIZADO">
                      <button class="btn-sm btn-finish-outline" title="Finalizar diretamente">Finalizar</button>
                    </form>

                  @elseif ($s === 'COLETANDO')
                    <form method="POST" action="{{ route('chamados.status', $c) }}">
                      @csrf @method('PATCH')
                      <input type="hidden" name="status" value="FINALIZADO">
                      <button class="btn-sm btn-finish" title="Finalizar coleta">Finalizar</button>
                    </form>

                    <form method="POST" action="{{ route('chamados.status', $c) }}">
                      @csrf @method('PATCH')
                      <input type="hidden" name="status" value="AGUARDANDO_COLETA">
                      <button class="btn-sm btn-undo" title="Reverter para aguardando">Reverter</button>
                    </form>

                  @else
                    <span class="muted">—</span>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="9" class="muted" style="text-align:center;padding:24px">
                Ainda não há chamados aqui.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div style="margin-top:12px">
      {{ $chamados->withQueryString()->links() }}
    </div>
  @endif
</div>
@endsection
