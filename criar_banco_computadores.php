<?php
$db = new PDO('sqlite:db_computadores.sqlite');

$db->exec("CREATE TABLE IF NOT EXISTS computadores (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    setor TEXT NOT NULL,
    mac TEXT NOT NULL,
    patrimonio TEXT NOT NULL,
    dispositivo TEXT NOT NULL
)");

echo "Banco de dados e tabela criados com sucesso!";
?>
