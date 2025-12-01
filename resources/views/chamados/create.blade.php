@extends('layouts.app')

@section('content')
<style>
  /* Reset */
  * { box-sizing: border-box; }
  :root {
    --ink: #111827;
    --muted: #6b7280;
    --ring: #e5e7eb;
    --bg: #f8fafc;
    --wine: #7a1c1e;
    --wine-2: #a43a3c;
    --focus: rgba(122, 28, 30, 0.18);
    --card-border: #eef2f7;
    --shadow: 0 24px 48px rgba(2, 8, 23, 0.06);
  }
  html, body {
    background: var(--bg);
    font-family: Inter, system-ui;
  }

  /* Layout */
  .wrap { max-width: 1120px; margin: 0 auto; padding: 0 20px; }
  .hero { display: flex; align-items: flex-start; gap: 12px; margin: 18px 0 14px; }
  .hero .ic { font-size: 28px; line-height: 1; }
  .hero h1 { margin: 0; color: var(--ink); font-size: 28px; }
  .hero p { margin: 2px 0 0; color: var(--muted); }

  .form-card {
    background: #fff;
    border: 1px solid var(--card-border);
    border-radius: 16px;
    padding: 22px;
    box-shadow: var(--shadow);
  }

  .form-grid { display: grid; grid-template-columns: 1fr; gap: 16px; }
  @media (min-width: 980px) {
    .form-grid { grid-template-columns: 1fr 1fr; }
  }

  .field { display: flex; flex-direction: column; }
  .label { font-weight: 700; color: var(--ink); margin: 6px 0 8px; }
  .control {
    height: 46px;
    display: flex;
    align-items: center;
    border: 1px solid var(--ring);
    border-radius: 12px;
    background: #fff;
    padding: 0 14px;
    outline: none;
    transition: border-color 0.15s, box-shadow 0.15s;
  }
  .control:focus-within { border-color: #cbd5e1; box-shadow: 0 0 0 4px var(--focus); }
  .input { width: 100%; height: 100%; border: 0; outline: 0; font-size: 14px; background: transparent; }
  .input::placeholder { color: #9ca3af; }

  .select { position: relative; }
  select.input {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    padding-right: 40px;
  }
  .select::after {
    content: "";
    position: absolute;
    right: 14px;
    top: 50%;
    width: 18px;
    height: 18px;
    pointer-events: none;
    transform: translateY(-50%);
    background: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' fill='%237a1c1e' viewBox='0 0 20 20'><path d='M5.25 7.5l4.5 4.5 4.5-4.5'/></svg>") no-repeat center/contain;
  }
  select.input option:checked { background-color: #7a1c1e; color: #fff; }

  .help { margin-top: 6px; font-size: 12px; color: var(--muted); }
  .err { margin-top: 6px; font-size: 12px; color: #b91c1c; }

  .actions { display: flex; justify-content: center; margin-top: 20px; }
  .btn {
    padding: 12px 28px;
    border-radius: 12px;
    border: 0;
    color: #fff;
    font-weight: 700;
    cursor: pointer;
    background: linear-gradient(180deg, var(--wine), var(--wine-2));
    box-shadow: 0 16px 36px rgba(122, 28, 30, 0.25);
  }
  .btn[disabled] { opacity: 0.75; cursor: wait; }
</style>

<div class="wrap">
  <div class="hero">
    <div class="ic">&#128221;</div>
    <div>
      <h1>Abrir chamado</h1>
      <p>Preencha as informacoes abaixo para solicitar a coleta.</p>
    </div>
  </div>

  <div class="form-card">
    <form method="POST" action="{{ route('chamados.store') }}" id="form-chamado" novalidate>
      @csrf

      {{-- Linha 1: Prontuario | Prioridade --}}
      <div class="form-grid">
        <div class="field">
          <label class="label" for="prontuario">Prontuario</label>
          <div class="control">
            <input
              class="input"
              id="prontuario"
              name="prontuario"
              value="{{ old('prontuario') }}"
              placeholder="Digite o prontuario do paciente"
              required
              minlength="1"
              maxlength="30"
            >
          </div>
          @error('prontuario')<div class="err">{{ $message }}</div>@enderror
        </div>

        <div class="field">
          <label class="label" for="prioridade">Prioridade</label>
          <div class="control select">
            <select class="input" id="prioridade" name="prioridade" required>
              <option value="AMBULATORIAL" @selected(old('prioridade') === 'AMBULATORIAL')>Ambulatorial</option>
              <option value="BAIXA" @selected(old('prioridade') === 'BAIXA')>Baixa</option>
              <option value="MEDIA" @selected(old('prioridade') === 'MEDIA')>Media</option>
              <option value="ALTA" @selected(old('prioridade') === 'ALTA')>Alta</option>
              <option value="URGENTE" @selected(old('prioridade') === 'URGENTE')>Urgente</option>
            </select>
          </div>
          @error('prioridade')<div class="err">{{ $message }}</div>@enderror
        </div>
      </div>

      {{-- Linha 2: Setor | Solicitante --}}
      <div class="form-grid" style="margin-top: 10px;">
        <div class="field">
          <label class="label" for="setor">Setor</label>
          <div class="control select">
            <select class="input" id="setor" name="setor" required>
              @foreach (['Unidade A', 'Unidade B', 'Unidade C', 'UTI'] as $setor)
                <option value="{{ $setor }}" @selected(old('setor') === $setor)>{{ $setor }}</option>
              @endforeach
            </select>
          </div>
          @error('setor')<div class="err">{{ $message }}</div>@enderror
        </div>

        <div class="field">
          <label class="label" for="solicitante_nome">Solicitante</label>
          <div class="control">
            <input
              class="input"
              id="solicitante_nome"
              name="solicitante_nome"
              value="{{ old('solicitante_nome') }}"
              placeholder="Medico solicitante"
              required
              minlength="3"
              maxlength="120"
            >
          </div>
          @error('solicitante_nome')<div class="err">{{ $message }}</div>@enderror
        </div>
      </div>

      {{-- Linha 3: Tipo de coleta (opcional) --}}
      <div class="field" style="margin-top: 10px;">
        <label class="label" for="tipo_coleta">
          Tipo de coleta <span style="font-weight: 400;" class="help">(opcional)</span>
        </label>
        <div class="control">
          <input
            class="input"
            id="tipo_coleta"
            name="tipo_coleta"
            value="{{ old('tipo_coleta') }}"
            placeholder="Especifique a coleta (ex.: Hemograma)"
          >
        </div>
        @error('tipo_coleta')<div class="err">{{ $message }}</div>@enderror
      </div>

      <div class="actions">
        <form method="POST" action="{{ route('chamados.store') }}"></form>
        <button class="btn" type="submit" id="btn-save">Finalizar</button>
      </div>
    </form>
  </div>
</div>

<script>
  const form = document.getElementById('form-chamado');
  const submitButton = document.getElementById('btn-save');

  form.addEventListener('submit', () => {
    submitButton.disabled = true;
    submitButton.textContent = 'Enviando...';
  });
</script>
@endsection
