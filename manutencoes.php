<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

// manutencoes.php
$db = new PDO('sqlite:db_manutencao.sqlite');

// Criar tabelas caso não existam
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

$db->exec("CREATE TABLE IF NOT EXISTS impressoras (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  patrimonio TEXT,
  modelo TEXT,
  localizacao TEXT
)");

// Excluir manutenção se solicitado
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $db->prepare("DELETE FROM manutencoes WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manutencoes.php?competencia=" . urlencode($_GET['competencia']));
    exit;
}

// Mostrar detalhes da competência
if (isset($_GET['competencia'])) {
    $competencia = $_GET['competencia'];

    $stmt = $db->prepare("SELECT m.*, i.patrimonio, i.modelo, i.localizacao FROM manutencoes m JOIN impressoras i ON m.impressora_id = i.id WHERE m.competencia = ? ORDER BY m.data DESC");
    $stmt->execute([$competencia]);
    $manutencoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
      <meta charset="UTF-8" />
      <title>Detalhes da Manutenção - <?= htmlspecialchars($competencia) ?></title>
      <style>
        body { font-family: Arial,sans-serif; background:#f2f4f8; margin:0; padding:0; }
        header { background:#2563eb; padding:15px 25px; }
        header a { color:#fff; text-decoration:none; font-weight:bold; font-size:1.05rem; }
        .container { max-width:1000px; margin:40px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
        h2 { text-align:center; margin-bottom:30px; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #ddd; padding:10px; text-align:left; }
        th { background:#f4f4f4; }
        tr:nth-child(even) { background:#fafafa; }
        .btn-excluir {
          background: #dc2626; color: #fff; padding: 6px 10px;
          border: none; border-radius: 4px;
          cursor: pointer; text-decoration: none;
        }
      </style>
      <script>
        function confirmarExclusao(id, competencia) {
          if (confirm("Tem certeza que deseja excluir esta manutenção?")) {
            window.location.href = `manutencoes.php?delete=${id}&competencia=${encodeURIComponent(competencia)}`;
          }
        }
      </script>
    </head>
    <body>
      <header><a href="manutencoes.php">← Voltar</a></header>
      <div class="container">
        <h2>Histórico de Manutenções <?= htmlspecialchars($competencia) ?></h2>
        <table>
          <tr>
            <th>ID</th>
            <th>Impressora</th>
            <th>Modelo</th>
            <th>Localização</th>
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
              <td><?= htmlspecialchars($m['modelo']) ?></td>
              <td><?= htmlspecialchars($m['localizacao']) ?></td>
              <td><?= htmlspecialchars($m['tecnico']) ?></td>
              <td><?= htmlspecialchars($m['data']) ?></td>
              <td><?= htmlspecialchars($m['status']) ?></td>
              <td><?= htmlspecialchars($m['itens']) ?></td>
              <td><?= nl2br(htmlspecialchars($m['pendencias'])) ?></td>
              <td>
                <button class="btn-excluir" onclick="confirmarExclusao(<?= $m['id'] ?>, '<?= htmlspecialchars($competencia) ?>')">Excluir</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </body>
    </html>
    <?php
    exit;
}

// Listar competências
$query = "SELECT competencia, COUNT(*) as total FROM manutencoes GROUP BY competencia ORDER BY competencia DESC";
$competencias = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Histórico de Manutenções - Competências</title>
  <style>
    body { font-family: Arial,sans-serif; background:#f2f4f8; margin:0; padding:0; }
    header { background:#2563eb; padding:15px 25px; }
    header a { color:#fff; text-decoration:none; font-weight:bold; font-size:1.05rem; }
    .container { max-width:600px; margin:40px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
    h2 { text-align:center; margin-bottom:30px; }
    ul { list-style:none; padding:0; }
    li {
      background:#eee; margin:10px 0; padding:15px; border-radius:5px;
      font-size:1.1rem;
      cursor:pointer;
      transition: background-color 0.2s ease;
    }
    li:hover { background:#ddd; }
    a {
      text-decoration:none; color:#2563eb;
      display:block;
      width:100%;
    }
  </style>
</head>
<body>
  <header><a href="index.php">← Voltar ao Início</a></header>
  <div class="container">
    <h2>Histórico de Manutenções</h2>
    <ul>
      <?php foreach ($competencias as $c): ?>
        <?php if (!empty($c['competencia'])): ?>
         <li>
            <a href="manutencoes.php?competencia=<?= urlencode($c['competencia']) ?>">
               <?= htmlspecialchars($c['competencia']) ?>
            </a>
          </li>
        <?php endif; ?>
      <?php endforeach; ?>
    </ul>
  </div>
</body>
</html>
