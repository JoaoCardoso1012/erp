<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';
requireLogin();

$db = getDB();
$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : null;
$empresa = null;
$alm = [];
$equipe = [];

if ($id) {
    $empresa = $db->prepare("SELECT * FROM empresas WHERE id=?");
    $empresa->execute([$id]);
    $empresa = $empresa->fetch();
    if (!$empresa) { header('Location: /empresas/lista.php'); exit; }
    $alm = $db->prepare("SELECT * FROM almoxarifado WHERE empresa_id=? ORDER BY id");
    $alm->execute([$id]);
    $alm = $alm->fetchAll();
    $equipe = $db->prepare("SELECT ee.*, f.nome as fnome, f.cargo FROM equipe_empresa ee JOIN funcionarios f ON f.id=ee.funcionario_id WHERE ee.empresa_id=?");
    $equipe->execute([$id]);
    $equipe = $equipe->fetchAll();
}

$mensagem = '';
$erro = '';

// POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'save';

    if ($action === 'save') {
        $campos = [
            'nome_cliente' => trim($_POST['nome_cliente'] ?? ''),
            'cpf_cnpj'     => trim($_POST['cpf_cnpj'] ?? ''),
            'endereco'     => trim($_POST['endereco'] ?? ''),
            'cidade'       => trim($_POST['cidade'] ?? ''),
            'estado'       => trim($_POST['estado'] ?? ''),
            'cep'          => trim($_POST['cep'] ?? ''),
            'telefone'     => trim($_POST['telefone'] ?? ''),
            'email'        => trim($_POST['email'] ?? ''),
            'regime_pagamento' => trim($_POST['regime_pagamento'] ?? ''),
            'observacoes'  => trim($_POST['observacoes'] ?? ''),
        ];

        if (empty($campos['nome_cliente'])) {
            $erro = 'Nome do cliente é obrigatório.';
        } else {
            // Upload PDF
            $pdfPath = $empresa['proposta_pdf'] ?? '';
            if (!empty($_FILES['proposta_pdf']['name'])) {
                $ext = strtolower(pathinfo($_FILES['proposta_pdf']['name'], PATHINFO_EXTENSION));
                if ($ext === 'pdf') {
                    $uploadDir = __DIR__ . '/../uploads/';
                    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                    $filename = 'proposta_' . time() . '_' . uniqid() . '.pdf';
                    if (move_uploaded_file($_FILES['proposta_pdf']['tmp_name'], $uploadDir . $filename)) {
                        $pdfPath = $filename;
                    }
                } else {
                    $erro = 'Apenas arquivos PDF são aceitos.';
                }
            }

            if (!$erro) {
                $campos['proposta_pdf'] = $pdfPath;
                if ($id) {
                    $sets = implode(', ', array_map(fn($k) => "$k=:$k", array_keys($campos)));
                    $stmt = $db->prepare("UPDATE empresas SET $sets WHERE id=:id");
                    $campos['id'] = $id;
                    $stmt->execute($campos);
                    $mensagem = 'Cadastro atualizado com sucesso!';
                } else {
                    $keys = implode(', ', array_keys($campos));
                    $vals = implode(', ', array_map(fn($k) => ":$k", array_keys($campos)));
                    $stmt = $db->prepare("INSERT INTO empresas ($keys) VALUES ($vals)");
                    $stmt->execute($campos);
                    $id = $db->lastInsertId();
                    header("Location: /empresas/cadastro.php?id=$id&ok=1");
                    exit;
                }
                // Reload
                $empresa = $db->prepare("SELECT * FROM empresas WHERE id=?");
                $empresa->execute([$id]);
                $empresa = $empresa->fetch();
            }
        }

    } elseif ($action === 'add_alm' && $id) {
        $ferr = trim($_POST['ferramenta'] ?? '');
        $qtd  = (int)($_POST['quantidade'] ?? 0);
        $und  = trim($_POST['unidade'] ?? 'un');
        if ($ferr) {
            $db->prepare("INSERT INTO almoxarifado (empresa_id, ferramenta, quantidade, unidade) VALUES (?,?,?,?)")->execute([$id, $ferr, $qtd, $und]);
            $mensagem = 'Item adicionado ao almoxarifado.';
        }
        $alm = $db->prepare("SELECT * FROM almoxarifado WHERE empresa_id=? ORDER BY id")->execute([$id]) ? null : [];
        $stmt2 = $db->prepare("SELECT * FROM almoxarifado WHERE empresa_id=? ORDER BY id");
        $stmt2->execute([$id]);
        $alm = $stmt2->fetchAll();

    } elseif ($action === 'del_alm' && $id) {
        $db->prepare("DELETE FROM almoxarifado WHERE id=? AND empresa_id=?")->execute([$_POST['alm_id'], $id]);
        header("Location: /empresas/cadastro.php?id=$id&ok=2");
        exit;

    } elseif ($action === 'add_equipe' && $id) {
        $fid  = (int)($_POST['funcionario_id'] ?? 0);
        $func = trim($_POST['funcao'] ?? '');
        if ($fid) {
            // Check not already added
            $existe = $db->prepare("SELECT id FROM equipe_empresa WHERE empresa_id=? AND funcionario_id=?");
            $existe->execute([$id, $fid]);
            if (!$existe->fetch()) {
                $db->prepare("INSERT INTO equipe_empresa (empresa_id, funcionario_id, funcao) VALUES (?,?,?)")->execute([$id, $fid, $func]);
                $mensagem = 'Funcionário adicionado à equipe.';
            } else {
                $erro = 'Este funcionário já está na equipe desta obra.';
            }
        }
        $stmt3 = $db->prepare("SELECT ee.*, f.nome as fnome, f.cargo FROM equipe_empresa ee JOIN funcionarios f ON f.id=ee.funcionario_id WHERE ee.empresa_id=?");
        $stmt3->execute([$id]);
        $equipe = $stmt3->fetchAll();

    } elseif ($action === 'del_equipe' && $id) {
        $db->prepare("DELETE FROM equipe_empresa WHERE id=? AND empresa_id=?")->execute([$_POST['equipe_id'], $id]);
        header("Location: /empresas/cadastro.php?id=$id&ok=3");
        exit;
    }
}

