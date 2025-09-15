<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

$db = new PDO('sqlite:db_computadores.sqlite');
$mensagem = '';

// Buscar dados para editar
if (!isset($_GET['id'])) {
    header('Location: listar_computadores.php');
    exit;
}

$id = (int) $_GET['id'];

// Atualizar dados
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $setor = $_POST['setor'] ?? '';
    $mac = $_POST['mac'] ?? '';
    $patrimonio = $_POST['patrimonio'] ?? '';
    $dispositivo = $_POST['dispositivo'] ?? '';

    if ($setor && $mac && $patrimonio && $dispositivo) {
        $stmt = $db->prepare("UPDATE computadores SET setor = ?, mac = ?, patrimonio = ?, dispositivo = ? WHERE id = ?");
        $stmt->execute([$setor, $mac, $patrimonio, $dispositivo, $id]);
        $mensagem = "Cadastro atualizado com sucesso!";
    } else {
        $mensagem = "Preencha todos os campos.";
    }
}

// Buscar dados atuais
$stmt = $db->prepare("SELECT * FROM computadores WHERE id = ?");
$stmt->execute([$id]);
$computador = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$computador) {
    header('Location: listar_computadores.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Editar Computador</title>
  <style>
    body { font-family: Arial,sans-serif; background:#f2f4f8; margin:0; padding:0; }
    header { background:#2563eb; padding:15px 25px; }
    header a { color:#fff; text-decoration:none; font-weight:bold; font-size:1.05rem; }
    .container { max-width:900px; margin:40px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
    h2 { text-align:center; margin-bottom:30px; }
    form { display:flex; flex-direction:column; gap:15px; }
    label { font-weight:bold; }
    select, input[type="text"] {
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
<header><a href="listar_computadores.php">← Voltar à Lista</a></header>
<div class="container">
  <h2>Editar Computador</h2>

  <?php if ($mensagem): ?>
    <p class="mensagem"><?= htmlspecialchars($mensagem) ?></p>
  <?php endif; ?>

  <form method="post" action="">
    <label for="setor">Setor:</label>
    <input type="text" id="setor" name="setor" value="<?= htmlspecialchars($computador['setor']) ?>" required>

    <label for="mac">MAC:</label>
    <input type="text" id="mac" name="mac" value="<?= htmlspecialchars($computador['mac']) ?>" required>

    <label for="patrimonio">Patrimônio:</label>
    <input type="text" id="patrimonio" name="patrimonio" value="<?= htmlspecialchars($computador['patrimonio']) ?>" required>

    <label for="dispositivo">Dispositivo:</label>
    <select id="dispositivo" name="dispositivo" required>
      <option value="">Selecione</option>
      <option value="Computador" <?= $computador['dispositivo'] === 'Computador' ? 'selected' : '' ?>>Computador</option>
      <option value="Monitor" <?= $computador['dispositivo'] === 'Monitor' ? 'selected' : '' ?>>Monitor</option>
      <option value="Teclado" <?= $computador['dispositivo'] === 'Teclado' ? 'selected' : '' ?>>Teclado</option>
    </select>

    <button type="submit">Salvar Alterações</button>
  </form>
</div>
</body>
</html>
