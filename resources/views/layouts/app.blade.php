<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>HEMU</title>
  <link rel="icon" href="{{ asset('hemu.png') }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    .chevron,
  .chevron-bg,
  .backdrop-chev,
  [class*="chevron"],
  [class*="Chevron"],
  [class*="chev"],
  .hero::before, .hero::after,
  .page::before, .page::after,
  .c-wrap::before, .c-wrap::after,
  body::before, body::after {
    display: none !important;
    content: none !important;
    background: none !important;
    -webkit-mask: none !important;
    mask: none !important;
  }
  /* Em alguns temas o shape vem inline via style="mask: ...". Nulamos também: */
  [style*="mask:"], [style*="-webkit-mask:"] {
    -webkit-mask: none !important;
    mask: none !important;
    background: none !important;
  }

  /* Qualquer container base do seu conteúdo */
  .container {
    min-height: calc(100vh - 58px);
    padding: 0; /* ajuste se quiser margem interna */
  }

    :root{
      --ink:#111;           /* texto */
      --bg:#f8fafc;         /* fundo */
      --card:#fff;          /* superfícies */
      --border:#e5e7eb;     /* linhas */
      --muted:#6b7280;      /* texto secundário */
      --red:#dc6b6b;        /* botão nav */
      --red-b:#d95858;
      --shadow:0 10px 24px rgba(0,0,0,.08);
    }
    
    @media (prefers-color-scheme: dark){
      :root{
        --ink:#e5e7eb;
        --bg:#0b0f14;
        --card:#11161c;
        --border:#1f2833;
        --muted:#9aa4b2;
        --shadow:0 12px 28px rgba(0,0,0,.35);
      }
    }

    
    *{ box-sizing:border-box }
    html,body{ height:100% }
    body{
      margin:0;
      font-family:Inter,system-ui,"Segoe UI",Roboto,Arial,sans-serif;
      background:var(--bg);
      color:var(--ink);
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }

    
    .top{
      position:sticky; top:0; z-index:50;
      display:flex; justify-content:space-between; align-items:center; gap:12px;
      padding:12px 16px;
      background:var(--card);
      border-bottom:1px solid var(--border);
    }
    .brand{
      display:flex; align-items:center; gap:.6rem;
      font-weight:800; letter-spacing:.4px;
    }
    .brand small{ font-weight:600; color:var(--muted) }

    .nav-actions{ display:flex; align-items:center; gap:10px }

    /* ====== Conteúdo ====== */
    .container{ min-height:calc(100vh - 58px); padding:0 }

    /* ====== Botões nav (Home / Relatórios / Sair) ====== */
    a.btn-nav, button.btn-nav{
      display:inline-flex; align-items:center; justify-content:center;
      height:34px; padding:0 14px;
      color:#fff; font-weight:700; text-decoration:none;
      background:var(--red);
      border:1px solid var(--red-b);
      border-radius:10px;
      box-shadow:var(--shadow);
      transition:filter .15s ease, transform .02s;
    }
    a.btn-nav:hover, button.btn-nav:hover{ filter:brightness(.95) }
    a.btn-nav:active, button.btn-nav:active{ transform:translateY(1px) }
    a.btn-nav:focus-visible, button.btn-nav:focus-visible{
      outline:3px solid color-mix(in srgb, var(--red) 35%, transparent);
      outline-offset:2px;
    }
    button{ cursor:pointer; background:none; border:0; font:inherit; color:inherit }

    .muted{ color:var(--muted); font-size:14px }

    .table-pagination nav svg{ display:none }


    .hero::before, .page::before, .c-wrap::before,
    .chevron, .chevron::before,
    .chevron-bg, .chevron-bg::before,
    .backdrop-chev, .backdrop-chev::before{
      content:none !important; display:none !important; background:none !important;
      -webkit-mask:none !important; mask:none !important;
    }
    [style*="mask:"], [style*="-webkit-mask:"]{
      mask:none !important; -webkit-mask:none !important;
    }
    /* --- KILL SWITCH global p/ shapes decorativos fora do conteúdo --- */
body > .chevron,
body > .chevron-bg,
body > .backdrop-chev,
body > [class*="chevron"],
body > [class*="Chevron"],
body > [class*="chev"],
body > svg[style*="position:fixed"],
body > div[style*="position:fixed"][style*="z-index"],
body > div[style*="clip-path"],
body > div[style*="polygon("]{
  display:none !important;
}

/* neutraliza qualquer pseudo-elemento que apareça “solto” */
*::before,
*::after{
  background:none !important;
  -webkit-mask:none !important;
          mask:none !important;
}

/* garante que o conteúdo não receba camadas por trás */
.container{
  position: relative;
  isolation: isolate; /* tudo “de fora” fica atrás e é ocultável */
}

/* fundo claro/escuro forçado (evita que bg do shape vaze) */
html, body { background: var(--bg) !important; }
/* Corrige tamanho dos ícones do paginador (Prev/Next) */
nav[role="navigation"] svg { width: 16px !important; height: 16px !important; }

  </style>
</head>
<body>

  <header class="top">
    <div class="brand">
      <span>HEMU</span>
      <small>Gestão de Coletas</small>
    </div>

    @auth
      @php
        $r = auth()->user()->role;
        $role = is_object($r) && property_exists($r,'value') ? $r->value : (string)$r;

        $homeRoute = match($role){
          'COLETOR'    => 'coletor.home',
          'ENFERMEIRO' => 'enfermeiro.home',
          default      => 'gerente.home',
        };
      @endphp

      <nav class="nav-actions" aria-label="Ações">
        <a href="{{ route($homeRoute) }}" class="btn-nav" aria-label="Ir para Home">Home</a>

        <span class="muted">{{ $role === 'COLETOR' ? 'Coletor HEMU' : $role }}</span>

        @if($role === 'GERENTE')
          <a href="{{ route('relatorios.chamados.index') }}" class="btn-nav" aria-label="Relatórios de Chamados">
            Relatórios
          </a>
        @endif

        <form method="POST" action="{{ route('logout') }}" style="margin:0">
          @csrf
          <button type="submit" class="btn-nav" aria-label="Sair">Sair</button>
        </form>
      </nav>
    @endauth
  </header>

  <main class="container">
    @yield('content')
  </main>

</body>
</html>
