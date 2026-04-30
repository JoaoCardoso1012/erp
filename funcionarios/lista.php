<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';
requireLogin();

$db = getDB();

if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    $db->prepare("DELETE FROM funcionarios WHERE id=?")->execute([$_GET['del']]);
    header('Location: /funcionarios/lista.php?ok=del');
    exit;
}

$busca = trim($_GET['q'] ?? '');
$cargo_filtro = trim($_GET['cargo'] ?? '');

$sql = "SELECT * FROM funcionarios WHERE 1=1";
$params = [];
if ($busca) {
    $sql .= " AND (nome LIKE ? OR cpf LIKE ?)";
    $params[] = "%$busca%"; $params[] = "%$busca%";
}
if ($cargo_filtro) {
    $sql .= " AND cargo = ?";
    $params[] = $cargo_filtro;
}
$sql .= " ORDER BY nome";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$funcionarios = $stmt->fetchAll();

$cargos = [
    'ajudante' => 'Ajudante',
    'pedreiro_junior' => 'Pedreiro Júnior',
    'pedreiro_pleno' => 'Pedreiro Pleno',
    'pedreiro_senior' => 'Pedreiro Sênior',
    'gestor_contrato' => 'Gestor de Contrato',
    'ceo' => 'CEO',
    'tecnico_orcamentista' => 'Técnico Orçamentista',
];

renderHeader('Pessoas · Funcionários', 'funcionarios');
?>

<div class="flex-between mb-20">
    <div>
        <div class="section-title">Pessoas / Funcionários</div>
        <p class="text-muted text-sm"><?= count($funcionarios) ?> registro(s) encontrado(s)</p>
    </div>
    <a href="/funcionarios/cadastro.php" class="btn btn-primary">＋ Novo Funcionário</a>
</div>

<?php if (isset($_GET['ok'])): ?>
<div class="alert alert-success"><?= $_GET['ok'] === 'del' ? 'Funcionário excluído.' : 'Operação realizada com sucesso!' ?></div>
<?php endif; ?>

<!-- Filtros -->
<div class="card mb-20">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
            <input type="text" name="q" placeholder="Buscar por nome ou CPF..." value="<?= htmlspecialchars($busca) ?>" style="flex:1; min-width:200px; max-width:320px;">
            <select name="cargo" style="width:200px;">
                <option value="">Todos os cargos</option>
                <?php foreach ($cargos as $k => $v): ?>
                <option value="<?= $k ?>" <?= $cargo_filtro === $k ? 'selected' : '' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">Filtrar</button>
            <?php if ($busca || $cargo_filtro): ?><a href="/funcionarios/lista.php" class="btn btn-secondary btn-sm">Limpar</a><?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <?php if (empty($funcionarios)): ?>
        <div class="empty-state">
            <div class="icon">◉</div>
            <p>Nenhum funcionário cadastrado.<br><a href="/funcionarios/cadastro.php" style="color:var(--accent)">Cadastrar agora →</a></p>
        </div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>Cargo</th>
                    <th>Salário</th>
                    <th>Telefone</th>
                    <th>Admissão</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($funcionarios as $f): ?>
            <tr>
                <td class="font-mono text-muted text-sm"><?= str_pad($f['id'], 3, '0', STR_PAD_LEFT) ?></td>
                <td><a href="/funcionarios/ver.php?id=<?= $f['id'] ?>" style="text-decoration:none;"><span class="name"><?= htmlspecialchars($f['nome']) ?></span></a></td>
                <td><span class="badge badge-yellow"><?= htmlspecialchars($cargos[$f['cargo']] ?? $f['cargo']) ?></span></td>
                <td class="font-mono text-sm"><?= $f['salario'] ? 'R$ ' . number_format($f['salario'], 2, ',', '.') : '—' ?></td>
                <td class="text-muted"><?= htmlspecialchars($f['telefone'] ?: '—') ?></td>
                <td class="font-mono text-sm text-muted"><?= $f['data_admissao'] ? date('d/m/Y', strtotime($f['data_admissao'])) : '—' ?></td>
                <td>
                    <div style="display:flex; gap:6px;">
                        <a href="/funcionarios/ver.php?id=<?= $f['id'] ?>" class="btn btn-secondary btn-sm">Ver</a>
                        <a href="/funcionarios/cadastro.php?id=<?= $f['id'] ?>" class="btn btn-secondary btn-sm">Editar</a>
                        <a href="/funcionarios/lista.php?del=<?= $f['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Excluir este funcionário?')">✕</a>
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
