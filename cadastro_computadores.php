<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

$db = new PDO('sqlite:db_computadores.sqlite');

$db->exec("CREATE TABLE IF NOT EXISTS computadores (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    setor TEXT NOT NULL,
    localizacao TEXT NOT NULL,
    mac TEXT,
    patrimonio TEXT NOT NULL,
    dispositivo TEXT NOT NULL,
    status TEXT NOT NULL,
    hostname TEXT,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP
)");

$mensagem = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $setor = trim($_POST['setor'] ?? '');
    $localizacao = trim($_POST['localizacao'] ?? '');
    $mac = trim($_POST['mac'] ?? '');
    $patrimonio = trim($_POST['patrimonio'] ?? '');
    $dispositivo = trim($_POST['dispositivo'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $hostname = trim($_POST['hostname'] ?? '');

    $erros = [];

    if (!$setor || !$localizacao || !$patrimonio || !$dispositivo || !$status) {
        $erros[] = "Preencha todos os campos obrigatórios.";
    }

    if ($dispositivo === 'Computador') {
        if (empty($mac)) {
            $erros[] = "O campo MAC é obrigatório para dispositivos do tipo 'Computador'.";
        }
        if (empty($hostname)) {
            $erros[] = "O campo Hostname é obrigatório para dispositivos do tipo 'Computador'.";
        }
    }

    if (empty($erros)) {
        $stmt = $db->prepare("INSERT INTO computadores (setor, localizacao, mac, patrimonio, dispositivo, status, hostname) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$setor, $localizacao, $mac, $patrimonio, $dispositivo, $status, $hostname]);
        $mensagem = "Cadastro realizado com sucesso!";
    } else {
        $mensagem = implode("<br>", $erros);
    }
}

$setores = explode("\n", trim(file_get_contents('setores.txt')));
$localizacoes = explode("\n", trim(file_get_contents('localizacoes.txt')));
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Cadastro de Computadores</title>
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
    .mensagem.error { color: red; }
  </style>
  <script>
    function validarFormulario() {
      const dispositivo = document.getElementById('dispositivo').value;
      const mac = document.getElementById('mac').value.trim();
      const hostname = document.getElementById('hostname').value.trim();

      if (dispositivo === 'Computador') {
        if (!mac || !hostname) {
          alert("MAC e Hostname são obrigatórios para dispositivos do tipo 'Computador'.");
          return false;
        }
      }
      return true;
    }
  </script>
</head>
<body>
<header><a href="index.php">← Voltar ao Início</a></header>
<div class="container">
  <h2>Cadastro de Computadores e Periféricos</h2>

  <?php if ($mensagem): ?>
    <p class="mensagem <?= strpos($mensagem, 'sucesso') === false ? 'error' : '' ?>">
      <?= $mensagem ?>
    </p>
  <?php endif; ?>

  <form method="post" action="" onsubmit="return validarFormulario()">
    <label for="setor">Setor:</label>
    <select id="setor" name="setor" required>
      <option value="">Selecione</option>
      <?php foreach ($setores as $s): ?>
        <option value="<?= htmlspecialchars(trim($s)) ?>"><?= htmlspecialchars(trim($s)) ?></option>
      <?php endforeach; ?>
    </select>

    <label for="localizacao">Localização:</label>
    <select id="localizacao" name="localizacao" required>
      <option value="">Selecione</option>
      <?php foreach ($localizacoes as $l): ?>
        <option value="<?= htmlspecialchars(trim($l)) ?>"><?= htmlspecialchars(trim($l)) ?></option>
      <?php endforeach; ?>
    </select>

    <label for="hostname">Hostname:</label>
    <input type="text" id="hostname" name="hostname">

    <label for="mac">MAC:</label>
    <input type="text" id="mac" name="mac">

    <label for="patrimonio">Patrimônio:</label>
    <input type="text" id="patrimonio" name="patrimonio" required>

    <label for="dispositivo">Dispositivo:</label>
    <select id="dispositivo" name="dispositivo" required>
      <option value="">Selecione</option>
      <option value="Computador">Computador</option>
      <option value="Monitor">Monitor</option>
      <option value="Teclado">Teclado</option>
      <option value="Nobreak">Nobreak</option>
      <option value="Estabilizador">Estabilizador</option>
    </select>

    <label for="status">Status:</label>
    <select id="status" name="status" required>
      <option value="">Selecione</option>
      <option value="Em Funcionamento">Em Funcionamento</option>
      <option value="Defeito">Defeito</option>
    </select>

    <button type="submit">Cadastrar</button>
  </form>
</div>
</body>
</html>
