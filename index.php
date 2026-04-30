<?php
session_start();
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/header.php';
requireLogin();

$db = getDB();

$totalEmpresas = $db->query("SELECT COUNT(*) as t FROM empresas")->fetch()['t'];
$totalFuncionarios = $db->query("SELECT COUNT(*) as t FROM funcionarios")->fetch()['t'];
$ultimasEmpresas = $db->query("SELECT * FROM empresas ORDER BY criado_em DESC LIMIT 5")->fetchAll();
$ultimosFuncionarios = $db->query("SELECT * FROM funcionarios ORDER BY criado_em DESC LIMIT 5")->fetchAll();

$cargos = [
    'ajudante' => 'Ajudante',
    'pedreiro_junior' => 'Pedreiro Júnior',
    'pedreiro_pleno' => 'Pedreiro Pleno',
    'pedreiro_senior' => 'Pedreiro Sênior',
    'gestor_contrato' => 'Gestor de Contrato',
    'ceo' => 'CEO',
    'tecnico_orcamentista' => 'Técnico Orçamentista',
];

renderHeader('Dashboard', 'dashboard');
?>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-label">Obras / Clientes</div>
        <div class="stat-value"><?= $totalEmpresas ?></div>
        <div class="stat-sub">contratos cadastrados</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Equipe</div>
        <div class="stat-value"><?= $totalFuncionarios ?></div>
        <div class="stat-sub">funcionários ativos</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Proposta Ref.</div>
        <div class="stat-value text-accent">P2904</div>
        <div class="stat-sub">R$ 9.000 · Guilherme</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">CNPJ</div>
        <div class="stat-value" style="font-size:15px; padding-top:4px; font-family:var(--mono)">36.146.602</div>
        <div class="stat-sub">/0001-07 · Jundiaí / SP</div>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
    <!-- Últimas Empresas -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Últimas Obras / Clientes</span>
            <a href="/empresas/lista.php" class="btn btn-secondary btn-sm">Ver todos</a>
        </div>
        <div class="table-wrap">
            <?php if (empty($ultimasEmpresas)): ?>
            <div class="empty-state"><div class="icon">◈</div><p>Nenhuma empresa cadastrada ainda.</p></div>
            <?php else: ?>
            <table>
                <thead><tr><th>Cliente</th><th>Regime</th><th>Cadastro</th></tr></thead>
                <tbody>
                <?php foreach ($ultimasEmpresas as $e): ?>
                <tr>
                    <td><a href="/empresas/ver.php?id=<?= $e['id'] ?>" style="text-decoration:none;"><span class="name"><?= htmlspecialchars($e['nome_cliente']) ?></span></a></td>
                    <td><span class="badge badge-yellow"><?= htmlspecialchars($e['regime_pagamento'] ?: '—') ?></span></td>
                    <td class="text-sm text-muted font-mono"><?= date('d/m/Y', strtotime($e['criado_em'])) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Últimos Funcionários -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Equipe Recente</span>
            <a href="/funcionarios/lista.php" class="btn btn-secondary btn-sm">Ver todos</a>
        </div>
        <div class="table-wrap">
            <?php if (empty($ultimosFuncionarios)): ?>
            <div class="empty-state"><div class="icon">◉</div><p>Nenhum funcionário cadastrado ainda.</p></div>
            <?php else: ?>
            <table>
                <thead><tr><th>Nome</th><th>Cargo</th><th>Desde</th></tr></thead>
                <tbody>
                <?php foreach ($ultimosFuncionarios as $f): ?>
                <tr>
                    <td><a href="/funcionarios/ver.php?id=<?= $f['id'] ?>" style="text-decoration:none;"><span class="name"><?= htmlspecialchars($f['nome']) ?></span></a></td>
                    <td class="text-sm text-muted"><?= htmlspecialchars($cargos[$f['cargo']] ?? $f['cargo']) ?></td>
                    <td class="text-sm text-muted font-mono"><?= date('d/m/Y', strtotime($f['criado_em'])) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php renderFooter(); ?>
