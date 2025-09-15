<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

$db = new PDO('sqlite:db_computadores.sqlite');

$busca = $_GET['busca'] ?? '';

$sql = "SELECT * FROM computadores";
$params = [];

if ($busca) {
    $sql .= " WHERE patrimonio LIKE ? OR mac LIKE ? OR setor LIKE ?";
    $buscaParam = "%$busca%";
    $params = [$buscaParam, $buscaParam, $buscaParam];
}

$computadores = $db->prepare($sql);
$computadores->execute($params);
$computadores = $computadores->fetchAll(PDO::FETCH_ASSOC);

// Contadores
$totalComputadores = $db->query("SELECT COUNT(*) FROM computadores WHERE dispositivo = 'Computador'")->fetchColumn();
$totalMonitores = $db->query("SELECT COUNT(*) FROM computadores WHERE dispositivo = 'Monitor'")->fetchColumn();
$totalTeclados = $db->query("SELECT COUNT(*) FROM computadores WHERE dispositivo = 'Teclado'")->fetchColumn();
$totalNobreaks   = $db->query("SELECT COUNT(*) FROM computadores WHERE dispositivo = 'Nobreak'")->fetchColumn();
$totalEstabilizadores = $db->query("SELECT COUNT(*) FROM computadores WHERE dispositivo = 'Estabilizador'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Listar Computadores</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f2f4f8; margin:0; padding:0; }
    header { background:#2563eb; padding:15px 25px; }
    header a { color:#fff; text-decoration:none; font-weight:bold; font-size:1.05rem; }
    .container { max-width:1100px; margin:40px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
    h2 { text-align:center; margin-bottom:20px; }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    form.search-form {
      display: flex;
      gap: 10px;
      flex-grow: 1;
      max-width: 420px;
    }

    form.search-form input[type="text"] {
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
      flex-grow: 1;
      font-size: 1rem;
      box-sizing: border-box;
    }

    form.search-form button,
    form.search-form a.limpar {
      background: #2563eb;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: background-color 0.3s ease;
    }

    form.search-form button:hover,
    form.search-form a.limpar:hover {
      background: #1d4ed8;
    }

    .cards-list {
      text-align: right;
      color: #2563eb;
      font-weight: bold;
      font-size: 1rem;
      user-select: none;
      line-height: 1.6;
      min-width: 180px;
    }

    .cards-list div {
      margin-bottom: 6px;
    }

    .cards-list span.number {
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
    }

    .btn-edit {
      background-color: #2563eb;
      transition: background-color 0.3s ease;
    }

    .btn-edit:hover {
      background-color: #1d4ed8;
    }

    .btn-delete {
      background-color: #e53e3e;
      transition: background-color 0.3s ease;
    }

    .btn-delete:hover {
      background-color: #9b2c2c;
    }

    .actions {
      display: flex;
      gap: 10px;
    }
  </style>
</head>
<body>
<header><a href="index.php">← Voltar ao Início</a></header>
<div class="container">
  <h2>Listar Computadores e Periféricos</h2>

  <div class="top-bar">
    <form method="get" action="" class="search-form">
      <input type="text" name="busca" placeholder="Patrimônio, MAC ou setor" value="<?= htmlspecialchars($busca) ?>">
      <button type="submit">Pesquisar</button>
      <a href="listar_computadores.php" class="limpar">Limpar</a>
    </form>

    <div class="cards-list">
      <div>Computadores:<span class="number"><?= $totalComputadores ?></span></div>
      <div>Monitores:<span class="number"><?= $totalMonitores ?></span></div>
      <div>Teclados:<span class="number"><?= $totalTeclados ?></span></div>
      <div>Nobreaks:<span class="number"><?= $totalNobreaks ?></span></div>
      <div>Estabilizadores:<span class="number"><?= $totalEstabilizadores ?></span></div>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th>Setor</th>
        <th>Localização</th>
        <th>MAC</th>
        <th>Patrimônio</th>
        <th>Dispositivo</th>
        <th>Status</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($computadores): ?>
        <?php foreach ($computadores as $comp): ?>
          <tr>
            <td><?= htmlspecialchars($comp['setor']) ?></td>
            <td><?= htmlspecialchars($comp['localizacao']) ?></td>
            <td><?= htmlspecialchars($comp['mac']) ?></td>
            <td><?= htmlspecialchars($comp['patrimonio']) ?></td>
            <td><?= htmlspecialchars($comp['dispositivo']) ?></td>
            <td><?= htmlspecialchars($comp['status']) ?></td>
            <td class="actions">
              <a href="editar_computador.php?id=<?= $comp['id'] ?>" class="btn btn-edit">Editar</a>
              <a href="remover_computador.php?id=<?= $comp['id'] ?>" class="btn btn-delete" onclick="return confirm('Tem certeza que deseja remover este item?');">Remover</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="7" style="text-align:center;">Nenhum registro encontrado.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>
