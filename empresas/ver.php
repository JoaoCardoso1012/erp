<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';
requireLogin();

$db = getDB();
$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : null;
if (!$id) { header('Location: /empresas/lista.php'); exit; }

$empresa = $db->prepare("SELECT * FROM empresas WHERE id=?");
$empresa->execute([$id]);
$empresa = $empresa->fetch();
if (!$empresa) { header('Location: /empresas/lista.php'); exit; }

$alm = $db->prepare("SELECT * FROM almoxarifado WHERE empresa_id=? ORDER BY ferramenta");
$alm->execute([$id]);
$alm = $alm->fetchAll();

$equipe = $db->prepare("SELECT ee.*, f.nome as fnome, f.cargo, f.telefone as ftel FROM equipe_empresa ee JOIN funcionarios f ON f.id=ee.funcionario_id WHERE ee.empresa_id=?");
$equipe->execute([$id]);
$equipe = $equipe->fetchAll();

$cargos = [
    'ajudante' => 'Ajudante',
    'pedreiro_junior' => 'Pedreiro Júnior',
    'pedreiro_pleno' => 'Pedreiro Pleno',
    'pedreiro_senior' => 'Pedreiro Sênior',
    'gestor_contrato' => 'Gestor de Contrato',
    'ceo' => 'CEO',
    'tecnico_orcamentista' => 'Técnico Orçamentista',
];

renderHeader('Empresa · ' . $empresa['nome_cliente'], 'empresas');
?>

<div class="flex-between mb-20">
    <div>
        <div class="section-title">Empresas / Detalhes</div>
        <p class="text-muted text-sm">ID #<?= str_pad($id, 3, '0', STR_PAD_LEFT) ?> · Cadastrado em <?= date('d/m/Y', strtotime($empresa['criado_em'])) ?></p>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="/empresas/cadastro.php?id=<?= $id ?>" class="btn btn-secondary btn-sm">✏️ Editar</a>
        <a href="/empresas/lista.php" class="btn btn-secondary btn-sm">← Voltar</a>
    </div>
</div>

<!-- DADOS -->
<div style="display:grid; grid-template-columns:2fr 1fr; gap:20px; margin-bottom:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">◈ Dados do Cliente</span></div>
        <div class="card-body">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                <div>
                    <div class="text-sm text-muted" style="margin-bottom:2px;">Nome</div>
                    <div style="font-weight:600; font-size:15px;"><?= htmlspecialchars($empresa['nome_cliente']) ?></div>
                </div>
                <div>
                    <div class="text-sm text-muted" style="margin-bottom:2px;">CPF / CNPJ</div>
                    <div class="font-mono"><?= htmlspecialchars($empresa['cpf_cnpj'] ?: '—') ?></div>
                </div>
                <div>
                    <div class="text-sm text-muted" style="margin-bottom:2px;">Telefone</div>
                    <div><?= htmlspecialchars($empresa['telefone'] ?: '—') ?></div>
                </div>
                <div>
                    <div class="text-sm text-muted" style="margin-bottom:2px;">E-mail</div>
                    <div><?= htmlspecialchars($empresa['email'] ?: '—') ?></div>
                </div>
                <div style="grid-column:1/-1;">
                    <div class="text-sm text-muted" style="margin-bottom:2px;">Endereço da Obra</div>
                    <div><?= htmlspecialchars(trim($empresa['endereco'] . ', ' . $empresa['cidade'] . ' / ' . $empresa['estado'], ', /') ?: '—') ?></div>
                </div>
                <?php if ($empresa['observacoes']): ?>
                <div style="grid-column:1/-1;">
                    <div class="text-sm text-muted" style="margin-bottom:2px;">Observações</div>
                    <div class="text-sm"><?= nl2br(htmlspecialchars($empresa['observacoes'])) ?></div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">💳 Condições</span></div>
        <div class="card-body">
            <div style="margin-bottom:16px;">
                <div class="text-sm text-muted" style="margin-bottom:6px;">Regime de Pagamento</div>
                <?php if ($empresa['regime_pagamento']): ?>
                <span class="badge badge-yellow" style="font-size:13px; padding:4px 12px;"><?= htmlspecialchars($empresa['regime_pagamento']) ?></span>
                <?php else: ?><span class="text-muted">Não definido</span><?php endif; ?>
            </div>
            <div>
                <div class="text-sm text-muted" style="margin-bottom:6px;">Proposta PDF</div>
                <?php if (!empty($empresa['proposta_pdf'])): ?>
                <a href="/uploads/<?= htmlspecialchars($empresa['proposta_pdf']) ?>" target="_blank" class="btn btn-secondary btn-sm">📄 Visualizar PDF</a>
                <?php else: ?>
                <span class="text-muted text-sm">Nenhum PDF anexado</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ALMOXARIFADO -->
<div class="card mb-20">
    <div class="card-header">
        <span class="card-title">🔧 Almoxarifado</span>
        <div style="display:flex; align-items:center; gap:10px;">
            <span class="badge badge-gray"><?= count($alm) ?> item(s)</span>
            <a href="/empresas/cadastro.php?id=<?= $id ?>" class="btn btn-secondary btn-sm">Gerenciar</a>
        </div>
    </div>
    <?php if (empty($alm)): ?>
    <div class="empty-state"><p>Nenhum item cadastrado.</p></div>
    <?php else: ?>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Ferramenta / Material</th><th>Quantidade</th><th>Unidade</th></tr></thead>
            <tbody>
            <?php foreach ($alm as $item): ?>
            <tr>
                <td><span class="name"><?= htmlspecialchars($item['ferramenta']) ?></span></td>
                <td class="font-mono"><?= $item['quantidade'] ?></td>
                <td class="text-muted text-sm"><?= htmlspecialchars($item['unidade']) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<!-- EQUIPE -->
<div class="card">
    <div class="card-header">
        <span class="card-title">👷 Equipe Responsável</span>
        <div style="display:flex; align-items:center; gap:10px;">
            <span class="badge badge-gray"><?= count($equipe) ?> membro(s)</span>
            <a href="/empresas/cadastro.php?id=<?= $id ?>" class="btn btn-secondary btn-sm">Gerenciar</a>
        </div>
    </div>
    <?php if (empty($equipe)): ?>
    <div class="empty-state"><p>Nenhum funcionário alocado nesta obra.</p></div>
    <?php else: ?>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Funcionário</th><th>Cargo</th><th>Função na Obra</th><th>Contato</th></tr></thead>
            <tbody>
            <?php foreach ($equipe as $m): ?>
            <tr>
                <td><a href="/funcionarios/ver.php?id=<?= $m['funcionario_id'] ?>" style="text-decoration:none;"><span class="name"><?= htmlspecialchars($m['fnome']) ?></span></a></td>
                <td><span class="badge badge-yellow"><?= htmlspecialchars($cargos[$m['cargo']] ?? $m['cargo']) ?></span></td>
                <td class="text-muted"><?= htmlspecialchars($m['funcao'] ?: '—') ?></td>
                <td class="text-sm text-muted"><?= htmlspecialchars($m['ftel'] ?: '—') ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php renderFooter(); ?>
