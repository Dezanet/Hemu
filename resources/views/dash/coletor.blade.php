@extends('layouts.app')

@section('content')
@php
  // Fallback se o controller ainda não estiver passando os dados
  $counts = $counts ?? ['total_abertos'=>0,'por_urgencia'=>['URGENTE'=>0,'ROTINA'=>0,'OUTROS'=>0]];
  $total = max(1, (int)$counts['total_abertos']);
  $pUrg  = (int) round(($counts['por_urgencia']['URGENTE'] / $total) * 100);
  $pRot  = (int) round(($counts['por_urgencia']['ROTINA']  / $total) * 100);
  $pOut  = (int) round(($counts['por_urgencia']['OUTROS']  / $total) * 100);
@endphp

<style>
  .c-wrap{max-width:1100px;margin:0 auto 40px;padding:0 16px;font-family:Inter,system-ui}
  .hero{
    margin:24px 0 18px;padding:20px;border-radius:18px;
    /* versão sem posições negativas no gradient */
    background:
      radial-gradient(1200px 220px at 0% 0%, #ffdbe2 0%, #ffffff 64%),
      linear-gradient(180deg, #ffffff, #fff0f2);
  }
  .hero h2{margin:0 0 6px;font-size:24px}
  .muted{color:#667085}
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
  .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px}
  .card{background:#fff;border-radius:16px;padding:16px;box-shadow:0 10px 22px rgba(0,0,0,.06);border:1px solid #f2f4f7}
  .kpi{font-size:30px;font-weight:800;margin:6px 0}
  .bar{height:10px;border-radius:999px;background:#f2f4f7;overflow:hidden}
  .bar > span{display:block;height:100%}
</style>


<div class="c-wrap">
  <!-- Cabeçalho / boas-vindas -->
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
  </div>

  <!-- Dashboard de chamados em aberto -->
  <div class="grid">
    <div class="card">
      <div class="muted" style="font-size:13px">Total em aberto</div>
      <div class="kpi">{{ $counts['total_abertos'] }}</div>
      <div class="bar" title="100%">
        <span style="width:100%;background:linear-gradient(90deg,#ff667e,#e91e3a)"></span>
      </div>
    </div>

    <div class="card">
      <div class="muted" style="font-size:13px">Urgentes</div>
      <div class="kpi">{{ $counts['por_urgencia']['URGENTE'] }}</div>
      <div class="bar" title="{{ $pUrg }}%">
        <span style="width: {{ $pUrg }} %;background: #ff667e"></span>
      </div>
    </div>

    <div class="card">
      <div class="muted" style="font-size:13px">Rotina</div>
      <div class="kpi">{{ $counts['por_urgencia']['ROTINA'] }}</div>
      <div class="bar" title="{{ $pRot }}%">
        <span style="width: {{ $pRot }}%;background: #7c8aa0"></span>
      </div>
    </div>

    <div class="card">
      <div class="muted" style="font-size:13px">Outros</div>
      <div class="kpi">{{ $counts['por_urgencia']['OUTROS'] }}</div>
      <div class="bar" title="{{ $pOut }}%">
        <span style="width: {{ $pOut }}%;background: #c7ced8"></span>
      </div>
    </div>
  </div>
</div>
@endsection
