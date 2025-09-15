<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

$db = new PDO('sqlite:db_switches.sqlite');

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: listar_switches.php');
    exit;
}

$mensagem = '';

// Buscar switch existente
$stmt = $db->prepare("SELECT * FROM switches WHERE id = ?");
$stmt->execute([$id]);
$switch = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$switch) {
    header('Location: listar_switches.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pavimento = $_POST['pavimento'] ?? '';
    $rack = $_POST['rack'] ?? '';
    $ip = $_POST['ip'] ?? '';
    $mac = $_POST['mac'] ?? '';
    $referencia = $_POST['referencia'] ?? '';
    $marca = $_POST['marca'] ?? '';
    $modelo = $_POST['modelo'] ?? '';

    if ($pavimento && $rack && $ip && $mac && $referencia && $marca && $modelo) {
        $stmt = $db->prepare("UPDATE switches SET pavimento = ?, rack = ?, ip = ?, mac = ?, referencia = ?, marca = ?, modelo = ? WHERE id = ?");
        $stmt->execute([$pavimento, $rack, $ip, $mac, $referencia, $marca, $modelo, $id]);
        $mensagem = "Switch atualizado com sucesso!";
        // Atualizar os dados para exibir no formulário
        $switch['pavimento'] = $pavimento;
        $switch['rack'] = $rack;
        $switch['ip'] = $ip;
        $switch['mac'] = $mac;
        $switch['referencia'] = $referencia;
        $switch['marca'] = $marca;
        $switch['modelo'] = $modelo;
    } else {
        $mensagem = "Preencha todos os campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Editar Switch</title>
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
<header><a href="listar_switches.php">← Voltar à lista de Switches</a></header>
<div class="container">
  <h2>Editar Switch</h2>

  <?php if ($mensagem): ?>
    <p class="mensagem"><?= htmlspecialchars($mensagem) ?></p>
  <?php endif; ?>

  <form method="post" action="">
    <label for="pavimento">Pavimento:</label>
    <select id="pavimento" name="pavimento" required>
      <option value="">Selecione o pavimento</option>
      <?php
      $opcoes_pavimento = ['terreo'=>'Térreo', '1 andar'=>'1º Andar', '2 andar'=>'2º Andar', '3 andar'=>'3º Andar', '4 andar'=>'4º Andar', '5 andar'=>'5º Andar'];
      foreach ($opcoes_pavimento as $valor => $texto) {
          $selected = ($switch['pavimento'] === $valor) ? 'selected' : '';
          echo "<option value=\"$valor\" $selected>$texto</option>";
      }
      ?>
    </select>

    <label for="rack">Rack:</label>
    <select id="rack" name="rack" required>
      <option value="">Selecione o rack</option>
      <?php
        for ($i = 1; $i <= 8; $i++) {
          $val = "rack $i";
          $selected = ($switch['rack'] === $val) ? 'selected' : '';
          echo "<option value=\"$val\" $selected>$val</option>";
        }
      ?>
    </select>

    <label for="ip">IP:</label>
    <input type="text" id="ip" name="ip" required placeholder="Ex: 192.168.0.10" value="<?= htmlspecialchars($switch['ip']) ?>">

    <label for="mac">MAC:</label>
    <input type="text" id="mac" name="mac" required placeholder="Ex: 00:1A:2B:3C:4D:5E" value="<?= htmlspecialchars($switch['mac']) ?>">

    <label for="referencia">Referência:</label>
    <select id="referencia" name="referencia" required>
      <option value="">Selecione a referência</option>
      <?php
      $opcoes_referencia = [
        'rack cpd' => 'Rack CPD',
        'rack sesmt' => 'Rack SESMT',
        'rack catracas' => 'Rack Catracas',
        'rack manutenção' => 'Rack Manutenção',
        'rack guarita 1' => 'Rack Guarita 1',
        'rack imagem' => 'Rack Imagem',
        'rack ambulatorio' => 'Rack Ambulatório',
        'rack centro cirurgico' => 'Rack Centro Cirúrgico',
        'rack laboratorio' => 'Rack Laboratório',
        'rack casa de maquinas' => 'Rack Casa de Máquinas',
        'rack 3 clinica medica' => 'Rack 3 Clínica Médica',
        'rack clinica cirurgica' => 'Rack Clínica Cirúrgica',
        'rack avc' => 'Rack AVC',
      ];
      foreach ($opcoes_referencia as $valor => $texto) {
          $selected = ($switch['referencia'] === $valor) ? 'selected' : '';
          echo "<option value=\"$valor\" $selected>$texto</option>";
      }
      ?>
    </select>

    <label for="marca">Marca do Switch:</label>
    <select id="marca" name="marca" required>
      <option value="">Selecione a marca</option>
      <?php
      $opcoes_marca = ['Intelbras', 'Edgecore', 'TP-Link', 'Ubiquiti'];
      foreach ($opcoes_marca as $marca) {
          $selected = ($switch['marca'] === $marca) ? 'selected' : '';
          echo "<option value=\"$marca\" $selected>$marca</option>";
      }
      ?>
    </select>

    <label for="modelo">Modelo do Switch:</label>
    <input type="text" id="modelo" name="modelo" required placeholder="Ex: SG350-28" value="<?= htmlspecialchars($switch['modelo']) ?>">

    <button type="submit">Atualizar</button>
  </form>
</div>
</body>
</html>
