<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

$db = new PDO('sqlite:db_computadores.sqlite');

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $db->prepare("DELETE FROM manutencoes_computador WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manutencoes_computador.php?competencia=" . urlencode($_GET['competencia']));
    exit;
}

if (isset($_GET['competencia'])) {
    $competencia = $_GET['competencia'];

    // Buscar registros do mês/competência (ex: '2025-08')
    $stmt = $db->prepare("SELECT m.*, c.patrimonio, c.localizacao FROM manutencoes_computador m 
                          LEFT JOIN computadores c ON m.computador_id = c.id 
                          WHERE m.competencia LIKE ? ORDER BY m.data DESC");
    $stmt->execute([$competencia . '%']);
    $manutencoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
      <meta charset="UTF-8" />
      <title>Manutenções Computador - <?= htmlspecialchars($competencia) ?></title>
      <style>
        body {
          font-family: Arial, sans-serif;
          background: #f2f4f8;
          margin: 0;
          padding: 0;
        }
        header {
          background: #2563eb;
          padding: 15px 25px;
        }
        header a {
          color: #fff;
          text-decoration: none;
          font-weight: bold;
          font-size: 1.05rem;
        }
        .container {
          max-width: 1000px;
          margin: 40px auto;
          background: #fff;
          padding: 30px;
          border-radius: 10px;
          box-shadow: 0 2px 8px rgba(0,0,0,0.1);
          overflow-x: auto;
        }
        h2 {
          text-align: center;
          margin-bottom: 30px;
        }
        table {
          width: 100%;
          border-collapse: collapse;
          table-layout: fixed;
          word-wrap: break-word;
        }
        th, td {
          border: 1px solid #ddd;
          padding: 10px;
          text-align: left;
          vertical-align: top;
          word-break: break-word;
          white-space: normal;
          font-size: 0.9rem;
        }
        th {
          background: #f4f4f4;
        }
        tr:nth-child(even) {
          background: #fafafa;
        }
        .btn-excluir {
          background: #dc2626;
          color: #fff;
          padding: 6px 10px;
          border: none;
          border-radius: 4px;
          cursor: pointer;
        }
        .tabela-wrapper {
          overflow-x: auto;
        }
      </style>
      <script>
        function confirmarExclusao(id, competencia) {
          if (confirm("Tem certeza que deseja excluir esta manutenção?")) {
            window.location.href = `manutencoes_computador.php?delete=${id}&competencia=${encodeURIComponent(competencia)}`;
          }
        }
      </script>
    </head>
    <body>
      <header><a href="manutencoes_computador.php">← Voltar</a></header>
      <div class="container">
        <h2>Histórico de Manutenções - <?= htmlspecialchars($competencia) ?></h2>
        <div class="tabela-wrapper">
          <table>
            <tr>
              <th>ID</th>
              <th>Patrimônio</th>
              <th>Dispositivo</th>
              <th>Localização</th>
              <th>Chamado GLPI</th>
              <th>Técnico</th>
              <th>Data</th>
              <th>Status</th>
              <th>Checklist</th>
              <th>Pendências</th>
              <th>Ações</th>
            </tr>
            <?php foreach ($manutencoes as $m): ?>
              <tr>
                <td><?= $m['id'] ?></td>
                <td><?= htmlspecialchars($m['patrimonio']) ?></td>
                <td><?= htmlspecialchars($m['dispositivo']) ?></td>
                <td><?= htmlspecialchars($m['localizacao']) ?></td>
                <td><?= htmlspecialchars($m['chamado_glpi']) ?></td>
                <td><?= htmlspecialchars($m['tecnico']) ?></td>
                <td><?= htmlspecialchars($m['data']) ?></td>
                <td><?= htmlspecialchars($m['status']) ?></td>
                <td><?= nl2br(htmlspecialchars($m['itens'])) ?></td>
                <td><?= nl2br(htmlspecialchars($m['pendencias'])) ?></td>
                <td><button class="btn-excluir" onclick="confirmarExclusao(<?= $m['id'] ?>, '<?= htmlspecialchars($competencia) ?>')">Excluir</button></td>
              </tr>
            <?php endforeach; ?>
            <?php if (count($manutencoes) === 0): ?>
              <tr><td colspan="11" style="text-align:center;">Nenhuma manutenção encontrada para esta competência.</td></tr>
            <?php endif; ?>
          </table>
        </div>
      </div>
    </body>
    </html>
    <?php
    exit;
}

// Listar competências agrupadas por mês (YYYY-MM)
$competencias = $db->query("SELECT DISTINCT substr(competencia, 1, 7) AS mes FROM manutencoes_computador ORDER BY mes DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Histórico de Manutenções - Computadores</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f2f4f8;
      margin: 0;
      padding: 0;
    }
    header {
      background: #2563eb;
      padding: 15px 25px;
    }
    header a {
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      font-size: 1.05rem;
    }
    .container {
      max-width: 600px;
      margin: 40px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
    }
    ul {
      list-style: none;
      padding: 0;
    }
    li {
      background: #eee;
      margin: 10px 0;
      padding: 15px;
      border-radius: 5px;
      font-size: 1.1rem;
      cursor: pointer;
      transition: background-color 0.2s ease;
    }
    li:hover {
      background: #ddd;
    }
    a {
      text-decoration: none;
      color: #2563eb;
      display: block;
      width: 100%;
    }
  </style>
</head>
<body>
  <header><a href="index.php">← Voltar ao Início</a></header>
  <div class="container">
    <h2>Histórico de Manutenções - Computadores</h2>
    <ul>
      <?php foreach ($competencias as $c): ?>
        <?php if (!empty($c['mes'])): ?>
         <li><a href="manutencoes_computador.php?competencia=<?= urlencode($c['mes']) ?>">
           <?= htmlspecialchars($c['mes']) ?>
         </a></li>
        <?php endif; ?>
      <?php endforeach; ?>
      <?php if (count($competencias) === 0): ?>
        <li>Nenhuma manutenção registrada.</li>
      <?php endif; ?>
    </ul>
  </div>
</body>
</html>
