<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>HEMU – Login</title>
  <link rel="icon" href="{{ asset('hemu.png') }}">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root{--card:#fff;--accent:#b90e2a;--accent2:#e91e3a}
    *{box-sizing:border-box}
    body{margin:0;font-family:Inter,system-ui;background:linear-gradient(120deg,#fff,#fff5f6)}
    .wrap{min-height:100vh;display:grid;place-items:center;padding:24px}
    .card{width:100%;max-width:420px;background:var(--card);border-radius:20px;
          box-shadow:0 20px 40px rgba(185,14,42,.15);padding:28px}
    label{display:block;font-size:13px;color:#333;margin:12px 0 6px}
    input[type=email],input[type=password]{width:100%;padding:12px 14px;border:1px solid #eee;border-radius:12px}
    .btn{width:100%;padding:12px 16px;border:none;border-radius:12px;
         background:linear-gradient(180deg,var(--accent),var(--accent2));color:#fff;
         font-weight:700;cursor:pointer;margin-top:16px}
    .error{background:#fff0f2;color:#8a0017;border:1px solid #ffd3da;padding:10px 12px;border-radius:10px;margin-bottom:12px}
    .row{display:flex;justify-content:space-between;align-items:center}
  </style>
</head>
<body>
  <div class="wrap">
    <form class="card" method="POST" action="{{ route('login.post') }}">
      @csrf

      <h2 style="margin:0 0 6px">HEMU • Acesso</h2>
      <p style="margin:0 0 18px;color:#555">Gestão de chamados – coleta de sangue</p>

      @if ($errors->any())
        <div class="error">
          @foreach ($errors->all() as $e)
            <div>{{ $e }}</div>
          @endforeach
        </div>
      @endif

      <label for="email">E-mail</label>
      <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required>

      <label for="password">Senha</label>
      <input id="password" name="password" type="password" autocomplete="current-password" required>

      <div class="row" style="margin-top:8px">
        <label style="display:flex;align-items:center;gap:8px;font-size:12px;color:#444">
          <input type="checkbox" name="remember"> Manter conectado
        </label>
        <a href="#" style="font-size:12px;color:#b90e2a;text-decoration:none">Esqueci a senha</a>
      </div>

      <button class="btn" type="submit">Entrar</button>
      <p style="font-size:12px;color:#777;margin-top:10px">
      </p>
    </form>
  </div>
</body>
</html>