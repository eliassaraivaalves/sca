<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: listar_computadores.php');
    exit;
}

$id = (int)$_GET['id'];

try {
    $db = new PDO('sqlite:db_computadores.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Verifica se a tabela existe antes de tentar deletar
    $result = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='computadores'")->fetch();
    if (!$result) {
        throw new Exception("Tabela 'computadores' não existe no banco de dados.");
    }

    $stmt = $db->prepare("DELETE FROM computadores WHERE id = ?");
    $stmt->execute([$id]);

    header('Location: listar_computadores.php?msg=removido');
    exit;

} catch (Exception $e) {
    echo "Erro ao remover: " . htmlspecialchars($e->getMessage());
}
