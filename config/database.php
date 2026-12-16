<?php

$host = "localhost";
$banco = "conheca_arcoverde";
$usuario = "root";
$senha = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    if (PHP_SAPI === 'cli') { fwrite(STDERR, "Falha ao conectar ao MySQL.\n"); exit(1); }
    exit('Falha ao conectar. Confira o MySQL e config/database.php.');
}