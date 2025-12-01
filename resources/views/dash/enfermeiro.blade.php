@extends('layouts.app')
@section('content')
  <div style="max-width:900px;margin:32px auto;padding:0 16px;font-family:Inter,system-ui">
    <h2>Enfermagem</h2>
    <p><a href="{{ route('chamados.create') }}">Abrir chamado →</a></p>
    <a href="{{ route('chamados.index', ['status'=>'AGUARDANDO_COLETA', 'COLETANDO']) }}">Ir para o Painel de Atendimentos →</a>
  </div>
@endsection