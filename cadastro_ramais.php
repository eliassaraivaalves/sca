<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

$db = new PDO('sqlite:db_ramais.sqlite');

// Criação da tabela com o campo "ramal"
$db->exec("CREATE TABLE IF NOT EXISTS ramais (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    setor TEXT NOT NULL,
    localizacao TEXT NOT NULL,
    ramal TEXT NOT NULL,
    ip TEXT NOT NULL,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP
)");

function lerArquivoTxt($caminho) {
    if (!file_exists($caminho)) return [];
    $linhas = file($caminho, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    return array_map('trim', $linhas);
}

$setores = lerArquivoTxt('setores.txt');
$localizacoes = lerArquivoTxt('localizacoes.txt');

$mensagem = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $setor = $_POST['setor'] ?? '';
    $localizacao = $_POST['localizacao'] ?? '';
    $ramal = $_POST['ramal'] ?? '';
    $ip = $_POST['ip'] ?? '';

    if ($setor && $localizacao && $ramal && $ip) {
        $stmt = $db->prepare("INSERT INTO ramais (setor, localizacao, ramal, ip) VALUES (?, ?, ?, ?)");
        $stmt->execute([$setor, $localizacao, $ramal, $ip]);
        $mensagem = "Cadastro realizado com sucesso!";
    } else {
        $mensagem = "Preencha todos os campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Cadastro de Ramais</title>
  <style>
    body { font-family: Arial,sans-serif; background:#f2f4f8; margin:0; padding:0; }
    header { background:#2563eb; padding:15px 25px; }
    header a { color:#fff; text-decoration:none; font-weight:bold; font-size:1.05rem; }
    .container { max-width:900px; margin:40px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
    h2 { text-align:center; margin-bottom:30px; }
    form { display:flex; flex-direction:column; gap:15px; }
    label { font-weight:bold; }
    select, input[type="text"] {
      width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; box-sizing:border-box;
    }
    button {
      background:#2563eb; color:#fff; padding:12px; border:none; border-radius:5px;
      cursor:pointer; font-size:16px; margin-top:20px;
    }
    button:hover { background:#1d4ed8; }
    .mensagem {
      text-align: center;
      margin-top: 15px;
      font-weight: bold;
      color: green;
    }
  </style>
</head>
<body>
<header><a href="index.php">← Voltar ao Início</a></header>
<div class="container">
  <h2>Cadastro de Ramais</h2>

  <?php if ($mensagem): ?>
    <p class="mensagem"><?= htmlspecialchars($mensagem) ?></p>
  <?php endif; ?>

  <form method="post" action="">
    <label for="setor">Setor:</label>
    <select id="setor" name="setor" required>
      <option value="">Selecione</option>
      <?php foreach ($setores as $s): ?>
        <option value="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></option>
      <?php endforeach; ?>
    </select>

    <label for="localizacao">Localização:</label>
    <select id="localizacao" name="localizacao" required>
      <option value="">Selecione</option>
      <?php foreach ($localizacoes as $l): ?>
        <option value="<?= htmlspecialchars($l) ?>"><?= htmlspecialchars($l) ?></option>
      <?php endforeach; ?>
    </select>

    <label for="ramal">Ramal:</label>
    <select id="ramal" name="ramal" required>
      <option value="">Selecione</option>
      <?php for ($i = 1001; $i <= 1130; $i++): ?>
        <option value="<?= $i ?>"><?= $i ?></option>
      <?php endfor; ?>
    </select>

    <label for="ip">IP:</label>
    <select id="ip" name="ip" required>
      <option value="">Selecione</option>
      <?php for ($i = 1; $i <= 130; $i++): 
        $ip = "10.5.1.$i"; ?>
        <option value="<?= $ip ?>"><?= $ip ?></option>
      <?php endfor; ?>
    </select>

    <button type="submit">Cadastrar</button>
  </form>
</div>
</body>
</html>
