<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}
// salvar.php

try {
    $db = new PDO('sqlite:db_manutencao.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $db->exec("CREATE TABLE IF NOT EXISTS manutencoes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        impressora_id INTEGER,
        tecnico TEXT,
        data TEXT,
        status TEXT,
        pendencias TEXT,
        itens TEXT,
        competencia TEXT
    )");

    $impressora_id = $_POST['impressora_id'] ?? null;
    $tecnico = $_POST['tecnico'] ?? '';
    $data = $_POST['data'] ?? '';
    $status = $_POST['status'] ?? '';
    $pendencias = $_POST['pendencias'] ?? '';
    $itensArray = $_POST['itens'] ?? [];
    $competencia = $_POST['competencia'] ?? '';

    $itens = implode(', ', $itensArray);

    $stmt = $db->prepare("INSERT INTO manutencoes (impressora_id, tecnico, data, status, pendencias, itens, competencia) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$impressora_id, $tecnico, $data, $status, $pendencias, $itens, $competencia]);

} catch (PDOException $e) {
    echo "Erro ao salvar manutenção: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8" />
<title>Salvando...</title>
<script>
  // Após 2 segundos redireciona para checklist.php
  setTimeout(() => {
    window.location.href = 'checklist.php';
  }, 2000);
</script>
<style>
  body {
    font-family: Arial, sans-serif;
    background: #f2f4f8;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
  }
  .msg {
    background: #2563eb;
    color: white;
    padding: 20px 30px;
    border-radius: 8px;
    font-size: 1.2rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
  }
</style>
</head>
<body>
  <div class="msg">Manutenção salva com sucesso!<br>Você será redirecionado em instantes...</div>
</body>
</html>
