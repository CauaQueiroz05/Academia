<?php
require_once("auth.php");
protegerPagina();
include("conexao.php");
require_once("csrf.php");
require_once("Aluno.php");

$alunoModel = new Aluno($pdo);
$mensagem = "";
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

if ($id <= 0) {
    header("Location: lista_alunos.php");
    exit();
}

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
            $alunoModel->atualizar($id, $nome, $idade, $objetivo);
            $mensagem = "<div class='mensagem sucesso'><h3>Aluno atualizado!</h3><p>Alteracao salva com sucesso.</p></div>";
        }
    }
}

$aluno = $alunoModel->buscarPorId($id);
if (!$aluno) {
    header("Location: lista_alunos.php");
    exit();
}
$token = gerarTokenCsrf();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Aluno</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="logo">POWER <span>GYM</span></div>
</header>
<div class="container">
    <div class="box">
        <h2>Editar Aluno</h2>
        <?= $mensagem ?>
        <form action="editar_aluno.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">
            <input type="hidden" name="id" value="<?= htmlspecialchars($aluno['id']) ?>">
            <label>Nome do Aluno</label>
            <input type="text" name="nome" value="<?= htmlspecialchars($aluno['nome']) ?>" required>
            <label>Idade</label>
            <input type="number" name="idade" value="<?= htmlspecialchars($aluno['idade']) ?>" required min="1">
            <label>Objetivo</label>
            <select name="objetivo" required>
                <?php
                $objetivos = ['Hipertrofia','Emagrecimento','Condicionamento Fisico','Saude e Qualidade de Vida'];
                foreach ($objetivos as $opcao):
                ?>
                    <option value="<?= $opcao ?>" <?= $aluno['objetivo'] === $opcao ? 'selected' : '' ?>><?= $opcao ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Salvar Alteracoes</button>
        </form>
        <a href="lista_alunos.php" class="voltar">Voltar para Lista</a>
    </div>
</div>
</body>
</html>
