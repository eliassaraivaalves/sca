<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

$db = new PDO('sqlite:db_switches.sqlite');

$pesquisa = $_GET['pesquisa'] ?? '';

$query = "SELECT * FROM switches WHERE 1=1 ";
$params = [];

if ($pesquisa !== '') {
    $query .= " AND (ip LIKE ? OR mac LIKE ?) ";
    $params[] = "%$pesquisa%";
    $params[] = "%$pesquisa%";
}

$stmt = $db->prepare($query);
$stmt->execute($params);
$switches = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Contar total geral, sem filtro
$totalSwitches = $db->query("SELECT COUNT(*) FROM switches")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Listar Switches</title>
  <style>
    body { font-family: Arial,sans-serif; background:#f2f4f8; margin:0; padding:0; }
    header { background:#2563eb; padding:15px 25px; }
    header a { color:#fff; text-decoration:none; font-weight:bold; font-size:1.05rem; }
    .container { max-width:900px; margin:40px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
    h2 { text-align:center; margin-bottom:30px; }
    form {
      margin-bottom: 10px;
      display: flex;
      gap: 10px;
      flex-wrap: nowrap;
      justify-content: flex-start;
      align-items: center;
    }
    input[type="text"] {
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
      width: 180px;
      flex: none;
    }
    .btn {
      background:#2563eb; 
      color:#fff; 
      padding:8px 16px; 
      border:none; 
      border-radius:5px;
      cursor:pointer; 
      font-size:16px; 
      text-decoration:none; 
      text-align:center;
      flex: none;
    }
    .btn:hover { background:#1d4ed8; }
    .info-list {
      text-align: right;
      color: #2563eb;
      font-weight: bold;
      font-size: 1rem;
      user-select: none;
      line-height: 1.6;
      margin-bottom: 15px;
    }
    .info-list .number {
      color: #e53e3e;
      margin-left: 6px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: left;
    }
    th {
      background-color: #2563eb;
      color: white;
    }
    a.edit-btn, a.delete-btn, a.link-btn {
      padding: 5px 10px;
      border-radius: 5px;
      text-decoration: none;
      color: white;
      font-weight: 600;
      font-family: Arial, sans-serif;
      font-size: 0.9rem;
    }
    a.edit-btn { background-color: #2563eb; margin-right: 5px; }
    a.edit-btn:hover { background-color: #1d4ed8; }
    a.delete-btn { background-color: #e53e3e; margin-right: 5px; }
    a.delete-btn:hover { background-color: #9b2c2c; }
    a.link-btn { background-color: #22c55e; }
    a.link-btn:hover { background-color: #15803d; }
  </style>
</head>
<body>
<header><a href="index.php">← Voltar ao Início</a></header>
<div class="container">
  <h2>Listar Switches</h2>

  <form method="get" action="">
    <input type="text" name="pesquisa" placeholder="Pesquisar por IP ou MAC" value="<?= htmlspecialchars($pesquisa) ?>">
    <button type="submit" class="btn">Pesquisar</button>
    <a href="listar_switches.php" class="btn">Limpar</a>
  </form>

  <div class="info-list">
    <div>Switches:<span class="number"><?= $totalSwitches ?></span></div>
  </div>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Pavimento</th>
        <th>Rack</th>
        <th>IP</th>
        <th>MAC</th>
        <th>Referência</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($switches) === 0): ?>
        <tr><td colspan="7" style="text-align:center;">Nenhum switch encontrado.</td></tr>
      <?php else: ?>
        <?php foreach ($switches as $sw): ?>
          <tr>
            <td><?= htmlspecialchars($sw['id']) ?></td>
            <td><?= htmlspecialchars($sw['pavimento']) ?></td>
            <td><?= htmlspecialchars($sw['rack']) ?></td>
            <td><?= htmlspecialchars($sw['ip']) ?></td>
            <td><?= htmlspecialchars($sw['mac']) ?></td>
            <td><?= htmlspecialchars($sw['referencia']) ?></td>
            <td>
              <a href="editar_switch.php?id=<?= $sw['id'] ?>" class="edit-btn">Editar</a>
              <a href="remover_switch.php?id=<?= $sw['id'] ?>" class="delete-btn" onclick="return confirm('Tem certeza que deseja remover este switch?');">Remover</a>
              <a href="http://<?= $sw['ip'] ?>" class="link-btn" target="_blank">Link</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>
