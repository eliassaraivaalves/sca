<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit;
}

$db = new PDO("sqlite:db_ramais.sqlite");

// Criação da tabela com campo 'tecnico' em vez de 'responsavel'
$db->exec("CREATE TABLE IF NOT EXISTS manutencao_telefone (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    setor TEXT,
    localizacao TEXT,
    tecnico TEXT,
    status TEXT,
    data TEXT,
    checklist TEXT,
    defeito_tipo TEXT,
    detalhamento TEXT
)");

$setores = [];
if (file_exists("setores.txt")) {
    $setores = file("setores.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
}

$localizacoes = [];
if (file_exists("localizacoes.txt")) {
    $localizacoes = file("localizacoes.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $setor = $_POST["setor"] ?? "";
    $localizacao = $_POST["localizacao"] ?? "";
    $tecnico = $_POST["tecnico"] ?? "";
    $status = $_POST["status"] ?? "";
    $data = $_POST["data"] ?? "";
    $detalhamento = $_POST["detalhamento"] ?? "";
    $defeito_tipo = $_POST["defeito_tipo"] ?? "";

    $checklist = isset($_POST["checklist"]) ? implode(", ", $_POST["checklist"]) : "";

    $stmt = $db->prepare("INSERT INTO manutencao_telefone (setor, localizacao, tecnico, status, data, checklist, defeito_tipo, detalhamento) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$setor, $localizacao, $tecnico, $status, $data, $checklist, $defeito_tipo, $detalhamento]);

    $mensagem = "Manutenção registrada com sucesso!";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Registrar Manutenção - Telefone</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f2f4f8; margin:0; padding:0; }
    header { background:#2563eb; padding:15px 25px; }
    header a { color:#fff; text-decoration:none; font-weight:bold; font-size:1.05rem; }
    .container { max-width:900px; margin:40px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
    h2 { text-align:center; margin-bottom:30px; }
    form { display:flex; flex-direction:column; gap:15px; }
    label { font-weight:bold; }
    select, input[type="text"], input[type="date"], textarea {
      width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; box-sizing:border-box;
    }
    .checkboxes { display:grid; grid-template-columns:repeat(auto-fill, minmax(260px,1fr)); gap:10px; }
    .checkboxes label { font-weight:normal; }
    button {
      background:#2563eb; color:#fff; padding:12px; border:none; border-radius:5px;
      cursor:pointer; font-size:16px; margin-top:20px;
    }
    button:hover { background:#1d4ed8; }
    .mensagem {
      background-color: #d1e7dd;
      color: #0f5132;
      border: 1px solid #badbcc;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 20px;
      text-align: center;
    }
  </style>
</head>
<body>
<header><a href="index.php">← Voltar ao Início</a></header>
<div class="container">
  <h2>Registrar Manutenção - Telefone</h2>

  <?php if ($mensagem): ?>
    <div class="mensagem"><?= htmlspecialchars($mensagem) ?></div>
  <?php endif; ?>

  <form method="POST">
    <label for="setor">Setor:</label>
    <select name="setor" id="setor" required>
      <option value="">Selecione um setor</option>
      <?php foreach ($setores as $setorOp): ?>
        <option value="<?= htmlspecialchars($setorOp) ?>"><?= htmlspecialchars($setorOp) ?></option>
      <?php endforeach; ?>
    </select>

    <label for="localizacao">Localização:</label>
    <select name="localizacao" id="localizacao" required>
      <option value="">Selecione uma localização</option>
      <?php foreach ($localizacoes as $localOp): ?>
        <option value="<?= htmlspecialchars($localOp) ?>"><?= htmlspecialchars($localOp) ?></option>
      <?php endforeach; ?>
    </select>

    <label for="tecnico">Técnico:</label>
    <input type="text" name="tecnico" id="tecnico" required>

    <label for="status">Status:</label>
    <select name="status" id="status" required>
      <option value="">Selecione o status</option>
      <option value="em análise">Em Análise</option>
      <option value="concluído">Concluído</option>
    </select>

    <label for="data">Data da Manutenção:</label>
    <input type="date" name="data" id="data" required>

    <label>Checklist:</label>
    <div class="checkboxes">
      <label><input type="checkbox" name="checklist[]" value="resetando"> Resetando</label>
      <label><input type="checkbox" name="checklist[]" value="nao liga"> Não liga</label>
      <label><input type="checkbox" name="checklist[]" value="perdendo programação"> Perdendo programação</label>
      <label><input type="checkbox" name="checklist[]" value="desarma fonte"> Desarma fonte</label>
      <label><input type="checkbox" name="checklist[]" value="sem tensão de saida"> Sem tensão de saída</label>
      <label><input type="checkbox" name="checklist[]" value="nao configura"> Não configura</label>
      <label><input type="checkbox" name="checklist[]" value="nao inicializa"> Não inicializa</label>
      <label><input type="checkbox" name="checklist[]" value="carbonizada"> Carbonizada</label>
      <label><input type="checkbox" name="checklist[]" value="nao reconhece mmc"> Não reconhece MMC</label>
      <label><input type="checkbox" name="checklist[]" value="componentes quebrados"> Componentes quebrados</label>
      <label><input type="checkbox" name="checklist[]" value="travando"> Travando</label>
    </div>

    <label>Tipo de Defeito:</label>
    <label><input type="radio" name="defeito_tipo" value="intermitente" required> Intermitente</label>
    <label><input type="radio" name="defeito_tipo" value="permanente" required> Permanente</label>

    <label for="detalhamento">Detalhamento do Defeito:</label>
    <textarea name="detalhamento" id="detalhamento" rows="4" required></textarea>

    <button type="submit">Salvar</button>
  </form>
</div>
</body>
</html>
