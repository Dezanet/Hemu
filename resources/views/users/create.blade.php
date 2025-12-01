@extends('layouts.app')

@section('content')
<style>
  .wrap{max-width:720px;margin:24px auto;padding:0 16px;font-family:Inter,system-ui}
  .card{background:#fff;border:1px solid #eef2f7;border-radius:16px;padding:18px;box-shadow:0 10px 22px rgba(0,0,0,.06)}
  .row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  @media (max-width:640px){ .row{grid-template-columns:1fr} }
  label{font-weight:700;font-size:14px;margin-bottom:6px;display:block}
  input,select{width:100%;padding:10px 12px;border:1px solid #e5e7eb;border-radius:10px;background:#fff}
  .muted{color:#667085;font-size:13px}
  .actions{display:flex;gap:10px;justify-content:flex-end;margin-top:14px}
  .btn{height:38px;padding:0 14px;border-radius:10px;border:1px solid #d95858;background:#dc6b6b;color:#fff;font-weight:700;cursor:pointer}
  .btn.secondary{background:#fff;color:#111;border-color:#e5e7eb}
  .error{color:#b91c1c;font-size:13px;margin-top:6px}
</style>

<div class="wrap">
  <h2 style="margin:10px 0 14px;">Cadastrar novo usuário</h2>
  <div class="card">
    @if ($errors->any())
      <div class="error" style="margin-bottom:10px;">
        <strong>Corrija os campos abaixo:</strong>
      </div>
    @endif

    <form method="POST" action="{{ route('users.store') }}">
      @csrf

      <div class="row">
        <div>
          <label for="name">Nome</label>
          <input id="name" name="name" type="text" value="{{ old('name') }}" required>
          @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div>
          <label for="email">E-mail</label>
          <input id="email" name="email" type="email" value="{{ old('email') }}" required>
          @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="row" style="margin-top:12px;">
        <div>
          <label for="role">Cargo</label>
          <select id="role" name="role" required>
            <option value="" disabled {{ old('role') ? '' : 'selected' }}>Selecione…</option>
            @foreach($roles as $r)
              <option value="{{ $r }}" {{ old('role')===$r ? 'selected' : '' }}>{{ $r }}</option>
            @endforeach
          </select>
          <div class="muted">(Enfermeiro, coletor ou gerente)</div>
          @error('role') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div>
          <label for="password">Senha</label>
          <input id="password" name="password" type="password" required>
          @error('password') <div class="error">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="row" style="margin-top:12px;">
        <div>
          <label for="password_confirmation">Confirmar senha</label>
          <input id="password_confirmation" name="password_confirmation" type="password" required>
        </div>
        <div></div>
      </div>

      <div class="actions">
        <a href="{{ route('gerente.home') }}" class="btn secondary">Cancelar</a>
        <button type="submit" class="btn">Salvar usuário</button>
      </div>
    </form>
  </div>
</div>
@endsection
