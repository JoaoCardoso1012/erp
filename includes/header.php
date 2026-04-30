<?php
function renderHeader($title = 'ERP', $activePage = '') {
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> — Empreiteira Jundiaí</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #111110;
            --surface: #1a1a18;
            --surface2: #222220;
            --border: #2c2c29;
            --border2: #383835;
            --text: #e8e6e0;
            --text2: #a0a09a;
            --text3: #5a5a55;
            --accent: #e8c44b;
            --accent-hover: #f0d060;
            --accent-dim: rgba(232,196,75,0.10);
            --accent-dim2: rgba(232,196,75,0.05);
            --danger: #d95f5f;
            --danger-dim: rgba(217,95,95,0.10);
            --success: #5aab5c;
            --success-dim: rgba(90,171,92,0.10);
            --radius: 5px;
            --font: 'DM Sans', sans-serif;
            --mono: 'DM Mono', monospace;
        }
        html, body { height: 100%; }
        body { font-family: var(--font); background: var(--bg); color: var(--text); font-size: 14px; line-height: 1.6; display: flex; min-height: 100vh; }

        /* SIDEBAR */
        .sidebar { width: 230px; min-height: 100vh; background: var(--surface); border-right: 1px solid var(--border); display: flex; flex-direction: column; flex-shrink: 0; position: fixed; top: 0; left: 0; bottom: 0; z-index: 100; }
        .sidebar-logo { padding: 22px 20px 18px; border-bottom: 1px solid var(--border); }
        .sidebar-logo .brand { font-size: 12px; font-weight: 600; letter-spacing: 0.10em; text-transform: uppercase; color: var(--accent); font-family: var(--mono); }
        .sidebar-logo .company { font-size: 13px; font-weight: 500; color: var(--text); margin-top: 3px; }
        .sidebar-logo .tagline { font-size: 11px; color: var(--text3); margin-top: 1px; }
        .sidebar-nav { padding: 10px 0; flex: 1; overflow-y: auto; }
        .nav-group { margin-bottom: 2px; }
        .nav-group-label { font-size: 10px; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase; color: var(--text3); padding: 12px 20px 4px; font-family: var(--mono); }
        .nav-item { display: flex; align-items: center; gap: 10px; padding: 8px 20px; color: var(--text2); text-decoration: none; font-size: 13.5px; font-weight: 400; transition: color 0.12s, background 0.12s; border-left: 2px solid transparent; }
        .nav-item:hover { color: var(--text); background: var(--accent-dim2); }
        .nav-item.active { color: var(--accent); background: var(--accent-dim); border-left-color: var(--accent); font-weight: 500; }
        .nav-item .icon { font-size: 15px; width: 18px; text-align: center; flex-shrink: 0; }
        .sidebar-footer { padding: 14px 20px; border-top: 1px solid var(--border); }
        .sidebar-user { font-size: 11.5px; color: var(--text3); margin-bottom: 10px; }
        .sidebar-user strong { color: var(--text2); display: block; font-size: 13px; margin-bottom: 1px; }
        .btn-logout { display: block; text-align: center; padding: 7px 12px; background: transparent; border: 1px solid var(--border2); color: var(--text2); border-radius: var(--radius); font-size: 12px; text-decoration: none; transition: all 0.12s; font-family: var(--font); cursor: pointer; width: 100%; }
        .btn-logout:hover { border-color: var(--danger); color: var(--danger); background: var(--danger-dim); }

        /* MAIN */
        .main { margin-left: 230px; flex: 1; min-height: 100vh; display: flex; flex-direction: column; }
        .topbar { padding: 16px 32px; border-bottom: 1px solid var(--border); background: var(--surface); display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 10; }
        .topbar-title { font-size: 15px; font-weight: 600; color: var(--text); }
        .topbar-sub { font-size: 11.5px; color: var(--text3); margin-top: 1px; }
        .content { padding: 28px 32px; flex: 1; }

        /* CARDS */
        .card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); }
        .card-header { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .card-title { font-size: 13px; font-weight: 600; color: var(--text); }
        .card-body { padding: 20px; }

        /* FORMS */
        .form-grid { display: grid; gap: 16px; }
        .form-grid-2 { grid-template-columns: 1fr 1fr; }
        .form-grid-3 { grid-template-columns: 1fr 1fr 1fr; }
        .form-grid-4 { grid-template-columns: 1fr 1fr 1fr 1fr; }
        .form-group { display: flex; flex-direction: column; gap: 5px; }
        .form-group.full { grid-column: 1 / -1; }
        label { font-size: 11.5px; font-weight: 500; color: var(--text2); letter-spacing: 0.03em; }
        input, select, textarea { background: var(--bg); border: 1px solid var(--border2); border-radius: var(--radius); padding: 8px 11px; color: var(--text); font-family: var(--font); font-size: 13.5px; transition: border-color 0.12s, box-shadow 0.12s; outline: none; width: 100%; }
        input:focus, select:focus, textarea:focus { border-color: var(--accent); box-shadow: 0 0 0 2px var(--accent-dim); }
        textarea { resize: vertical; min-height: 80px; }
        select option { background: var(--surface2); }
        input[type="file"] { padding: 6px 10px; font-size: 12.5px; color: var(--text2); cursor: pointer; }
        input[type="file"]::-webkit-file-upload-button { background: var(--surface2); border: 1px solid var(--border2); color: var(--text2); padding: 4px 10px; border-radius: 4px; font-size: 12px; cursor: pointer; margin-right: 10px; }

        /* BUTTONS */
        .btn { display: inline-flex; align-items: center; gap: 7px; padding: 8px 16px; border-radius: var(--radius); font-size: 13px; font-weight: 500; font-family: var(--font); cursor: pointer; text-decoration: none; border: none; transition: all 0.12s; }
        .btn-primary { background: var(--accent); color: #111; }
        .btn-primary:hover { background: var(--accent-hover); }
        .btn-secondary { background: transparent; border: 1px solid var(--border2); color: var(--text2); }
        .btn-secondary:hover { border-color: var(--text3); color: var(--text); }
        .btn-danger { background: transparent; border: 1px solid var(--border2); color: var(--text3); }
        .btn-danger:hover { border-color: var(--danger); color: var(--danger); background: var(--danger-dim); }
        .btn-sm { padding: 5px 11px; font-size: 12px; }
        .btn-icon { padding: 6px; width: 30px; height: 30px; justify-content: center; }

        /* TABLE */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text3); padding: 10px 14px; text-align: left; border-bottom: 1px solid var(--border); font-family: var(--mono); }
        td { padding: 12px 14px; border-bottom: 1px solid var(--border); font-size: 13.5px; color: var(--text2); vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: var(--accent-dim2); color: var(--text); }
        td .name { font-weight: 500; color: var(--text); }

        /* BADGES */
        .badge { display: inline-flex; align-items: center; padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 500; }
        .badge-yellow { background: var(--accent-dim); color: var(--accent); border: 1px solid rgba(232,196,75,0.2); }
        .badge-green { background: var(--success-dim); color: var(--success); border: 1px solid rgba(90,171,92,0.2); }
        .badge-red { background: var(--danger-dim); color: var(--danger); border: 1px solid rgba(217,95,95,0.2); }
        .badge-gray { background: var(--surface2); color: var(--text3); border: 1px solid var(--border); }

        /* ALERTS */
        .alert { padding: 10px 14px; border-radius: var(--radius); font-size: 13px; margin-bottom: 16px; }
        .alert-success { background: var(--success-dim); border: 1px solid rgba(90,171,92,0.25); color: var(--success); }
        .alert-error { background: var(--danger-dim); border: 1px solid rgba(217,95,95,0.25); color: var(--danger); }

        /* UTILS */
        .flex { display: flex; }
        .flex-between { display: flex; align-items: center; justify-content: space-between; }
        .flex-center { display: flex; align-items: center; }
        .gap-8 { gap: 8px; }
        .gap-12 { gap: 12px; }
        .gap-16 { gap: 16px; }
        .gap-20 { gap: 20px; }
        .mb-16 { margin-bottom: 16px; }
        .mb-20 { margin-bottom: 20px; }
        .mb-24 { margin-bottom: 24px; }
        .text-muted { color: var(--text3); }
        .text-accent { color: var(--accent); }
        .text-sm { font-size: 12px; }
        .font-mono { font-family: var(--mono); }
        .divider { height: 1px; background: var(--border); margin: 20px 0; }
        .section-title { font-size: 11px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; color: var(--text3); font-family: var(--mono); margin-bottom: 14px; }
        .empty-state { text-align: center; padding: 48px 20px; color: var(--text3); }
        .empty-state .icon { font-size: 32px; margin-bottom: 10px; }
        .empty-state p { font-size: 13.5px; }

        /* TABS */
        .tabs { display: flex; gap: 0; border-bottom: 1px solid var(--border); margin-bottom: 24px; }
        .tab { padding: 10px 18px; font-size: 13px; font-weight: 500; color: var(--text3); cursor: pointer; border-bottom: 2px solid transparent; margin-bottom: -1px; transition: color 0.12s; text-decoration: none; }
        .tab:hover { color: var(--text2); }
        .tab.active { color: var(--accent); border-bottom-color: var(--accent); }

        /* STAT CARDS */
        .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 18px 20px; }
        .stat-label { font-size: 11px; font-weight: 600; letter-spacing: 0.10em; text-transform: uppercase; color: var(--text3); font-family: var(--mono); margin-bottom: 8px; }
        .stat-value { font-size: 24px; font-weight: 600; color: var(--text); line-height: 1.2; }
        .stat-sub { font-size: 12px; color: var(--text3); margin-top: 4px; }

        /* ALMOXARIFADO TABLE */
        .alm-row { display: grid; grid-template-columns: 1fr 120px 100px 40px; gap: 8px; align-items: center; padding: 8px 0; border-bottom: 1px solid var(--border); }
        .alm-row:last-child { border-bottom: none; }
        .alm-header { font-size: 11px; font-weight: 600; color: var(--text3); text-transform: uppercase; letter-spacing: 0.08em; font-family: var(--mono); }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .stat-grid { grid-template-columns: 1fr 1fr; }
            .form-grid-3, .form-grid-4 { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 600px) {
            .sidebar { transform: translateX(-100%); }
            .main { margin-left: 0; }
            .form-grid-2, .form-grid-3, .form-grid-4 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="brand">ERP · Sistema</div>
        <div class="company">Empreiteira Jundiaí</div>
        <div class="tagline">Sua família sonha. A gente constrói.</div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-group">
            <div class="nav-group-label">Visão Geral</div>
            <a href="/index.php" class="nav-item <?= $activePage === 'dashboard' ? 'active' : '' ?>">
                <span class="icon">⬡</span> Dashboard
            </a>
        </div>
        <div class="nav-group">
            <div class="nav-group-label">Empresas</div>
            <a href="/empresas/lista.php" class="nav-item <?= $activePage === 'empresas' ? 'active' : '' ?>">
                <span class="icon">◈</span> Listagem
            </a>
            <a href="/empresas/cadastro.php" class="nav-item <?= $activePage === 'empresa-nova' ? 'active' : '' ?>">
                <span class="icon">＋</span> Novo Cadastro
            </a>
        </div>
        <div class="nav-group">
            <div class="nav-group-label">Pessoas</div>
            <a href="/funcionarios/lista.php" class="nav-item <?= $activePage === 'funcionarios' ? 'active' : '' ?>">
                <span class="icon">◉</span> Listagem
            </a>
            <a href="/funcionarios/cadastro.php" class="nav-item <?= $activePage === 'funcionario-novo' ? 'active' : '' ?>">
                <span class="icon">＋</span> Novo Funcionário
            </a>
        </div>
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <strong><?= htmlspecialchars($_SESSION['user_nome'] ?? 'Usuário') ?></strong>
            Administrador
        </div>
        <a href="/logout.php" class="btn-logout">Sair do sistema</a>
    </div>
</aside>

<div class="main">
    <div class="topbar">
        <div>
            <div class="topbar-title"><?= htmlspecialchars($title) ?></div>
            <div class="topbar-sub">Empreiteira Jundiaí · CNPJ 36.146.602/0001-07</div>
        </div>
        <div style="font-size:11px; color:var(--text3); font-family:var(--mono);">
            <?= date('d/m/Y') ?>
        </div>
    </div>
    <div class="content">
<?php
}

function renderFooter() {
?>
    </div><!-- .content -->
</div><!-- .main -->
</body>
</html>
<?php
}
?>
