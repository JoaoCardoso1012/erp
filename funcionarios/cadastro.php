<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';
requireLogin();

$db = getDB();
$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : null;
$func = null;

if ($id) {
    $s = $db->prepare("SELECT * FROM funcionarios WHERE id=?");
    $s->execute([$id]);
    $func = $s->fetch();
    if (!$func) { header('Location: /funcionarios/lista.php'); exit; }
}

$mensagem = '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $campos = [
        'nome'           => trim($_POST['nome'] ?? ''),
        'cargo'          => trim($_POST['cargo'] ?? ''),
        'salario'        => $_POST['salario'] !== '' ? (float)str_replace(['.', ','], ['', '.'], $_POST['salario']) : null,
        'cpf'            => trim($_POST['cpf'] ?? ''),
        'rg'             => trim($_POST['rg'] ?? ''),
        'data_nascimento'=> trim($_POST['data_nascimento'] ?? '') ?: null,
        'telefone'       => trim($_POST['telefone'] ?? ''),
        'email'          => trim($_POST['email'] ?? ''),
        'endereco'       => trim($_POST['endereco'] ?? ''),
        'cidade'         => trim($_POST['cidade'] ?? ''),
        'estado'         => trim($_POST['estado'] ?? ''),
        'cep'            => trim($_POST['cep'] ?? ''),
        'data_admissao'  => trim($_POST['data_admissao'] ?? '') ?: null,
        'observacoes'    => trim($_POST['observacoes'] ?? ''),
    ];

    if (empty($campos['nome'])) {
        $erro = 'Nome do funcionário é obrigatório.';
    } elseif (empty($campos['cargo'])) {
        $erro = 'Cargo é obrigatório.';
    } else {
        if ($id) {
            $sets = implode(', ', array_map(fn($k) => "$k=:$k", array_keys($campos)));
            $stmt = $db->prepare("UPDATE funcionarios SET $sets WHERE id=:id");
            $campos['id'] = $id;
            $stmt->execute($campos);
            $mensagem = 'Ficha atualizada com sucesso!';
            $s = $db->prepare("SELECT * FROM funcionarios WHERE id=?");
            $s->execute([$id]);
            $func = $s->fetch();
        } else {
            $keys = implode(', ', array_keys($campos));
            $vals = implode(', ', array_map(fn($k) => ":$k", array_keys($campos)));
            $stmt = $db->prepare("INSERT INTO funcionarios ($keys) VALUES ($vals)");
            $stmt->execute($campos);
            $newId = $db->lastInsertId();
            header("Location: /funcionarios/cadastro.php?id=$newId&ok=1");
            exit;
        }
    }
}

if (isset($_GET['ok'])) $mensagem = 'Funcionário cadastrado com sucesso!';

$cargos = [
    'ajudante'           => 'Ajudante',
    'pedreiro_junior'    => 'Pedreiro Júnior',
    'pedreiro_pleno'     => 'Pedreiro Pleno',
    'pedreiro_senior'    => 'Pedreiro Sênior',
    'gestor_contrato'    => 'Gestor de Contrato',
    'ceo'                => 'CEO',
    'tecnico_orcamentista' => 'Técnico Orçamentista',
];

$isEdit = $id && $func;
renderHeader($isEdit ? 'Editar Funcionário' : 'Novo Funcionário', $isEdit ? 'funcionarios' : 'funcionario-novo');
?>

<div class="flex-between mb-20">
    <div>
        <div class="section-title">Pessoas / <?= $isEdit ? 'Editar Funcionário' : 'Novo Funcionário' ?></div>
        <?php if ($isEdit): ?><p class="text-muted text-sm">ID #<?= str_pad($id, 3, '0', STR_PAD_LEFT) ?> · <?= htmlspecialchars($func['nome']) ?></p><?php endif; ?>
    </div>
    <a href="/funcionarios/lista.php" class="btn btn-secondary btn-sm">← Voltar</a>
</div>

<?php if ($mensagem): ?><div class="alert alert-success"><?= htmlspecialchars($mensagem) ?></div><?php endif; ?>
<?php if ($erro): ?><div class="alert alert-error"><?= htmlspecialchars($erro) ?></div><?php endif; ?>

