<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';
requireLogin();

$db = getDB();
$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : null;
if (!$id) { header('Location: /funcionarios/lista.php'); exit; }

$s = $db->prepare("SELECT * FROM funcionarios WHERE id=?");
$s->execute([$id]);
$func = $s->fetch();
if (!$func) { header('Location: /funcionarios/lista.php'); exit; }

// Obras em que está alocado
$obras = $db->prepare("SELECT ee.funcao, e.id as eid, e.nome_cliente, e.cidade, e.estado FROM equipe_empresa ee JOIN empresas e ON e.id=ee.empresa_id WHERE ee.funcionario_id=? ORDER BY e.criado_em DESC");
$obras->execute([$id]);
$obras = $obras->fetchAll();

$cargos = [
    'ajudante' => 'Ajudante',
    'pedreiro_junior' => 'Pedreiro Júnior',
    'pedreiro_pleno' => 'Pedreiro Pleno',
    'pedreiro_senior' => 'Pedreiro Sênior',
    'gestor_contrato' => 'Gestor de Contrato',
    'ceo' => 'CEO',
    'tecnico_orcamentista' => 'Técnico Orçamentista',
];

renderHeader('Funcionário · ' . $func['nome'], 'funcionarios');
?>

<div class="flex-between mb-20">
    <div>
        <div class="section-title">Pessoas / Ficha do Funcionário</div>
        <p class="text-muted text-sm">ID #<?= str_pad($id, 3, '0', STR_PAD_LEFT) ?> · Admitido em <?= $func['data_admissao'] ? date('d/m/Y', strtotime($func['data_admissao'])) : '—' ?></p>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="/funcionarios/cadastro.php?id=<?= $id ?>" class="btn btn-secondary btn-sm">✏️ Editar</a>
        <a href="/funcionarios/lista.php" class="btn btn-secondary btn-sm">← Voltar</a>
    </div>
</div>

<!-- Header Card -->
<div class="card mb-20">
    <div class="card-body" style="display:flex; align-items:center; gap:20px; padding:20px 24px;">
        <div style="width:54px; height:54px; border-radius:50%; background:var(--accent-dim); border:2px solid rgba(232,196,75,0.25); display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; color:var(--accent);">
            <?= mb_strtoupper(mb_substr($func['nome'], 0, 1)) ?>
        </div>
        <div style="flex:1;">
            <div style="font-size:18px; font-weight:600; color:var(--text);"><?= htmlspecialchars($func['nome']) ?></div>
            <div style="display:flex; gap:8px; margin-top:6px; flex-wrap:wrap;">
                <span class="badge badge-yellow"><?= htmlspecialchars($cargos[$func['cargo']] ?? $func['cargo']) ?></span>
                <?php if ($func['salario']): ?>
                <span class="badge badge-green">R$ <?= number_format($func['salario'], 2, ',', '.') ?></span>
                <?php endif; ?>
                <?php if (count($obras) > 0): ?>
                <span class="badge badge-gray"><?= count($obras) ?> obra(s) ativa(s)</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px;">
    <!-- Dados profissionais -->
    <div class="card">
        <div class="card-header"><span class="card-title">◉ Dados Profissionais</span></div>
        <div class="card-body">
            <?php
            $rows = [
                'E-mail' => $func['email'] ?: '—',
                'Telefone' => $func['telefone'] ?: '—',
                'Data de Admissão' => $func['data_admissao'] ? date('d/m/Y', strtotime($func['data_admissao'])) : '—',
                'Salário' => $func['salario'] ? 'R$ ' . number_format($func['salario'], 2, ',', '.') : '—',
            ];
            foreach ($rows as $label => $val): ?>
            <div style="display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid var(--border);">
                <span class="text-sm text-muted"><?= $label ?></span>
                <span style="font-size:13.5px;"><?= htmlspecialchars($val) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Dados pessoais -->
    <div class="card">
        <div class="card-header"><span class="card-title">📋 Dados Pessoais</span></div>
        <div class="card-body">
            <?php
            $rows2 = [
                'CPF' => $func['cpf'] ?: '—',
                'RG' => $func['rg'] ?: '—',
                'Nascimento' => $func['data_nascimento'] ? date('d/m/Y', strtotime($func['data_nascimento'])) : '—',
                'Endereço' => trim(($func['endereco'] ?? '') . ', ' . ($func['cidade'] ?? '') . ' / ' . ($func['estado'] ?? ''), ', /') ?: '—',
            ];
            foreach ($rows2 as $label => $val): ?>
            <div style="display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid var(--border); gap:10px;">
                <span class="text-sm text-muted" style="flex-shrink:0;"><?= $label ?></span>
                <span style="font-size:13px; text-align:right;"><?= htmlspecialchars($val) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Obras alocado -->
<div class="card mb-20">
    <div class="card-header">
        <span class="card-title">◈ Obras / Contratos Alocado</span>
        <span class="badge badge-gray"><?= count($obras) ?></span>
    </div>
    <?php if (empty($obras)): ?>
    <div class="empty-state" style="padding:24px;"><p>Não alocado em nenhuma obra ainda.</p></div>
    <?php else: ?>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Obra / Cliente</th><th>Local</th><th>Função</th></tr></thead>
            <tbody>
            <?php foreach ($obras as $o): ?>
            <tr>
                <td><a href="/empresas/ver.php?id=<?= $o['eid'] ?>" style="text-decoration:none;"><span class="name"><?= htmlspecialchars($o['nome_cliente']) ?></span></a></td>
                <td class="text-muted text-sm"><?= htmlspecialchars(trim(($o['cidade'] ?? '') . ($o['estado'] ? ' / ' . $o['estado'] : '')) ?: '—') ?></td>
                <td><?= htmlspecialchars($o['funcao'] ?: '—') ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php if ($func['observacoes']): ?>
<div class="card">
    <div class="card-header"><span class="card-title">📝 Observações</span></div>
    <div class="card-body"><p class="text-sm" style="color:var(--text2); line-height:1.7;"><?= nl2br(htmlspecialchars($func['observacoes'])) ?></p></div>
</div>
<?php endif; ?>

<?php renderFooter(); ?>
