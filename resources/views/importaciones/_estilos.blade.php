<style>
    :root {
        --brand:#6A2C75; --brand-dark:#541f5c; --brand-light:#f3eef5; --brand-mid:#BBA4C0;
        --gold:#D6A644; --gold-pale:#faf3e0; --brown:#473524; --rose:#AA4969;
        --beige-light:#f7f3ef; --border:#e6d9ed; --text:#2c1a30; --muted:#7a6682;
        --ok:#1b6b38; --ok-bg:#e8f5ee;
    }
    .imp-card { background:#fff; border-radius:16px; border:1px solid var(--border); box-shadow:0 1px 3px rgba(106,44,117,.08),0 8px 28px rgba(106,44,117,.07); overflow:hidden; }
    .imp-sec { padding:24px 28px; border-bottom:1px solid #f0e6f5; }
    .imp-sec:last-child { border-bottom:none; }
    .imp-paso { display:flex; gap:16px; align-items:flex-start; }
    .imp-num { flex:none; width:32px; height:32px; border-radius:50%; background:var(--brand-light); color:var(--brand); font-weight:800; display:flex; align-items:center; justify-content:center; }
    .imp-h { font-size:16px; font-weight:700; color:var(--text); margin:0; }
    .imp-p { font-size:13.5px; color:var(--muted); margin:4px 0 14px; }
    .btn { display:inline-flex; align-items:center; gap:7px; padding:0 18px; height:40px; border-radius:9px; font-size:14px; font-weight:600; cursor:pointer; border:none; text-decoration:none; transition:all .15s; }
    .btn-primary { background:var(--brand); color:#fff; } .btn-primary:hover { background:var(--brand-dark); color:#fff; }
    .btn-outline { background:#fff; color:var(--brand); border:1.5px solid var(--border); } .btn-outline:hover { border-color:var(--brand); }
    .btn-ghost { background:transparent; color:var(--muted); border:1.5px solid var(--border); } .btn-ghost:hover { color:var(--rose); border-color:var(--rose); }
    .btn[disabled] { opacity:.45; cursor:not-allowed; }
    .drop { border:2px dashed var(--border); border-radius:12px; padding:22px; text-align:center; position:relative; transition:all .15s; }
    .drop:hover { border-color:var(--brand); background:var(--brand-light); }
    .drop input { position:absolute; inset:0; opacity:0; cursor:pointer; }
    .alert { padding:12px 16px; border-radius:10px; font-size:14px; margin-bottom:16px; display:flex; gap:10px; align-items:flex-start; }
    .alert-ok { background:var(--ok-bg); color:var(--ok); border:1px solid #b3dfc3; }
    .alert-warn { background:#fffbeb; color:#7a5a12; border:1px solid #f1dfa6; }
    .alert-err { background:#fce8ee; color:#7a2039; border:1px solid #f0b3c3; }
    .tabla { width:100%; border-collapse:collapse; font-size:13.5px; }
    .tabla th { text-align:left; padding:10px 14px; background:var(--beige-light); color:var(--brand); font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.06em; border-bottom:1.5px solid var(--border); }
    .tabla td { padding:12px 14px; border-bottom:1px solid #f0e6f5; vertical-align:top; color:var(--text); }
    .tabla tr.err td { background:#fffafb; }
    .chip { display:inline-flex; align-items:center; gap:5px; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:700; white-space:nowrap; }
    .chip-ok { background:var(--ok-bg); color:var(--ok); }
    .chip-err { background:#fce8ee; color:var(--rose); }
    .chip-warn { background:var(--gold-pale); color:#8a6a1f; }
    .chip-gris { background:#f0edf2; color:var(--muted); }
    .nota { font-size:12.5px; margin-top:4px; display:flex; gap:5px; align-items:flex-start; }
    .nota-err { color:var(--rose); } .nota-warn { color:#8a6a1f; }
    .muted { color:var(--muted); font-size:12.5px; }
    .resumen { display:flex; flex-wrap:wrap; gap:12px; }
    .resumen > div { flex:1; min-width:140px; border:1px solid var(--border); border-radius:12px; padding:14px 16px; }
    .resumen strong { display:block; font-size:26px; line-height:1.1; }
    .resumen span { font-size:12.5px; color:var(--muted); }
</style>