if (isset($_GET['ok'])) $mensagem = 'Operação realizada com sucesso!';

// Todos funcionários para seleção
$todosFuncs = $db->query("SELECT id, nome, cargo FROM funcionarios ORDER BY nome")->fetchAll();

$cargos = [
    'ajudante' => 'Ajudante',
    'pedreiro_junior' => 'Pedreiro Júnior',
    'pedreiro_pleno' => 'Pedreiro Pleno',
    'pedreiro_senior' => 'Pedreiro Sênior',
    'gestor_contrato' => 'Gestor de Contrato',
    'ceo' => 'CEO',
    'tecnico_orcamentista' => 'Técnico Orçamentista',
];

$isEdit = $id && $empresa;
renderHeader($isEdit ? 'Editar Empresa' : 'Nova Empresa', $isEdit ? 'empresas' : 'empresa-nova');
?>

<div class="flex-between mb-20">
    <div>
        <div class="section-title">Empresas / <?= $isEdit ? 'Editar Cadastro' : 'Novo Cadastro' ?></div>
        <?php if ($isEdit): ?><p class="text-muted text-sm">ID #<?= str_pad($id, 3, '0', STR_PAD_LEFT) ?> · <?= htmlspecialchars($empresa['nome_cliente']) ?></p><?php endif; ?>
    </div>
    <a href="/empresas/lista.php" class="btn btn-secondary btn-sm">← Voltar</a>
</div>

<?php if ($mensagem): ?><div class="alert alert-success"><?= htmlspecialchars($mensagem) ?></div><?php endif; ?>
<?php if ($erro): ?><div class="alert alert-error"><?= htmlspecialchars($erro) ?></div><?php endif; ?>

