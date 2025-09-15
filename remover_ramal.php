<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: listar_ramais.php');
    exit;
}

$db = new PDO('sqlite:db_ramais.sqlite');

$stmt = $db->prepare("DELETE FROM ramais WHERE id = ?");
$stmt->execute([$id]);

header('Location: listar_ramais.php');
exit;
?>
