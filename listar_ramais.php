<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

$db = new PDO('sqlite:db_ramais.sqlite');

$busca = $_GET['busca'] ?? '';

$sql = "SELECT * FROM ramais WHERE 1=1";
$params = [];

if ($busca !== '') {
    // Incluí ramal no filtro de busca também
    $sql .= " AND (setor LIKE ? OR ramal LIKE ? OR ip LIKE ?)";
    $buscaParam = "%$busca%";
    $params[] = $buscaParam;
    $params[] = $buscaParam;
    $params[] = $buscaParam;
}

$sql .= " ORDER BY id DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$ramais = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalRamais = $db->query("SELECT COUNT(*) FROM ramais")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Listar Ramais</title>
  <style>
    body { font-family: Arial,sans-serif; background:#f2f4f8; margin:0; padding:0; }
    header { background:#2563eb; padding:15px 25px; }
    header a { color:#fff; text-decoration:none; font-weight:bold; font-size:1.05rem; }
    .container { max-width:900px; margin:40px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }

    h2 { text-align:center; margin-bottom:20px; }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 20px;
      flex-wrap: wrap;
      gap: 10px;
    }

    form {
      display: flex;
      gap: 10px;
      flex-grow: 1;
      max-width: 400px;
    }
    form input[type="text"] {
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
      flex-grow: 1;
      font-size: 1rem;
      box-sizing: border-box;
      min-width: 200px;
    }
    form button, form a.limpar {
      background: #2563eb;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      white-space: nowrap;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: background-color 0.3s ease;
    }
    form button:hover, form a.limpar:hover {
      background: #1d4ed8;
    }
    form a.limpar {
      /* link com estilo de botão */
    }

    .info-list {
      text-align: right;
      color: #2563eb;
      font-weight: bold;
      font-size: 1rem;
      user-select: none;
      line-height: 1.6;
      min-width: 130px;
    }
    .info-list div {
      margin-bottom: 6px;
    }
    .info-list span.number {
      color: #e53e3e;
      margin-left: 6px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      font-size: 0.95rem;
    }
    th, td {
      padding: 12px 15px;
      border: 1px solid #ddd;
      text-align: left;
    }
    th {
      background: #2563eb;
      color: white;
      user-select: none;
    }
    tr:hover {
      background: #f0f4ff;
    }

    .btn {
      padding: 6px 12px;
      border: none;
      border-radius: 5px;
      color: white;
      cursor: pointer;
      font-size: 14px;
      text-decoration: none;
      display: inline-block;
      margin-right: 5px;
      white-space: nowrap;
    }
    .btn-edit {
      background-color: #2563eb;
    }
    .btn-edit:hover {
      background-color: #1d4ed8;
    }
    .btn-delete {
      background-color: #e53e3e;
    }
    .btn-delete:hover {
      background-color: #9b2c2c;
    }
    .btn-link {
      background-color: #22c55e;
    }
    .btn-link:hover {
      background-color: #15803d;
    }
  </style>
</head>
<body>
<header><a href="index.php">← Voltar ao Início</a></header>
<div class="container">
  <h2>Listar Ramais</h2>

  <div class="top-bar">
    <form method="get" action="">
      <input type="text" name="busca" placeholder="Pesquisar por setor, ramal ou IP" value="<?= htmlspecialchars($busca) ?>">
      <button type="submit">Pesquisar</button>
      <a href="listar_ramais.php" class="limpar">Limpar</a>
    </form>

    <div class="info-list">
      <div>Ramais:<span class="number"><?= $totalRamais ?></span></div>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Setor</th>
        <th>Localização</th>
        <th>Ramal</th>
        <th>IP</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($ramais) === 0): ?>
        <tr><td colspan="6" style="text-align:center;">Nenhum ramal encontrado.</td></tr>
      <?php else: ?>
        <?php foreach ($ramais as $ramal): ?>
          <tr>
            <td><?= htmlspecialchars($ramal['id'] ?? '') ?></td>
            <td><?= htmlspecialchars($ramal['setor'] ?? '') ?></td>
            <td><?= htmlspecialchars($ramal['localizacao'] ?? '') ?></td>
            <td><?= htmlspecialchars($ramal['ramal'] ?? '') ?></td>
            <td><?= htmlspecialchars($ramal['ip'] ?? '') ?></td>
            <td>
              <a href="editar_ramal.php?id=<?= urlencode($ramal['id'] ?? '') ?>" class="btn btn-edit">Editar</a>
              <a href="remover_ramal.php?id=<?= urlencode($ramal['id'] ?? '') ?>" class="btn btn-delete" onclick="return confirm('Tem certeza que deseja remover este ramal?');">Remover</a>
              <a href="http://<?= htmlspecialchars($ramal['ip'] ?? '') ?>" class="btn btn-link" target="_blank">Link</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>
