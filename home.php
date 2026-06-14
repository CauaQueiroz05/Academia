<?php
require_once("auth.php");
protegerPagina();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Power Gym</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="logo">POWER <span>GYM</span></div>
    <nav class="menu">
        <a href="home.php" class="botao-menu">Home</a>
        <a href="cadastro.php" class="botao-menu">Cadastrar Aluno</a>
        <a href="lista_alunos.php" class="botao-menu">Lista de Alunos</a>
        <a href="treinos.php" class="botao-menu">Treinos A, B e C</a>
        <a href="logout.php" class="botao-menu sair">Sair</a>
    </nav>
</header>

<div class="container">
    <div class="box box-home">
        <h1>Bem-vindo a Power Gym!</h1>
        <p>Login realizado com sucesso. Usuario: <strong><?= htmlspecialchars($_SESSION['usuario_logado']) ?></strong></p>
        <div class="botoes-home">
            <a href="cadastro.php" class="botao">Cadastrar Aluno</a>
            <a href="lista_alunos.php" class="botao botao-secundario">Lista de Alunos</a>
            <a href="treinos.php" class="botao">Treinos</a>
        </div>
    </div>
</div>
</body>
</html>
