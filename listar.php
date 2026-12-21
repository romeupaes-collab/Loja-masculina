<?php
session_start();
$mensagem = $_SESSION["mensagem"] ?? "";
$tipoMensagem = $_SESSION["tipo_mensagem"] ?? "sucesso";
unset($_SESSION["mensagem"], $_SESSION["tipo_mensagem"]);

require_once "conexao.php";

try {
    // Busca todos os produtos cadastrados no banco de dados.
    $sql = "SELECT id, nome, tipo, tamanho, cor, preco, quantidade
            FROM produtos
            ORDER BY id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro ao consultar os produtos: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de Produtos - Loja Masculina</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f0f2f5;
            padding: 30px 15px;
            color: #333;
        }

        .container {
            background: #fff;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 12px;
            border-top: 6px solid #2b1d52;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        header {
            text-align: center;
            margin-bottom: 25px;
        }

        header h1 {
            color: #2b1d52;
            margin-bottom: 8px;
        }

        header p {
            color: #666;
        }

        .nav-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        .nav-buttons a {
            flex: 1;
            text-align: center;
            padding: 12px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .btn {
            background: #2b1d52;
            color: #fff;
        }

        .btn:hover {
            background: #452b7a;
        }

        .tabela-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
        }

        th {
            background: #2b1d52;
            color: #fff;
            padding: 14px 10px;
            text-align: center;
        }

        td {
            padding: 12px 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        tbody tr:hover {
            background: #f3effa;
        }

        .vazio {
            text-align: center;
            padding: 25px;
            color: #777;
        }

        .alerta {
            padding: 12px 14px;
            margin-bottom: 18px;
            border-radius: 6px;
            font-size: 0.92rem;
        }

        .alerta.sucesso {
            color: #155724;
            background: #d4edda;
            border: 1px solid #c3e6cb;
        }

        .alerta.erro {
            color: #721c24;
            background: #f8d7da;
            border: 1px solid #f5c6cb;
        }

        .total {
            margin-top: 20px;
            color: #2b1d52;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .container {
                padding: 18px;
            }

            header h1 {
                font-size: 21px;
            }
        }
    </style>
</head>
<body>
    <main class="container">
        <header>
            <h1>🛒 Loja de Roupas Masculinas</h1>
            <p>Listagem de Produtos Cadastrados</p>
        </header>

        <?php if ($mensagem !== ""): ?>
            <div class="alerta <?= htmlspecialchars($tipoMensagem, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <nav class="nav-buttons">
            <a href="index.php" class="btn">Cadastro</a>
            <a href="listar.php" class="btn">Listagem</a>
        </nav>

        <div class="tabela-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Tipo</th>
                        <th>Tamanho</th>
                        <th>Cor</th>
                        <th>Preço</th>
                        <th>Quantidade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($produtos) > 0): ?>
                        <?php foreach ($produtos as $produto): ?>
                            <tr>
                                <td><?= htmlspecialchars((string) $produto['id'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($produto['tipo'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($produto['tamanho'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($produto['cor'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?></td>
                                <td><?= htmlspecialchars((string) $produto['quantidade'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="vazio">Nenhum produto cadastrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="total">
            Total de produtos cadastrados: <?= count($produtos) ?>
        </p>
    </main>
</body>
</html>