<!-- DADOS PRINCIPAIS -->
<div class="card mb-20">
    <div class="card-header"><span class="card-title">◈ Dados do Cliente / Obra</span></div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="save">
            <div class="form-grid form-grid-2 mb-16">
                <div class="form-group full">
                    <label>Nome do Cliente / Obra *</label>
                    <input type="text" name="nome_cliente" value="<?= htmlspecialchars($empresa['nome_cliente'] ?? '') ?>" placeholder="Ex: Guilherme · Revitalização de Fachada" required>
                </div>
                <div class="form-group">
                    <label>CPF / CNPJ</label>
                    <input type="text" name="cpf_cnpj" value="<?= htmlspecialchars($empresa['cpf_cnpj'] ?? '') ?>" placeholder="000.000.000-00">
                </div>
                <div class="form-group">
                    <label>Telefone</label>
                    <input type="text" name="telefone" value="<?= htmlspecialchars($empresa['telefone'] ?? '') ?>" placeholder="(11) 00000-0000">
                </div>
                <div class="form-group">
                    <label>E-mail</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($empresa['email'] ?? '') ?>" placeholder="cliente@email.com">
                </div>
                <div class="form-group">
                    <label>Regime de Pagamento</label>
                    <select name="regime_pagamento">
                        <option value="">Selecione...</option>
                        <?php foreach (['À Vista','Cartão de Crédito','Financiamento Caixa','Parcelado','Outro'] as $r): ?>
                        <option value="<?= $r ?>" <?= ($empresa['regime_pagamento'] ?? '') === $r ? 'selected' : '' ?>><?= $r ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="divider"></div>
            <div class="section-title">Endereço da Obra</div>
            <div class="form-grid form-grid-3 mb-16">
                <div class="form-group full" style="grid-column:1/-1">
                    <label>Endereço</label>
                    <input type="text" name="endereco" value="<?= htmlspecialchars($empresa['endereco'] ?? '') ?>" placeholder="Rua Vítório Cardoso de Siqueira, 169">
                </div>
                <div class="form-group">
                    <label>Cidade</label>
                    <input type="text" name="cidade" value="<?= htmlspecialchars($empresa['cidade'] ?? '') ?>" placeholder="Jundiaí">
                </div>
                <div class="form-group">
                    <label>Estado</label>
                    <input type="text" name="estado" value="<?= htmlspecialchars($empresa['estado'] ?? '') ?>" placeholder="SP" maxlength="2">
                </div>
                <div class="form-group">
                    <label>CEP</label>
                    <input type="text" name="cep" value="<?= htmlspecialchars($empresa['cep'] ?? '') ?>" placeholder="00000-000">
                </div>
            </div>

            <div class="divider"></div>
            <div class="section-title">Proposta Comercial</div>
            <div class="form-grid form-grid-2 mb-16">
                <div class="form-group">
                    <label>Anexar Proposta (PDF)</label>
                    <input type="file" name="proposta_pdf" accept="application/pdf">
                    <?php if (!empty($empresa['proposta_pdf'])): ?>
                    <span class="text-sm" style="color:var(--success); margin-top:4px;">
                        ✓ PDF anexado: <a href="/uploads/<?= htmlspecialchars($empresa['proposta_pdf']) ?>" target="_blank" style="color:var(--accent);"><?= htmlspecialchars($empresa['proposta_pdf']) ?></a>
                    </span>
                    <?php endif; ?>
                </div>
                <div class="form-group full">
                    <label>Observações</label>
                    <textarea name="observacoes" placeholder="Notas sobre a obra, condições especiais, prazo estimado..."><?= htmlspecialchars($empresa['observacoes'] ?? '') ?></textarea>
                </div>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <a href="/empresas/lista.php" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">💾 <?= $isEdit ? 'Salvar Alterações' : 'Cadastrar Empresa' ?></button>
            </div>
        </form>
    </div>
</div>

<?php if ($isEdit): ?>

