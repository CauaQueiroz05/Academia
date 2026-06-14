<?php
require_once("auth.php");
protegerPagina();
include("conexao.php");
require_once("csrf.php");
require_once("Aluno.php");

$alunoModel = new Aluno($pdo);
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['excluir'])) {
    if (validarTokenCsrf($_POST['csrf_token'] ?? '')) {
        $alunoModel->excluir((int)$_POST['id']);
        $mensagem = "<div class='mensagem sucesso'><h3>Aluno excluido!</h3><p>Registro removido com sucesso.</p></div>";
    } else {
        $mensagem = "<div class='mensagem'><h3>Erro</h3><p>Token CSRF invalido.</p></div>";
    }
}

$alunos = $alunoModel->listar();
$token = gerarTokenCsrf();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lista de Alunos</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="logo">POWER <span>GYM</span></div>
    <nav class="menu">
        <a href="home.php" class="botao-menu">Home</a>
        <a href="cadastro.php" class="botao-menu">Cadastrar Aluno</a>
        <a href="treinos.php" class="botao-menu">Treinos</a>
        <a href="logout.php" class="botao-menu sair">Sair</a>
    </nav>
</header>

<div class="container tabela-container">
    <div class="box box-lista">
        <h2>Alunos Cadastrados</h2>
        <?= $mensagem ?>

        <?php if (empty($alunos)): ?>
            <p>Nenhum aluno cadastrado ainda.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Idade</th>
                    <th>Objetivo</th>
                    <th>Acoes</th>
                </tr>
                <?php foreach ($alunos as $aluno): ?>
                <tr>
                    <td><?= htmlspecialchars($aluno['id']) ?></td>
                    <td><?= htmlspecialchars($aluno['nome']) ?></td>
                    <td><?= htmlspecialchars($aluno['idade']) ?></td>
                    <td><?= htmlspecialchars($aluno['objetivo']) ?></td>
                    <td class="acoes">
                        <a class="botao pequeno" href="editar_aluno.php?id=<?= htmlspecialchars($aluno['id']) ?>">Editar</a>
                        <form method="POST" action="lista_alunos.php" onsubmit="return confirm('Deseja excluir este aluno?');">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($aluno['id']) ?>">
                            <button class="pequeno excluir" type="submit" name="excluir">Excluir</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <a href="home.php" class="botao">Voltar</a>
    </div>
</div>
</body>
</html>
