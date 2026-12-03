<?php
$servidor = getenv('DB_HOST') ?: 'localhost';
$porta = getenv('DB_PORT') ?: '3306';
$banco = getenv('DB_NAME') ?: 'projetosemestre';
$usuario = getenv('DB_USER') ?: 'root';
$senha = getenv('DB_PASSWORD');
if ($senha === false) {
    $senha = '';
}
$conexao = new PDO(
    "mysql:host=$servidor;port=$porta;dbname=$banco;charset=utf8mb4",
    $usuario,
    $senha,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]
);

