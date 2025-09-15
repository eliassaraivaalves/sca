<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}
$db = new PDO('sqlite:db_manutencao.sqlite');
$colunas = $db->query("PRAGMA table_info(impressoras)")->fetchAll(PDO::FETCH_ASSOC);

$temSetor = false;
foreach ($colunas as $col) {
    if ($col['name'] === 'setor') {
        $temSetor = true;
        break;
    }
}

if (!$temSetor) {
    $db->exec("ALTER TABLE impressoras ADD COLUMN setor TEXT");
    echo "Coluna 'setor' adicionada com sucesso.";
} else {
    echo "Coluna 'setor' já existe.";
}