<!-- ALMOXARIFADO -->
<div class="card mb-20">
    <div class="card-header">
        <span class="card-title">🔧 Almoxarifado · Ferramentas e Materiais</span>
        <span class="badge badge-gray"><?= count($alm) ?> item(s)</span>
    </div>
    <div class="card-body">
        <!-- Add item -->
        <form method="POST" style="display:grid; grid-template-columns:1fr 120px 100px auto; gap:10px; align-items:flex-end; margin-bottom:20px;">
            <input type="hidden" name="action" value="add_alm">
            <div class="form-group" style="margin:0">
                <label>Ferramenta / Material</label>
                <input type="text" name="ferramenta" placeholder="Ex: Martelete, Andaime, Nível..." required>
            </div>
            <div class="form-group" style="margin:0">
                <label>Quantidade</label>
                <input type="number" name="quantidade" min="0" value="1" required>
            </div>
            <div class="form-group" style="margin:0">
                <label>Unidade</label>
                <select name="unidade">
                    <?php foreach (['un','m','m²','m³','kg','L','VB','cx','pc'] as $u): ?>
                    <option value="<?= $u ?>"><?= $u ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">＋ Adicionar</button>
        </form>

        <?php if (empty($alm)): ?>
        <div class="empty-state" style="padding:24px"><p>Nenhum item no almoxarifado.</p></div>
        <?php else: ?>
        <table>
            <thead><tr><th>Ferramenta / Material</th><th>Qtd</th><th>Unidade</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($alm as $item): ?>
            <tr>
                <td><span class="name"><?= htmlspecialchars($item['ferramenta']) ?></span></td>
                <td class="font-mono"><?= $item['quantidade'] ?></td>
                <td class="text-muted text-sm"><?= htmlspecialchars($item['unidade']) ?></td>
                <td>
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="action" value="del_alm">
                        <input type="hidden" name="alm_id" value="<?= $item['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm btn-icon" onclick="return confirm('Remover item?')">✕</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<!-- EQUIPE RESPONSÁVEL -->
<div class="card mb-20">
    <div class="card-header">
        <span class="card-title">👷 Equipe Responsável</span>
        <span class="badge badge-gray"><?= count($equipe) ?> membro(s)</span>
    </div>
    <div class="card-body">
        <!-- Add membro -->
        <?php if (empty($todosFuncs)): ?>
        <div class="alert alert-error">Nenhum funcionário cadastrado. <a href="/funcionarios/cadastro.php" style="color:var(--accent)">Cadastre funcionários primeiro →</a></div>
        <?php else: ?>
        <form method="POST" style="display:grid; grid-template-columns:1fr 200px auto; gap:10px; align-items:flex-end; margin-bottom:20px;">
            <input type="hidden" name="action" value="add_equipe">
            <div class="form-group" style="margin:0">
                <label>Funcionário</label>
                <select name="funcionario_id" required>
                    <option value="">Selecione o funcionário...</option>
                    <?php foreach ($todosFuncs as $f): ?>
                    <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['nome']) ?> · <?= htmlspecialchars($cargos[$f['cargo']] ?? $f['cargo']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="margin:0">
                <label>Função nesta obra</label>
                <input type="text" name="funcao" placeholder="Ex: Encarregado, Pedreiro...">
            </div>
            <button type="submit" class="btn btn-primary">＋ Adicionar</button>
        </form>
        <?php endif; ?>

        <?php if (empty($equipe)): ?>
        <div class="empty-state" style="padding:24px"><p>Nenhum funcionário na equipe desta obra.</p></div>
        <?php else: ?>
        <table>
            <thead><tr><th>Funcionário</th><th>Cargo</th><th>Função na Obra</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($equipe as $m): ?>
            <tr>
                <td><a href="/funcionarios/ver.php?id=<?= $m['funcionario_id'] ?>" style="text-decoration:none;"><span class="name"><?= htmlspecialchars($m['fnome']) ?></span></a></td>
                <td class="text-muted text-sm"><?= htmlspecialchars($cargos[$m['cargo']] ?? $m['cargo']) ?></td>
                <td><?= htmlspecialchars($m['funcao'] ?: '—') ?></td>
                <td>
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="action" value="del_equipe">
                        <input type="hidden" name="equipe_id" value="<?= $m['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm btn-icon" onclick="return confirm('Remover da equipe?')">✕</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php else: ?>
<div class="card" style="border-color: rgba(232,196,75,0.15); background: var(--accent-dim2);">
    <div class="card-body" style="padding:16px 20px;">
        <p class="text-sm" style="color:var(--accent);">💡 Após cadastrar a empresa, você poderá gerenciar o almoxarifado e a equipe responsável.</p>
    </div>
</div>
<?php endif; ?>

<?php renderFooter(); ?>
