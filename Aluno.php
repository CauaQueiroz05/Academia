<?php
class Aluno {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function listar(): array {
        $stmt = $this->pdo->query("SELECT * FROM alunos ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM alunos WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $aluno = $stmt->fetch();
        return $aluno ?: null;
    }

    public function cadastrar(string $nome, int $idade, string $objetivo): bool {
        $stmt = $this->pdo->prepare("INSERT INTO alunos (nome, idade, objetivo) VALUES (:nome, :idade, :objetivo)");
        return $stmt->execute([':nome' => $nome, ':idade' => $idade, ':objetivo' => $objetivo]);
    }

    public function atualizar(int $id, string $nome, int $idade, string $objetivo): bool {
        $stmt = $this->pdo->prepare("UPDATE alunos SET nome = :nome, idade = :idade, objetivo = :objetivo WHERE id = :id");
        return $stmt->execute([':id' => $id, ':nome' => $nome, ':idade' => $idade, ':objetivo' => $objetivo]);
    }

    public function excluir(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM alunos WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
?>
