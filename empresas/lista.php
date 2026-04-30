<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';
requireLogin();

$db = getDB();

// Delete
if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    $db->prepare("DELETE FROM empresas WHERE id=?")->execute([$_GET['del']]);
    header('Location: /empresas/lista.php?ok=del');
    exit;
}

$busca = trim($_GET['q'] ?? '');
if ($busca) {
    $stmt = $db->prepare("SELECT * FROM empresas WHERE nome_cliente LIKE ? OR cpf_cnpj LIKE ? ORDER BY criado_em DESC");
    $stmt->execute(["%$busca%", "%$busca%"]);
} else {
    $stmt = $db->query("SELECT * FROM empresas ORDER BY criado_em DESC");
}
$empresas = $stmt->fetchAll();

renderHeader('Empresas · Listagem', 'empresas');
?>

<div class="flex-between mb-20">
    <div>
        <div class="section-title">Empresas / Clientes</div>
        <p class="text-muted text-sm"><?= count($empresas) ?> registro(s) encontrado(s)</p>
    </div>
    <a href="/empresas/cadastro.php" class="btn btn-primary">＋ Nova Empresa</a>
</div>

<?php if (isset($_GET['ok'])): ?>
<div class="alert alert-success">
    <?= $_GET['ok'] === 'del' ? 'Registro excluído com sucesso.' : 'Cadastro salvo com sucesso!' ?>
</div>
<?php endif; ?>

<!-- Busca -->
<div class="card mb-20">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex; gap:10px; align-items:center;">
            <input type="text" name="q" placeholder="Buscar por nome ou CPF/CNPJ..." value="<?= htmlspecialchars($busca) ?>" style="flex:1; max-width:400px;">
            <button type="submit" class="btn btn-secondary btn-sm">Buscar</button>
            <?php if ($busca): ?><a href="/empresas/lista.php" class="btn btn-secondary btn-sm">Limpar</a><?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <?php if (empty($empresas)): ?>
        <div class="empty-state">
            <div class="icon">◈</div>
            <p>Nenhuma empresa cadastrada ainda.<br><a href="/empresas/cadastro.php" style="color:var(--accent);">Cadastrar agora →</a></p>
        </div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Cliente / Obra</th>
                    <th>CPF / CNPJ</th>
                    <th>Cidade</th>
                    <th>Regime</th>
                    <th>Cadastro</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($empresas as $e): ?>
            <tr>
                <td class="font-mono text-muted text-sm"><?= str_pad($e['id'], 3, '0', STR_PAD_LEFT) ?></td>
                <td><a href="/empresas/ver.php?id=<?= $e['id'] ?>" style="text-decoration:none;"><span class="name"><?= htmlspecialchars($e['nome_cliente']) ?></span></a></td>
                <td class="font-mono text-sm"><?= htmlspecialchars($e['cpf_cnpj'] ?: '—') ?></td>
                <td class="text-muted"><?= htmlspecialchars(trim(($e['cidade'] ?? '') . ($e['estado'] ? ' / ' . $e['estado'] : '')) ?: '—') ?></td>
                <td><?php if ($e['regime_pagamento']): ?><span class="badge badge-yellow"><?= htmlspecialchars($e['regime_pagamento']) ?></span><?php else: ?>—<?php endif; ?></td>
                <td class="font-mono text-sm text-muted"><?= date('d/m/Y', strtotime($e['criado_em'])) ?></td>
                <td>
                    <div style="display:flex; gap:6px;">
                        <a href="/empresas/ver.php?id=<?= $e['id'] ?>" class="btn btn-secondary btn-sm">Ver</a>
                        <a href="/empresas/cadastro.php?id=<?= $e['id'] ?>" class="btn btn-secondary btn-sm">Editar</a>
                        <a href="/empresas/lista.php?del=<?= $e['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Excluir este cadastro?')">✕</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php renderFooter(); ?>