<form method="POST">
    <!-- IDENTIFICAÇÃO -->
    <div class="card mb-20">
        <div class="card-header"><span class="card-title">◉ Identificação Profissional</span></div>
        <div class="card-body">
            <div class="form-grid form-grid-2 mb-16">
                <div class="form-group full">
                    <label>Nome Completo *</label>
                    <input type="text" name="nome" value="<?= htmlspecialchars($func['nome'] ?? '') ?>" placeholder="Nome completo do funcionário" required>
                </div>
                <div class="form-group">
                    <label>Cargo *</label>
                    <select name="cargo" required>
                        <option value="">Selecione o cargo...</option>
                        <?php foreach ($cargos as $k => $v): ?>
                        <option value="<?= $k ?>" <?= ($func['cargo'] ?? '') === $k ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Salário (R$)</label>
                    <input type="text" name="salario" value="<?= isset($func['salario']) && $func['salario'] !== null ? number_format($func['salario'], 2, ',', '.') : '' ?>" placeholder="0,00">
                </div>
                <div class="form-group">
                    <label>Data de Admissão</label>
                    <input type="date" name="data_admissao" value="<?= htmlspecialchars($func['data_admissao'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>E-mail Profissional</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($func['email'] ?? '') ?>" placeholder="nome@construtora.com">
                </div>
            </div>
        </div>
    </div>

    <!-- INFORMAÇÕES PESSOAIS -->
    <div class="card mb-20">
        <div class="card-header"><span class="card-title">📋 Informações Pessoais</span></div>
        <div class="card-body">
            <div class="form-grid form-grid-2 mb-16">
                <div class="form-group">
                    <label>CPF</label>
                    <input type="text" name="cpf" value="<?= htmlspecialchars($func['cpf'] ?? '') ?>" placeholder="000.000.000-00">
                </div>
                <div class="form-group">
                    <label>RG</label>
                    <input type="text" name="rg" value="<?= htmlspecialchars($func['rg'] ?? '') ?>" placeholder="00.000.000-0">
                </div>
                <div class="form-group">
                    <label>Data de Nascimento</label>
                    <input type="date" name="data_nascimento" value="<?= htmlspecialchars($func['data_nascimento'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Telefone / WhatsApp</label>
                    <input type="text" name="telefone" value="<?= htmlspecialchars($func['telefone'] ?? '') ?>" placeholder="(11) 00000-0000">
                </div>
            </div>

            <div class="divider"></div>
            <div class="section-title">Endereço Residencial</div>
            <div class="form-grid form-grid-3">
                <div class="form-group full" style="grid-column:1/-1">
                    <label>Endereço</label>
                    <input type="text" name="endereco" value="<?= htmlspecialchars($func['endereco'] ?? '') ?>" placeholder="Rua, número, complemento">
                </div>
                <div class="form-group">
                    <label>Cidade</label>
                    <input type="text" name="cidade" value="<?= htmlspecialchars($func['cidade'] ?? '') ?>" placeholder="Jundiaí">
                </div>
                <div class="form-group">
                    <label>Estado</label>
                    <input type="text" name="estado" value="<?= htmlspecialchars($func['estado'] ?? '') ?>" placeholder="SP" maxlength="2">
                </div>
                <div class="form-group">
                    <label>CEP</label>
                    <input type="text" name="cep" value="<?= htmlspecialchars($func['cep'] ?? '') ?>" placeholder="00000-000">
                </div>
            </div>
        </div>
    </div>

    <!-- OBSERVAÇÕES -->
    <div class="card mb-20">
        <div class="card-header"><span class="card-title">📝 Observações</span></div>
        <div class="card-body">
            <div class="form-group">
                <label>Notas / Informações Adicionais</label>
                <textarea name="observacoes" rows="4" placeholder="Especialidades, certificados, informações relevantes..."><?= htmlspecialchars($func['observacoes'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <div style="display:flex; gap:10px; justify-content:flex-end;">
        <a href="/funcionarios/lista.php" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">💾 <?= $isEdit ? 'Salvar Alterações' : 'Cadastrar Funcionário' ?></button>
    </div>
</form>

<?php renderFooter(); ?>
