<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

$db = new PDO('sqlite:db_manutencao.sqlite');

// Lê opções dos arquivos TXT
$setores = file_exists('setores.txt') ? file('setores.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
$localizacoes = file_exists('localizacoes.txt') ? file('localizacoes.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];

// EXCLUSÃO
if (isset($_GET['delete'])) {
    $idDel = (int) $_GET['delete'];
    $db->prepare('DELETE FROM impressoras WHERE id = ?')->execute([$idDel]);
    header('Location: impressoras.php');
    exit;
}

// EDIÇÃO (carrega dados)
$editMode = false;
$editData = ['id'=>'','patrimonio'=>'','modelo'=>'','setor'=>'','localizacao'=>''];
if (isset($_GET['edit'])) {
    $idEdit = (int) $_GET['edit'];
    $stmt = $db->prepare('SELECT * FROM impressoras WHERE id = ?');
    $stmt->execute([$idEdit]);
    $editData = $stmt->fetch(PDO::FETCH_ASSOC) ?: $editData;
    $editMode = true;
}

// INSERIR ou ATUALIZAR
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patrimonio  = $_POST['patrimonio']  ?? '';
    $modelo      = $_POST['modelo']      ?? '';
    $setor       = $_POST['setor']       ?? '';
    $localizacao = $_POST['localizacao'] ?? '';
    $idEditForm  = $_POST['id_edit']     ?? '';

    if ($idEditForm) {
        $stmt = $db->prepare('UPDATE impressoras SET patrimonio = ?, modelo = ?, setor = ?, localizacao = ? WHERE id = ?');
        $stmt->execute([$patrimonio, $modelo, $setor, $localizacao, $idEditForm]);
    } else {
        $stmt = $db->prepare('INSERT INTO impressoras (patrimonio, modelo, setor, localizacao) VALUES (?, ?, ?, ?)');
        $stmt->execute([$patrimonio, $modelo, $setor, $localizacao]);
    }
    header('Location: impressoras.php');
    exit;
}

// Buscar impressoras
$impressoras = $db->query('SELECT * FROM impressoras ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Gestão de Impressoras</title>
  <style>
    body            { font-family: Arial, sans-serif; background: #f2f4f8; margin:0; }
    header          { background:#2563eb; padding:12px 25px; }
    header a        { color:#fff; text-decoration:none; font-weight:600; font-size:1.05rem; }
    .container      { background:#fff; max-width:960px; margin:40px auto; padding:35px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,.08); }
    h2              { text-align:center; margin-bottom:25px; }
    form            { display:grid; grid-template-columns:1fr 1fr; gap:20px 25px; }
    form label      { font-weight:600; grid-column: span 2; }
    input, select   { width:100%; padding:10px; border:1px solid #ccd2d8; border-radius:6px; margin-top:5px; }
    .full           { grid-column: span 2; }
    button          { background:#2563eb; color:#fff; border:none; padding:12px 25px; border-radius:6px; cursor:pointer; font-size:1rem; width:100%; }
    button:hover    { background:#1d4ed8; }
    table           { width:100%; border-collapse:collapse; margin-top:45px; }
    th,td           { border:1px solid #e0e0e0; padding:10px; text-align:left; }
    th              { background:#edf1f7; }
    .actions a      { margin-right:8px; text-decoration:none; font-weight:600; }
    .edit           { color:#2563eb; }
    .del            { color:#d90000; }
  </style>
</head>
<body>
  <header>
    <a href="index.php">← Voltar ao Início</a>
  </header>

  <div class="container">
    <h2><?= $editMode ? 'Editar Impressora' : 'Cadastro de Impressoras'; ?></h2>
    <form method="post">
      <label class="full">Patrimônio</label>
      <input type="text" name="patrimonio" value="<?= htmlspecialchars($editData['patrimonio']) ?>" required class="full">

      <label class="full">Modelo</label>
      <input type="text" name="modelo" value="<?= htmlspecialchars($editData['modelo']) ?>" required class="full">

      <label class="full">Setor</label>
      <select name="setor" class="full" required>
        <option value="">Selecione</option>
        <?php foreach ($setores as $s): ?>
          <option value="<?= htmlspecialchars($s) ?>" <?= $s === $editData['setor'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($s) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label class="full">Localização</label>
      <select name="localizacao" class="full" required>
        <option value="">Selecione</option>
        <?php foreach ($localizacoes as $l): ?>
          <option value="<?= htmlspecialchars($l) ?>" <?= $l === $editData['localizacao'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($l) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <input type="hidden" name="id_edit" value="<?= $editData['id'] ?>">
      <button type="submit" class="full"><?= $editMode ? 'Salvar Alterações' : 'Cadastrar Impressora'; ?></button>
    </form>

    <h3>Impressoras Cadastradas</h3>
    <table>
      <tr>
        <th>ID</th>
        <th>Patrimônio</th>
        <th>Modelo</th>
        <th>Setor</th>
        <th>Localização</th>
        <th>Ações</th>
      </tr>
      <?php foreach ($impressoras as $imp): ?>
        <tr>
          <td><?= $imp['id'] ?></td>
          <td><?= htmlspecialchars($imp['patrimonio']) ?></td>
          <td><?= htmlspecialchars($imp['modelo']) ?></td>
          <td><?= htmlspecialchars($imp['setor']) ?></td>
          <td><?= htmlspecialchars($imp['localizacao']) ?></td>
          <td class="actions">
            <a href="impressoras.php?edit=<?= $imp['id'] ?>" class="edit">Editar</a>
            <a href="impressoras.php?delete=<?= $imp['id'] ?>" class="del" onclick="return confirm('Confirma excluir esta impressora?');">Excluir</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</body>
</html>
