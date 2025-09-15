<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: checklist_computador.php');
    exit;
}

try {
    $db = new PDO('sqlite:db_computadores.sqlite');

    // Recebe dados do formulário
    $computador_id = $_POST['computador_id'] ?? null;
    $chamado_glpi = trim($_POST['chamado_glpi'] ?? '');
    $dispositivo = trim($_POST['dispositivo'] ?? '');
    $tecnico = trim($_POST['tecnico'] ?? '');
    $competencia = $_POST['competencia'] ?? '';
    $data = $_POST['data'] ?? '';
    $status = $_POST['status'] ?? '';
    $itens = $_POST['itens'] ?? [];
    $pendencias = trim($_POST['pendencias'] ?? '');

    if (!$computador_id || !$chamado_glpi || !$dispositivo || !$tecnico || !$competencia || !$data || !$status) {
        throw new Exception("Preencha todos os campos obrigatórios.");
    }

    // Itens é array, salva como string separada por vírgula
    $itens_str = implode(', ', $itens);

    // Criar tabela se não existir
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

    // Inserir no banco
    $stmt = $db->prepare("INSERT INTO manutencoes_computador 
        (computador_id, chamado_glpi, dispositivo, tecnico, data, status, pendencias, itens, competencia)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $computador_id,
        $chamado_glpi,
        $dispositivo,
        $tecnico,
        $data,
        $status,
        $pendencias,
        $itens_str,
        $competencia
    ]);

    // Redirecionar para a lista de manutenções da competência
    header("Location: manutencoes_computador.php?competencia=" . urlencode($competencia));
    exit;

} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}
