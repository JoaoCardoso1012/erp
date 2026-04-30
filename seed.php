<?php
/**
 * SCRIPT DE POPULAÇÃO INICIAL
 * Execute uma vez para carregar dados de exemplo baseados na proposta P2904
 * Acesse: http://seu-servidor/seed.php
 * Apague este arquivo após executar!
 */
require_once __DIR__ . '/includes/db.php';
$db = getDB();

echo "<pre style='font-family:monospace; padding:20px; background:#111; color:#e8c44b;'>";
echo "=== EMPREITEIRA JUNDIAÍ · Seed de Dados ===\n\n";

// Funcionários baseados na proposta
$funcionarios = [
    ['Taciano F. Cardoso', 'tecnico_orcamentista', 5500.00, '2020-03-01', '(11) 99000-0001', 'Técnico responsável pela proposta P2904'],
    ['Carlos Alberto Silva', 'gestor_contrato',     6800.00, '2019-06-15', '(11) 99000-0002', 'Gestor de contratos sênior'],
    ['João Pedro Mendes',   'pedreiro_senior',      3200.00, '2021-01-10', '(11) 99000-0003', 'Especialista em revestimentos e acabamentos'],
    ['Rafael Souza Lima',   'pedreiro_pleno',       2600.00, '2022-04-05', '(11) 99000-0004', 'Experiência em fundações e superestrutura'],
    ['Marcos Alves Costa',  'pedreiro_junior',      2100.00, '2023-02-20', '(11) 99000-0005', ''],
    ['Antônio Ferreira',    'ajudante',             1600.00, '2024-01-08', '(11) 99000-0006', ''],
    ['Pedro Henrique Dias', 'ajudante',             1600.00, '2024-03-15', '(11) 99000-0007', ''],
];

$funcIds = [];
foreach ($funcionarios as $f) {
    $stmt = $db->prepare("INSERT OR IGNORE INTO funcionarios (nome, cargo, salario, data_admissao, telefone, cidade, estado, observacoes) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->execute([$f[0], $f[1], $f[2], $f[3], $f[4], 'Jundiaí', 'SP', $f[5]]);
    $fid = $db->lastInsertId();
    if ($fid) {
        $funcIds[$f[0]] = $fid;
        echo "✓ Funcionário: {$f[0]}\n";
    }
}

echo "\n";

// Empresa baseada na proposta P2904
$stmt = $db->prepare("INSERT INTO empresas (nome_cliente, cpf_cnpj, endereco, cidade, estado, cep, regime_pagamento, observacoes) VALUES (?,?,?,?,?,?,?,?)");
$stmt->execute([
    'Guilherme · Proposta P2904',
    '',
    'Rua Vítório Cardoso de Siqueira, 169 · Jd. Cidapél',
    'Jundiaí',
    'SP',
    '',
    'À Vista',
    "Reforma residencial - Revitalização de Fachada.\nValor da proposta: R$ 9.000,00\nPrazo estimado: 20 dias úteis\nGarantia: 5 anos para estanqueidade e estabilidade estrutural.\nTécnico responsável: Taciano F. Cardoso"
]);
$eid = $db->lastInsertId();
echo "✓ Empresa/Obra: Guilherme · Proposta P2904\n\n";

// Almoxarifado da proposta P2904
$ferramentas = [
    ['Martelete', 2, 'un'],
    ['Andaime tubular', 4, 'un'],
    ['Nível a laser', 1, 'un'],
    ['Betoneira 400L', 1, 'un'],
    ['Furadeira de impacto', 2, 'un'],
    ['Serra mármore', 1, 'un'],
    ['Esquadro de alumínio 60cm', 2, 'un'],
    ['Régua de alumínio 3m', 3, 'un'],
    ['Colher de pedreiro', 5, 'un'],
    ['Desempenadeira inox', 4, 'un'],
    ['Mangotinho 1/2"', 30, 'm'],
];

foreach ($ferramentas as $ferr) {
    $db->prepare("INSERT INTO almoxarifado (empresa_id, ferramenta, quantidade, unidade) VALUES (?,?,?,?)")
       ->execute([$eid, $ferr[0], $ferr[1], $ferr[2]]);
    echo "  🔧 {$ferr[0]} — {$ferr[1]} {$ferr[2]}\n";
}

echo "\n";

// Equipe da obra
$equipe = [
    ['Taciano F. Cardoso', 'Técnico Responsável'],
    ['Carlos Alberto Silva', 'Gestor de Contrato'],
    ['João Pedro Mendes', 'Pedreiro Líder'],
    ['Rafael Souza Lima', 'Pedreiro'],
    ['Antônio Ferreira', 'Ajudante'],
];

foreach ($equipe as $e) {
    if (isset($funcIds[$e[0]])) {
        $db->prepare("INSERT INTO equipe_empresa (empresa_id, funcionario_id, funcao) VALUES (?,?,?)")
           ->execute([$eid, $funcIds[$e[0]], $e[1]]);
        echo "  👷 {$e[0]} — {$e[1]}\n";
    }
}

echo "\n✅ Seed concluído com sucesso!\n";
echo "\n⚠️  APAGUE este arquivo (seed.php) após executar!\n";
echo "\n<a href='/index.php' style='color:#e8c44b;'>→ Acessar o sistema</a>";
echo "</pre>";
?>
