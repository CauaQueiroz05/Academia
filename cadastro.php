<?php
require_once("auth.php");
protegerPagina();
include("conexao.php");
require_once("csrf.php");
require_once("Aluno.php");

$mensagem = "";
$alunoModel = new Aluno($pdo);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!validarTokenCsrf($_POST['csrf_token'] ?? '')) {
        $mensagem = "<div class='mensagem'><h3>Erro</h3><p>Token CSRF invalido.</p></div>";
    } else {
        $nome = trim($_POST['nome'] ?? '');
        $idade = (int)($_POST['idade'] ?? 0);
        $objetivo = trim($_POST['objetivo'] ?? '');

        if ($nome === '' || $idade <= 0 || $objetivo === '') {
            $mensagem = "<div class='mensagem'><h3>Erro</h3><p>Preencha todos os campos corretamente.</p></div>";
        } else {
            $alunoModel->cadastrar($nome, $idade, $objetivo);
            $mensagem = "<div class='mensagem sucesso'><h3>Aluno cadastrado!</h3><p>Os dados foram salvos com sucesso.</p></div>";
        }
    }
}
$token = gerarTokenCsrf();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro de Alunos - Power Gym</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="logo">POWER <span>GYM</span></div>
    <nav class="menu">
        <a href="home.php" class="botao-menu">Home</a>
        <a href="lista_alunos.php" class="botao-menu">Lista de Alunos</a>
        <a href="treinos.php" class="botao-menu">Treinos</a>
        <a href="logout.php" class="botao-menu sair">Sair</a>
    </nav>
</header>

<div class="container">
    <div class="box">
        <h2>Novo Aluno</h2>
        <?= $mensagem ?>
        <form action="cadastro.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">
            <label>Nome do Aluno</label>
            <input type="text" name="nome" placeholder="Ex: Joao Silva" required>
            <label>Idade</label>
            <input type="number" name="idade" placeholder="Ex: 25" required min="1">
            <label>Objetivo</label>
            <select name="objetivo" required>
                <option value="">Selecione um objetivo...</option>
                <option value="Hipertrofia">Hipertrofia</option>
                <option value="Emagrecimento">Emagrecimento</option>
                <option value="Condicionamento Fisico">Condicionamento Fisico</option>
                <option value="Saude e Qualidade de Vida">Saude e Qualidade de Vida</option>
            </select>
            <button type="submit">Salvar Cadastro</button>
        </form>
        <a href="home.php" class="voltar">Voltar para Home</a>
    </div>
</div>
</body>
</html>
