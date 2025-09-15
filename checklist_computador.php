<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

$db = new PDO('sqlite:db_computadores.sqlite');

// Criar tabela de manutenções para computadores se não existir
$db->exec("CREATE TABLE IF NOT EXISTS manutencoes_computador (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    computador_id INTEGER,
    chamado_glpi TEXT,
    dispositivo TEXT,
    tecnico TEXT,
    data TEXT,
    status TEXT,
    pendencias TEXT,
    itens TEXT,
    competencia TEXT
)");

$computadores = $db->query("SELECT * FROM computadores")->fetchAll(PDO::FETCH_ASSOC);

$mensagem = "";

// Processar envio do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $computador_id = $_POST['computador_id'];
    $chamado_glpi = $_POST['chamado_glpi'];
    $dispositivo = $_POST['dispositivo'];
    $tecnico = $_POST['tecnico'];
    $competencia = $_POST['competencia'];
    $data = $_POST['data'];
    $status = $_POST['status'];
    $pendencias = $_POST['pendencias'];
    $itens = isset($_POST['itens']) ? implode(', ', $_POST['itens']) : '';

    $stmt = $db->prepare("INSERT INTO manutencoes_computador (computador_id, chamado_glpi, dispositivo, tecnico, data, status, pendencias, itens, competencia) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $computador_id,
        $chamado_glpi,
        $dispositivo,
        $tecnico,
        $data,
        $status,
        $pendencias,
        $itens,
        $competencia
    ]);

    $mensagem = "Registrado com sucesso!";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Registrar Manutenção - Computador</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f2f4f8; margin:0; padding:0; }
    header { background:#2563eb; padding:15px 25px; }
    header a { color:#fff; text-decoration:none; font-weight:bold; font-size:1.05rem; }
    .container { max-width:900px; margin:40px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
    h2 { text-align:center; margin-bottom:30px; }
    form { display:flex; flex-direction:column; gap:15px; }
    label { font-weight:bold; }
    select, input[type="text"], input[type="date"], input[type="month"], textarea {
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
    }
  </style>
</head>
<body>
<header><a href="index.php">← Voltar ao Início</a></header>
<div class="container">
  <h2>Registrar Manutenção - Computador</h2>

  <?php if ($mensagem): ?>
    <div class="mensagem"><?= htmlspecialchars($mensagem) ?></div>
  <?php endif; ?>

  <form method="post">
    <label for="computador_id">Item:</label>
    <select name="computador_id" required>
      <option value="">Selecione um item</option>
      <?php foreach ($computadores as $comp): ?>
        <option value="<?= $comp['id'] ?>">
          <?= htmlspecialchars($comp['patrimonio']) ?> - <?= htmlspecialchars($comp['dispositivo']) ?> - <?= htmlspecialchars($comp['localizacao']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label for="chamado_glpi">Nº do Chamado GLPI:</label>
    <input type="text" name="chamado_glpi" required>

    <label for="dispositivo">Dispositivo:</label>
    <select name="dispositivo" required>
      <option value="">Selecione o dispositivo</option>
      <option value="Computador">Computador</option>
      <option value="Monitor">Monitor</option>
      <option value="Teclado">Teclado</option>
      <option value="Nobreak">Nobreak</option>
      <option value="Estabilizador">Estabilizador</option>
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
      <option value="Defeito">Defeito</option>
    </select>

    <label>Checklist:</label>
    <div class="checkboxes">
      <?php
      $itens = [
        'Limpeza interna do equipamento',
        'Verificação de cabos e conexões',
        'Teste de memória RAM',
        'Análise do HD/SSD',
        'Verificação do sistema operacional',
        'Atualização de drivers',
        'Verificação do antivírus',
        'Teste de rede (Wi-Fi / cabo)',
        'Verificação de imagem do monitor',
        'Teclas com defeito (teclado)',
        'Conectividade com periféricos',
        'Verificação de travamentos ou lentidão',
        'Verificação de barulhos incomuns',
        'Checagem de energia e fonte',
        'Teste geral de funcionamento'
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
