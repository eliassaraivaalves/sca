<?php
session_start();

// Lista de usuários e senhas
$usuarios = [
    'root'      => 'NTI#Admin10!',
    'james.jfss' => '@Hrvjnti01'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'];
    $senha   = $_POST['senha'];

    // Verifica se o usuário existe e se a senha está correta
    if (isset($usuarios[$usuario]) && $usuarios[$usuario] === $senha) {
        $_SESSION['logado']  = true;
        $_SESSION['usuario'] = $usuario; // guarda quem logou
        header('Location: index.php');
        exit;
    } else {
        $erro = "Usuário ou senha incorretos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        form {
            background: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            width: 320px;
        }
        h2 {
            margin-bottom: 25px;
            font-weight: 600;
            font-size: 1.8rem;
            color: #333;
            text-align: center;
        }
        input[type="text"],
        input[type="password"] {
            display: block;
            width: 100%;
            padding: 14px 15px;
            margin-bottom: 20px;
            border: 1.8px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #2563eb;
            outline: none;
            box-shadow: 0 0 8px rgba(37, 99, 235, 0.5);
        }
        button {
            width: 100%;
            padding: 14px 0;
            background-color: #2563eb;
            color: white;
            font-size: 1.1rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #1e4db8;
        }
        p.erro {
            color: #e74c3c;
            margin-bottom: 20px;
            font-weight: 600;
            text-align: center;
        }
    </style>
</head>
<body>
    <form method="post" autocomplete="off">
        <h2>Login</h2>
        <?php if (isset($erro)) echo "<p class='erro'>$erro</p>"; ?>
        <input type="text" name="usuario" placeholder="Usuário" required autofocus>
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>
