@extends('layouts.app')

@section('content')
@php
  // Fallback se o controller ainda não estiver passando os dados
  $counts = $counts ?? [
      'total_abertos' => 0,
      'por_urgencia'  => [
          // cards
          'URGENTE' => 0,
          'ROTINA'  => 0,
          'OUTROS'  => 0,
          // enum reais
          'AMBULATORIAL' => 0,
          'BAIXA'        => 0,
          'MEDIA'        => 0,
          'ALTA'         => 0,
      ],
  ];

  $total = max(1, (int) $counts['total_abertos']);
  $urg   = (int) ($counts['por_urgencia']['URGENTE'] ?? 0);
  $rot   = (int) ($counts['por_urgencia']['ROTINA']  ?? 0);
  $out   = (int) ($counts['por_urgencia']['OUTROS']  ?? 0);

  $pUrg  = (int) round(($urg / $total) * 100);
  $pRot  = (int) round(($rot / $total) * 100);
  $pOut  = (int) round(($out / $total) * 100);
@endphp

<style>
  .c-wrap{max-width:1100px;margin:0 auto 40px;padding:0 16px;font-family:Inter,system-ui}

  .hero{
    margin:24px 0 18px;padding:20px;border-radius:18px;
    background:
      radial-gradient(1200px 220px at 0% 0%, #ffdbe2 0%, #ffffff 64%),
      linear-gradient(180deg, #ffffff, #fff0f2);
  }
  .hero h2{margin:0 0 6px;font-size:24px}
  .muted{color:#667085}

  /* Ações (cards grandes) */
  .menu{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;margin:14px 0 22px}
  .btn-card{
    background:#fff;border-radius:16px;padding:16px;box-shadow:0 10px 22px rgba(0,0,0,.06);
    border:1px solid #f2f4f7;display:flex;align-items:center;gap:14px;text-decoration:none;color:#111;
    transition:transform .2s, box-shadow .2s;
  }
  .btn-card .icon{width:44px;height:44px;border-radius:12px;display:grid;place-items:center;font-size:22px}
  .btn-red  .icon{background:#ffe6ea}
  .btn-dark .icon{background:#eef2f7}
  .btn-card:hover{transform:translateY(-2px);box-shadow:0 12px 26px rgba(0,0,0,.08)}

  /* Grid utilitária para cartões “comuns” (gráficos etc.) */
  .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px}

  /* KPIs — 4 colunas fixas em desktop, responsivo abaixo */
  .kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin:0 0 14px}
  @media (max-width:1100px){ .kpis{grid-template-columns:repeat(2,1fr)} }
  @media (max-width:640px){  .kpis{grid-template-columns:1fr} }

  .card{background:#fff;border-radius:16px;padding:16px;box-shadow:0 10px 22px rgba(0,0,0,.06);border:1px solid #f2f4f7}
  .kpi{font-size:30px;font-weight:800;margin:6px 0}
  .bar{height:10px;border-radius:999px;background:#f2f4f7;overflow:hidden}
  .bar > span{display:block;height:100%}
</style>

<div class="c-wrap">
  <!-- Cabeçalho -->
  <div class="hero">
    <h2>Olá, {{ auth()->user()->name }}!</h2>
  </div>

  <!-- Menu de ações -->
  <div class="menu">
    <a class="btn-card btn-red" href="{{ route('chamados.create') }}">
      <div class="icon">🩸</div>
      <div>
        <div style="font-weight:700">Abrir chamado</div>
        <div class="muted" style="font-size:13px">Cadastrar uma nova solicitação</div>
      </div>
    </a>

    <a class="btn-card btn-dark" href="{{ route('chamados.index') }}">
      <div class="icon">📋</div>
      <div>
        <div style="font-weight:700">Ir para chamados</div>
        <div class="muted" style="font-size:13px">Ver fila e assumir chamados</div>
      </div>
    </a>

    <a class="btn-card btn-dark" href="{{ route('relatorios.chamados.index') }}">
      <div class="icon">📊</div>
      <div>
        <div style="font-weight:700">Ir para Relatórios</div>
        <div class="muted" style="font-size:13px">Visualizar métricas e exportar dados</div>
      </div>
    </a>

    {{-- NOVO: Cadastrar usuário --}}
    <a class="btn-card" href="{{ route('users.create') }}">
      <div class="icon" style="background:#e9f7ee">👤</div>
      <div>
        <div style="font-weight:700">Cadastrar usuário</div>
        <div class="muted" style="font-size:13px">Criar novos acessos ao HEMU</div>
      </div>
    </a>
  </div>

  <!-- KPIs (alinhados com as bordas dos demais cards) -->
  <div class="kpis">
    <div class="card">
      <div class="muted" style="font-size:13px">Total em aberto</div>
      <div class="kpi">{{ $counts['total_abertos'] }}</div>
      <div class="bar" title="100%">
        <span style="width:100%;background:linear-gradient(90deg,#ff667e,#e91e3a)"></span>
      </div>
    </div>

    <div class="card">
      <div class="muted" style="font-size:13px">Urgentes</div>
      <div class="kpi">{{ $counts['por_urgencia']['URGENTE'] ?? 0 }}</div>
      <div class="bar" title="{{ $pUrg }}%">
        <span style="width:{{ $pUrg }}%;background:#e91e3a"></span>
      </div>
    </div>

    <div class="card">
      <div class="muted" style="font-size:13px">Rotina</div>
      <div class="kpi">{{ $counts['por_urgencia']['ROTINA'] ?? 0 }}</div>
      <div class="bar" title="{{ $pRot }}%">
        <span style="width:{{ $pRot }}%;background:#7c8aa0"></span>
      </div>
    </div>

    <div class="card">
      <div class="muted" style="font-size:13px">Outros</div>
      <div class="kpi">{{ $counts['por_urgencia']['OUTROS'] ?? 0 }}</div>
      <div class="bar" title="{{ $pOut }}%">
        <span style="width:{{ $pOut }}%;background:#c7ced8"></span>
      </div>
    </div>
  </div>
</div>

<!-- Gráficos do Gerente -->
<div class="c-wrap" style="margin-top:30px;">
  <h3 style="margin-bottom:20px;font-weight:700;">Gráficos do Sistema</h3>

  <div class="grid" style="margin-bottom:20px;">
    <div class="card">
      <h4 class="muted" style="margin-bottom:10px;">Chamados por Urgência</h4>
      {!! $urgenciaChart->container() !!}
    </div>

    <div class="card">
      <h4 class="muted" style="margin-bottom:10px;">Chamados por Semana</h4>
      {!! $semanaChart->container() !!}
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
{!! $urgenciaChart->script() !!}
{!! $semanaChart->script() !!}
@endsection
