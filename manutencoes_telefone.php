<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

$db = new PDO('sqlite:db_ramais.sqlite');

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $db->prepare("DELETE FROM manutencao_telefone WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manutencoes_telefone.php?data=" . urlencode($_GET['data']));
    exit;
}

if (isset($_GET['data'])) {
    $dataFiltro = $_GET['data'];

    // Busca todos os registros do mês selecionado (data LIKE 'YYYY-MM%')
    $stmt = $db->prepare("SELECT * FROM manutencao_telefone WHERE data LIKE ? ORDER BY data DESC");
    $stmt->execute([$dataFiltro . '%']);
    $manutencoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
      <meta charset="UTF-8" />
      <title>Manutenções Telefone - <?= htmlspecialchars($dataFiltro) ?></title>
      <style>
        body { font-family: Arial, sans-serif; background:#f2f4f8; margin:0; padding:0; }
        header { background:#2563eb; padding:15px 25px; }
        header a { color:#fff; text-decoration:none; font-weight:bold; font-size:1.05rem; }
        .container { max-width:1000px; margin:40px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
        h2 { text-align:center; margin-bottom:30px; }
        table { width:100%; border-collapse: collapse; table-layout: fixed; }
        th, td {
          border:1px solid #ddd;
          padding:10px;
          text-align:left;
          word-wrap: break-word;
          white-space: normal;
          font-size: 0.9rem;
        }
        th { background:#f4f4f4; }
        tr:nth-child(even) { background:#fafafa; }
        .btn-excluir {
          background:#dc2626;
          color:#fff;
          padding:6px 10px;
          border:none;
          border-radius:4px;
          cursor:pointer;
          text-decoration:none;
        }
      </style>
      <script>
        function confirmarExclusao(id, data) {
          if (confirm("Tem certeza que deseja excluir esta manutenção?")) {
            window.location.href = `manutencoes_telefone.php?delete=${id}&data=${encodeURIComponent(data)}`;
          }
        }
      </script>
    </head>
    <body>
      <header><a href="manutencoes_telefone.php">← Voltar</a></header>
      <div class="container">
        <h2>Histórico de Manutenções - <?= htmlspecialchars($dataFiltro) ?></h2>
        <table>
          <tr>
            <th>ID</th>
            <th>Setor</th>
            <th>Local</th>
            <th>Técnico</th>
            <th>Status</th>
            <th>Data</th>
            <th>Checklist</th>
            <th>Tipo</th>
            <th>Detalhes</th>
            <th>Ações</th>
          </tr>
          <?php foreach ($manutencoes as $m): ?>
            <tr>
              <td><?= $m['id'] ?></td>
              <td><?= htmlspecialchars($m['setor']) ?></td>
              <td><?= htmlspecialchars($m['localizacao']) ?></td>
              <td><?= htmlspecialchars($m['tecnico']) ?></td>
              <td><?= htmlspecialchars($m['status']) ?></td>
              <td><?= htmlspecialchars($m['data']) ?></td>
              <td><?= nl2br(htmlspecialchars($m['checklist'])) ?></td>
              <td><?= htmlspecialchars($m['defeito_tipo']) ?></td>
              <td><?= nl2br(htmlspecialchars($m['detalhamento'])) ?></td>
              <td>
                <button class="btn-excluir" onclick="confirmarExclusao(<?= $m['id'] ?>, '<?= htmlspecialchars($dataFiltro) ?>')">Excluir</button>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if(count($manutencoes) === 0): ?>
            <tr><td colspan="10" style="text-align:center;">Nenhuma manutenção encontrada para esta data.</td></tr>
          <?php endif; ?>
        </table>
      </div>
    </body>
    </html>
    <?php
    exit;
}

// Listagem agrupada por mês (YYYY-MM) sem mostrar o número de registros
$datas = $db->query("SELECT DISTINCT substr(data, 1, 7) AS mes FROM manutencao_telefone ORDER BY mes DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Histórico de Manutenções - Telefones</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f2f4f8; margin:0; padding:0; }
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
    <h2>Histórico de Manutenções - Telefones</h2>
    <ul>
      <?php foreach ($datas as $d): ?>
        <?php if (!empty($d['mes'])): ?>
         <li><a href="manutencoes_telefone.php?data=<?= urlencode($d['mes']) ?>">
           <?= htmlspecialchars($d['mes']) ?>
         </a></li>
        <?php endif; ?>
      <?php endforeach; ?>
      <?php if (count($datas) === 0): ?>
        <li>Nenhuma manutenção registrada.</li>
      <?php endif; ?>
    </ul>
  </div>
</body>
</html>
