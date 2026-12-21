<?php

$host   = getenv('MYSQLHOST')     ?: 'localhost';
$porta  = getenv('MYSQLPORT')     ?: '3306';
$usuario = getenv('MYSQLUSER')    ?: 'root';
$senha  = getenv('MYSQLPASSWORD') ?: '';
$banco  = getenv('MYSQLDATABASE') ?: 'lojaroupas';

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    error_log("Erro MySQL: " . $e->getMessage());
    die("Não foi possível conectar ao banco de dados.");
}
