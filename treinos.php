<?php
require_once("auth.php");
protegerPagina();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Treinos - Power Gym</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="logo">POWER <span>GYM</span></div>
    <nav class="menu">
        <a href="home.php" class="botao-menu">Home</a>
        <a href="cadastro.php" class="botao-menu">Cadastrar Aluno</a>
        <a href="lista_alunos.php" class="botao-menu">Lista de Alunos</a>
        <a href="logout.php" class="botao-menu sair">Sair</a>
    </nav>
</header>

<div class="container tabela-container">
    <div class="box box-lista">
        <h2>Pagina de Treinos</h2>
        <p>Exemplo de organizacao de treinos para os alunos da academia.</p>
        <div class="cards-treino">
            <div class="treino-card">
                <h3>Treino A - Peito e Triceps</h3>
                <ul>
                    <li>Supino reto - 4 series de 10 repeticoes</li>
                    <li>Supino inclinado - 3 series de 12 repeticoes</li>
                    <li>Crucifixo - 3 series de 12 repeticoes</li>
                    <li>Triceps corda - 4 series de 10 repeticoes</li>
                </ul>
            </div>
            <div class="treino-card">
                <h3>Treino B - Costas e Biceps</h3>
                <ul>
                    <li>Puxada frente - 4 series de 10 repeticoes</li>
                    <li>Remada baixa - 3 series de 12 repeticoes</li>
                    <li>Remada unilateral - 3 series de 12 repeticoes</li>
                    <li>Rosca direta - 4 series de 10 repeticoes</li>
                </ul>
            </div>
            <div class="treino-card">
                <h3>Treino C - Pernas e Ombros</h3>
                <ul>
                    <li>Agachamento - 4 series de 10 repeticoes</li>
                    <li>Leg press - 4 series de 12 repeticoes</li>
                    <li>Cadeira extensora - 3 series de 12 repeticoes</li>
                    <li>Desenvolvimento - 3 series de 10 repeticoes</li>
                </ul>
            </div>
        </div>
        <a href="home.php" class="botao">Voltar</a>
    </div>
</div>
</body>
</html>
