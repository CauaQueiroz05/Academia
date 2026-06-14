<?php

session_start();

include("conexao.php");

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios 
        WHERE usuario = :usuario 
        LIMIT 1";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':usuario' => $usuario
]);

$usuarioBanco = $stmt->fetch();

if ($usuarioBanco && password_verify($senha, $usuarioBanco['senha'])) {

    $_SESSION['usuario_logado'] = $usuarioBanco['usuario'];

    header("Location: home.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Erro de Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="bg-login">

<div class="box">
    <h2>ACESSO NEGADO</h2>
    <p>Usuário ou senha incorretos.</p>

    <a href="index.php" class="botao">
        Voltar ao Login
    </a>
</div>

</body>
</html>