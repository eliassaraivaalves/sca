<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

$db = new PDO('sqlite:db_ramais.sqlite');

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: listar_ramais.php');
    exit;
}

$mensagem = '';

// Buscar ramal existente
$stmt = $db->prepare("SELECT * FROM ramais WHERE id = ?");
$stmt->execute([$id]);
$ramal = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ramal) {
    header('Location: listar_ramais.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $setor = $_POST['setor'] ?? '';
    $localizacao = $_POST['localizacao'] ?? '';
    $ip = $_POST['ip'] ?? '';

    if ($setor && $localizacao && $ip) {
        $stmt = $db->prepare("UPDATE ramais SET setor = ?, localizacao = ?, ip = ? WHERE id = ?");
        $stmt->execute([$setor, $localizacao, $ip, $id]);
        $mensagem = "Ramal atualizado com sucesso!";
        // Atualizar os dados para exibir no formulário
        $ramal['setor'] = $setor;
        $ramal['localizacao'] = $localizacao;
        $ramal['ip'] = $ip;
    } else {
        $mensagem = "Preencha todos os campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Editar Ramal</title>
  <style>
    body { font-family: Arial,sans-serif; background:#f2f4f8; margin:0; padding:0; }
    header { background:#2563eb; padding:15px 25px; }
    header a { color:#fff; text-decoration:none; font-weight:bold; font-size:1.05rem; }
    .container { max-width:900px; margin:40px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
    h2 { text-align:center; margin-bottom:30px; }
    form { display:flex; flex-direction:column; gap:15px; }
    label { font-weight:bold; }
    input[type="text"] {
      width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; box-sizing:border-box;
    }
    button {
      background:#2563eb; color:#fff; padding:12px; border:none; border-radius:5px;
      cursor:pointer; font-size:16px; margin-top:20px;
    }
    button:hover { background:#1d4ed8; }
    .mensagem {
      text-align: center;
      margin-top: 15px;
      font-weight: bold;
      color: green;
    }
  </style>
</head>
<body>
<header><a href="listar_ramais.php">← Voltar à lista de Ramais</a></header>
<div class="container">
  <h2>Editar Ramal</h2>

  <?php if ($mensagem): ?>
    <p class="mensagem"><?= htmlspecialchars($mensagem) ?></p>
  <?php endif; ?>

  <form method="post" action="">
    <label for="setor">Setor:</label>
    <input type="text" id="setor" name="setor" required value="<?= htmlspecialchars($ramal['setor']) ?>">

    <label for="localizacao">Localização:</label>
    <input type="text" id="localizacao" name="localizacao" required value="<?= htmlspecialchars($ramal['localizacao']) ?>">

    <label for="ip">IP:</label>
    <input type="text" id="ip" name="ip" required pattern="^(?:\d{1,3}\.){3}\d{1,3}$" title="Digite um IP válido" value="<?= htmlspecialchars($ramal['ip']) ?>">

    <button type="submit">Atualizar</button>
  </form>
</div>
</body>
</html>
