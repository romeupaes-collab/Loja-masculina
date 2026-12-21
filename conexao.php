
<?php

// Detecta automaticamente as configurações do ambiente.
$host = getenv("MYSQLHOST") ?: "localhost";
$porta = getenv("MYSQLPORT") ?: "3306";
$usuario = getenv("MYSQLUSER") ?: "root";
$senha = getenv("MYSQLPASSWORD") ?: "";
$banco = getenv("MYSQLDATABASE") ?: "lojaroupas";

try {

    // Cria a conexão com o MySQL.
    $pdo = new PDO(
        "mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    // Configura o PDO para apresentar exceções em caso de erro.
    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // Define o modo padrão de retorno dos resultados.
    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {

    // Registra o erro nos logs do servidor.
    error_log("Erro na conexão MySQL: " . $e->getMessage());

    // Evita exibir credenciais e detalhes internos ao visitante.
    http_response_code(500);
    die("Não foi possível conectar ao banco de dados.");

}

?>
