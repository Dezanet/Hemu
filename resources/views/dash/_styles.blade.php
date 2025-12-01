<style>
  :root{
    --ink:#111; --muted:#667085; --bg:#f8fafc; --card:#fff; --border:#eef2f7;
    --brand:#dc6b6b; --brand-b:#d95858; --shadow:0 10px 24px rgba(0,0,0,.06);
  }

  /* -------- container base -------- */
  .wrap{max-width:1100px; margin:32px auto; padding:0 16px; font-family:Inter,system-ui}
  .muted{ color:var(--muted) }

  /* -------- cards simples / “atalhos rápidos” -------- */
  .grid{ display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:14px }
  .card{ background:var(--card); border:1px solid var(--border); border-radius:16px; padding:16px; box-shadow:var(--shadow) }
  .card:hover{ box-shadow:0 12px 26px rgba(0,0,0,.08); transform:translateY(-1px) }

  /* Ícone dentro do card rápido (opcional) */
  .qa-icon{ width:44px; height:44px; border-radius:12px; display:grid; place-items:center; font-size:22px; background:#f3f4f6; }

  /* -------- KPIs em grade separada -------- */
  .kpis{ display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin:10px 0 22px }
  @media (max-width:1100px){ .kpis{ grid-template-columns:repeat(2,1fr) } }
  @media (max-width:640px){ .kpis{ grid-template-columns:1fr } }

  .kpi-card{ background:var(--card); border:1px solid var(--border); border-radius:16px; padding:16px; box-shadow:var(--shadow) }
  .kpi-label{ font-size:13px; color:var(--muted) }
  .kpi-value{ font-size:30px; font-weight:800; margin:6px 0 10px }
  .bar{ height:10px; border-radius:999px; background:#f2f4f7; overflow:hidden }
  .bar > span{ display:block; height:100% } /* width e cor inline */

  /* -------- badges / pills -------- */
  .pill{ display:inline-block; padding:4px 10px; border-radius:999px; background:#fff; border:1px solid var(--brand-b); font-weight:700 }
  .badge{ display:inline-block; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:700 }
  .b-red{  background:#fee2e2; color:#991b1b }  /* URGENTE / ALTA */
  .b-blue{ background:#e0f2fe; color:#075985 }  /* BAIXA / ambul.*/
  .b-green{ background:#dcfce7; color:#065f46 } /* FINALIZADO */
  .b-gray{ background:#f1f5f9; color:#334155 } /* MÉDIA / genérico */

  /* -------- botões -------- */
  .btn{
    display:inline-block; padding:10px 14px; border-radius:12px;
    background:var(--brand); color:#fff; text-decoration:none;
    border:1px solid var(--brand-b); box-shadow:var(--shadow);
    transition:filter .15s, transform .02s;
  }
  .btn:hover{ filter:brightness(.95) }
  .btn:active{ transform:translateY(1px) }
  .btn.outline{ background:#fff; color:var(--ink) }

  /* -------- tabela (coluna de ações visível, dois botões) -------- */
  .table-wrap{ overflow:visible; border-radius:16px }
  table{ width:100%; border-collapse:separate; border-spacing:0; background:#fff; border:1px solid var(--border); border-radius:16px; overflow:visible }
  th,td{ padding:12px 14px; border-bottom:1px solid #f1f5f9 }
  th{ text-align:left; background:#f8fafc; font-weight:700 }
  .td-right{ text-align:right }

  .col-acoes{ width:340px; overflow:visible }         /* garante espaço */
  .acoes-wrap{ display:flex; justify-content:flex-end; flex-wrap:wrap; gap:8px }
  .acoes-wrap form{ display:flex; width:150px }       /* quebra em 2 linhas se faltar espaço */
  .acoes-wrap .btn-sm{
    padding:6px 10px; border-radius:8px; border:1px solid #e5e7eb; background:#fff; font-weight:600;
    flex:1 1 auto; text-align:center; white-space:nowrap;
  }
  .btn-start{ background:#e0f2fe; border-color:#cfe7fb }
  .btn-finish{ background:#dcfce7; border-color:#c8f7d8 }
  .btn-finish-outline{ background:#fff }
  .btn-undo{ background:#fff }

  .kpis{
  display:grid;
  grid-template-columns: repeat(4, 1fr);  /* 4 colunas fixas em desktop */
  gap:14px;
  margin:14px 0 22px;
}
@media (max-width:1100px){ .kpis{ grid-template-columns:repeat(2,1fr) } }
@media (max-width:640px){  .kpis{ grid-template-columns:1fr } }

</style>
