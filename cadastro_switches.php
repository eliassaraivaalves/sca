<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

$db = new PDO('sqlite:db_switches.sqlite');

// Criar tabela switches se não existir
$db->exec("CREATE TABLE IF NOT EXISTS switches (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    pavimento TEXT NOT NULL,
    rack TEXT NOT NULL,
    ip TEXT NOT NULL,
    mac TEXT NOT NULL,
    referencia TEXT NOT NULL,
    marca TEXT NOT NULL,
    modelo TEXT NOT NULL,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP
)");

$mensagem = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pavimento = $_POST['pavimento'] ?? '';
    $rack = $_POST['rack'] ?? '';
    $ip = $_POST['ip'] ?? '';
    $mac = $_POST['mac'] ?? '';
    $referencia = $_POST['referencia'] ?? '';
    $marca = $_POST['marca'] ?? '';
    $modelo = $_POST['modelo'] ?? '';

    if ($pavimento && $rack && $ip && $mac && $referencia && $marca && $modelo) {
        $stmt = $db->prepare("INSERT INTO switches (pavimento, rack, ip, mac, referencia, marca, modelo) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$pavimento, $rack, $ip, $mac, $referencia, $marca, $modelo]);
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
  <title>Cadastro de Switches</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f2f4f8; margin:0; padding:0; }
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
  <h2>Cadastro de Switches</h2>

  <?php if ($mensagem): ?>
    <p class="mensagem"><?= htmlspecialchars($mensagem) ?></p>
  <?php endif; ?>

  <form method="post" action="">
    <label for="pavimento">Pavimento:</label>
    <select id="pavimento" name="pavimento" required>
      <option value="">Selecione</option>
      <option value="terreo">Térreo</option>
      <option value="1 andar">1º Andar</option>
      <option value="2 andar">2º Andar</option>
      <option value="3 andar">3º Andar</option>
      <option value="4 andar">4º Andar</option>
      <option value="5 andar">5º Andar</option>
    </select>

    <label for="rack">Rack:</label>
    <select id="rack" name="rack" required>
      <option value="">Selecione</option>
      <?php for ($i = 1; $i <= 8; $i++): ?>
        <option value="rack <?= $i ?>">Rack <?= $i ?></option>
      <?php endfor; ?>
    </select>

    <label for="ip">IP:</label>
    <select id="ip" name="ip" required>
      <option value="">Selecione um IP</option>
      <?php
        for ($i = 0; $i <= 255; $i++) {
            $ip = "192.168.2." . $i;
            echo "<option value='$ip'>$ip</option>";
        }
      ?>
    </select>

    <label for="mac">MAC:</label>
    <input type="text" id="mac" name="mac" required placeholder="Ex: 00:1A:2B:3C:4D:5E">

    <label for="referencia">Referência:</label>
    <select id="referencia" name="referencia" required>
      <option value="">Selecione a referência</option>
      <option value="rack cpd">Rack CPD</option>
      <option value="rack sesmt">Rack SESMT</option>
      <option value="rack catracas">Rack Catracas</option>
      <option value="rack manutenção">Rack Manutenção</option>
      <option value="rack guarita 1">Rack Guarita 1</option>
      <option value="rack imagem">Rack Imagem</option>
      <option value="rack ambulatorio">Rack Ambulatório</option>
      <option value="rack centro cirurgico">Rack Centro Cirúrgico</option>
      <option value="rack laboratorio">Rack Laboratório</option>
      <option value="rack casa de maquinas">Rack Casa de Máquinas</option>
      <option value="rack 3 clinica medica">Rack 3 Clínica Médica</option>
      <option value="rack clinica cirurgica">Rack Clínica Cirúrgica</option>
      <option value="rack avc">Rack AVC</option>
    </select>

    <label for="marca">Marca do Switch:</label>
    <select id="marca" name="marca" required>
      <option value="">Selecione a marca</option>
      <option value="Intelbras">Intelbras</option>
      <option value="Edgecore">Edgecore</option>
      <option value="TP-Link">TP-Link</option>
      <option value="Ubiquiti">Ubiquiti</option>
    </select>

    <label for="modelo">Modelo do Switch:</label>
    <input type="text" id="modelo" name="modelo" required placeholder="Ex: SG350-28">

    <button type="submit">Cadastrar</button>
  </form>
</div>
</body>
</html>
