<?php
session_start();

try {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        throw new Exception("Acesso inválido. Envie o formulário de cadastro.");
    }

    require_once "conexao.php";

    $nome = trim($_POST["nome"] ?? "");
    $tipo = $_POST["tipo"] ?? "";
    $tamanho = $_POST["tamanho"] ?? "";
    $cor = trim($_POST["cor"] ?? "");
    $preco = $_POST["preco"] ?? "";
    $quantidade = $_POST["quantidade"] ?? "";

    if (
        $nome === "" ||
        $tipo === "" ||
        $tamanho === "" ||
        $cor === "" ||
        !is_numeric($preco) ||
        !is_numeric($quantidade) ||
        (float) $preco < 0 ||
        (int) $quantidade < 0 ||
        (string) (int) $quantidade !== (string) $quantidade ||
        !in_array($tipo, ["Camisa", "Bermuda"], true) ||
        !in_array($tamanho, ["P", "M", "G", "GG"], true)
    ) {
        throw new Exception("Preencha todos os campos corretamente.");
    }

    $sql = "INSERT INTO produtos
            (nome, tipo, tamanho, cor, preco, quantidade)
            VALUES
            (:nome, :tipo, :tamanho, :cor, :preco, :quantidade)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":nome" => $nome,
        ":tipo" => $tipo,
        ":tamanho" => $tamanho,
        ":cor" => $cor,
        ":preco" => $preco,
        ":quantidade" => $quantidade
    ]);

    $_SESSION["mensagem"] = "Produto cadastrado com sucesso!";
    $_SESSION["tipo_mensagem"] = "sucesso";

    // Redireciona para a listagem após salvar, evitando reenvio do formulário.
    header("Location: listar.php");
    exit;

} catch (Throwable $e) {
    $_SESSION["mensagem"] = "Não foi possível cadastrar: " . $e->getMessage();
    $_SESSION["tipo_mensagem"] = "erro";

    header("Location: index.php");
    exit;
}
?>
