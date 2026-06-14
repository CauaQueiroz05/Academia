<?php
// Conexao com MySQL usando PDO
$host = "localhost";
$banco = "power_gym";
$usuario = "root";
$senha = "";

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$banco` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$banco`");

    $pdo->exec("CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario VARCHAR(50) NOT NULL UNIQUE,
        senha VARCHAR(255) NOT NULL
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS alunos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100) NOT NULL,
        idade INT NOT NULL,
        objetivo VARCHAR(100) NOT NULL
    )");

    // Cria/atualiza usuario padrao com password_hash
    $hashPadrao = password_hash('123', PASSWORD_DEFAULT);
    $sql = "INSERT INTO usuarios (usuario, senha) VALUES (:usuario, :senha)
            ON DUPLICATE KEY UPDATE senha = IF(senha = '123', VALUES(senha), senha)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':usuario' => 'admin',
        ':senha' => $hashPadrao
    ]);

} catch (PDOException $e) {
    die("Erro ao conectar com o banco de dados: " . $e->getMessage());
}
?>
