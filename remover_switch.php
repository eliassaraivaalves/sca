<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

$db = new PDO('sqlite:db_switches.sqlite');

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: listar_switches.php');
    exit;
}

// Confirmar se o switch existe
$stmt = $db->prepare("SELECT * FROM switches WHERE id = ?");
$stmt->execute([$id]);
$switch = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$switch) {
    header('Location: listar_switches.php');
    exit;
}

// Se confirmou exclusão (ex: via GET confirm=yes)
if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    $stmt = $db->prepare("DELETE FROM switches WHERE id = ?");
    $stmt->execute([$id]);
    // Redireciona para lista após exclusão
    header('Location: listar_switches.php?msg=excluido');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Remover Switch</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f2f4f8; margin:0; padding:0; }
    header { background:#2563eb; padding:15px 25px; }
    header a { color:#fff; text-decoration:none; font-weight:bold; font-size:1.05rem; }
    .container { max-width:600px; margin:40px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); text-align:center; }
    button {
      background:#e53e3e; color:#fff; padding:12px 25px; border:none; border-radius:5px;
      cursor:pointer; font-size:16px; margin: 20px 10px 0 10px;
    }
    button:hover { background:#9b2c2c; }
    a.cancel-btn {
      display: inline-block;
      margin-top: 20px;
      color: #2563eb;
      font-weight: bold;
      text-decoration: none;
      font-size: 1.1rem;
    }
    a.cancel-btn:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
<header><a href="listar_switches.php">← Voltar à lista de Switches</a></header>
<div class="container">
  <h2>Confirma exclusão do switch?</h2>
  <p><strong>Pavimento:</strong> <?= htmlspecialchars($switch['pavimento']) ?></p>
  <p><strong>Rack:</strong> <?= htmlspecialchars($switch['rack']) ?></p>
  <p><strong>IP:</strong> <?= htmlspecialchars($switch['ip']) ?></p>
  <p><strong>MAC:</strong> <?= htmlspecialchars($switch['mac']) ?></p>
  <p><strong>Referência:</strong> <?= htmlspecialchars($switch['referencia']) ?></p>
  <p><strong>Marca:</strong> <?= htmlspecialchars($switch['marca']) ?></p>
  <p><strong>Modelo:</strong> <?= htmlspecialchars($switch['modelo']) ?></p>

  <p>Tem certeza que deseja remover este switch?</p>

  <a href="remover_switch.php?id=<?= urlencode($id) ?>&confirm=yes"><button>Sim, remover</button></a>
  <a href="listar_switches.php" class="cancel-btn">Cancelar</a>
</div>
</body>
</html>
