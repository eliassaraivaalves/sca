<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}
// checklist.php
$db = new PDO('sqlite:db_manutencao.sqlite');

// Criar tabela impressoras
$db->exec("CREATE TABLE IF NOT EXISTS impressoras (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    patrimonio TEXT,
    modelo TEXT,
    localizacao TEXT
)");

// Criar tabela manutencoes com coluna competencia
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

// Buscar impressoras
$impressoras = $db->query("SELECT * FROM impressoras")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Registrar Manutenção</title>
  <style>
    /* seu CSS aqui, exatamente igual ao que você já tem */
    body { font-family: Arial,sans-serif; background:#f2f4f8; margin:0; padding:0; }
    header { background:#2563eb; padding:15px 25px; }
    header a { color:#fff; text-decoration:none; font-weight:bold; font-size:1.05rem; }
    .container { max-width:900px; margin:40px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
    h2 { text-align:center; margin-bottom:30px; }
    form { display:flex; flex-direction:column; gap:15px; }
    label { font-weight:bold; }
    select,input[type="text"],input[type="date"],input[type="month"],textarea {
      width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; box-sizing:border-box;
    }
    .checkboxes { display:grid; grid-template-columns:repeat(auto-fill, minmax(260px,1fr)); gap:10px; }
    .checkboxes label { font-weight:normal; }
    button {
      background:#2563eb; color:#fff; padding:12px; border:none; border-radius:5px;
      cursor:pointer; font-size:16px; margin-top:20px;
    }
    button:hover { background:#1d4ed8; }
  </style>
</head>
<body>
<header><a href="index.php">← Voltar ao Início</a></header>
<div class="container">
  <h2>Registrar Manutenção</h2>
  <form action="salvar.php" method="post">
    <label for="impressora_id">Impressora:</label>
    <select name="impressora_id" required>
      <option value="">Selecione uma impressora</option>
      <?php foreach ($impressoras as $imp): ?>
        <option value="<?= $imp['id'] ?>">
          <?= htmlspecialchars($imp['patrimonio']) ?> - <?= htmlspecialchars($imp['modelo']) ?> (<?= htmlspecialchars($imp['localizacao']) ?>)
        </option>
      <?php endforeach; ?>
    </select>

    <label for="tecnico">Técnico Responsável:</label>
    <input type="text" name="tecnico" required>

    <label for="competencia">Competência (Mês/Ano):</label>
    <input type="month" name="competencia" required>

    <label for="data">Data da Manutenção:</label>
    <input type="date" name="data" required>

    <label for="status">Status:</label>
    <select name="status" required>
      <option value="">Selecione o status</option>
      <option value="Concluída">Concluída</option>
      <option value="Parcial">Parcial</option>
      <option value="Pendente">Pendente</option>
      <option value="Cancelada">Cancelada</option>
    </select>

    <label>Checklist:</label>
    <div class="checkboxes">
      <?php
      $itens = [
        'Verificação unidade de imagem', 'Verificação da unidade de fusão', 'Retirada da lixeira',
        'Verificação de película teflon', 'Lubrificação', 'Verificar roldanas',
        'Verificação nível do tonner', 'Verificação de componentes e peças', 'Limpeza',
        'Verificação unidade do laser', 'Unidade óptica', 'Verificação do ADF'
      ];
      foreach ($itens as $item): ?>
        <label><input type="checkbox" name="itens[]" value="<?= htmlspecialchars($item) ?>"> <?= $item ?></label>
      <?php endforeach; ?>
    </div>

    <label for="pendencias">Pendências:</label>
    <textarea name="pendencias" rows="4"></textarea>

    <button type="submit">Salvar</button>
  </form>
</div>
</body>
</html>
