<?php
session_start();
$mensagem = $_SESSION["mensagem"] ?? "";
$tipoMensagem = $_SESSION["tipo_mensagem"] ?? "sucesso";
unset($_SESSION["mensagem"], $_SESSION["tipo_mensagem"]);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastro de Produtos - Loja Masculina</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background-color: #ffffff;
            width: 100%;
            max-width: 480px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-top: 6px solid #2b1d52;
        }

        header {
            text-align: center;
            margin-bottom: 25px;
        }

        header h1 {
            color: #2b1d52;
            font-size: 1.5rem;
            margin-bottom: 5px;
        }

        header p {
            color: #666;
            font-size: 0.9rem;
        }

        .nav-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        .nav-buttons a {
            flex: 1;
            text-align: center;
            padding: 10px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: background 0.3s;
        }

        .btn-ativo {
            background-color: #2b1d52;
            color: #ffffff;
        }

        .btn-secundario {
            background-color: #e4e6eb;
            color: #2b1d52;
        }

        .btn-secundario:hover {
            background-color: #d8dadf;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #333;
            font-weight: 600;
            font-size: 0.9rem;
        }

        input, select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
            color: #333;
            transition: border-color 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #5c3d99;
        }

        .row {
            display: flex;
            gap: 15px;
        }

        .row .form-group {
            flex: 1;
            min-width: 0;
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #5c3d99;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: background-color 0.3s;
        }

        button[type="submit"]:hover {
            background-color: #452b7a;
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

        @media (max-width: 400px) {
            .container {
                padding: 20px;
            }

            .row {
                flex-direction: column;
                gap: 0;
            }

            header h1 {
                font-size: 1.25rem;
            }
        }
    </style>

</head>

<body>

    <div class="container">

        <header>
            <h1>🛒 Loja de Roupas Masculinas</h1>
            <p>Cadastro de Novo Produto</p>
        </header>

        <?php if ($mensagem !== ""): ?>
            <div class="alerta <?= htmlspecialchars($tipoMensagem, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <nav class="nav-buttons">
            <a href="index.php" class="btn-ativo">Cadastro</a>
            <a href="listar.php" class="btn-secundario">Listagem</a>
        </nav>

        <form action="salvar.php" method="POST">

            <div class="form-group">
                <label for="nome">Nome do Produto</label>

                <input
                    type="text"
                    id="nome"
                    name="nome"
                    placeholder="Ex: Camisa Polo Básica"
                    maxlength="100"
                    required
                >
            </div>

            <div class="row">

                <div class="form-group">
                    <label for="tipo">Tipo</label>

                    <select id="tipo" name="tipo" required>
                        <option value="" disabled selected>Selecione...</option>
                        <option value="Camisa">Camisa</option>
                        <option value="Bermuda">Bermuda</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tamanho">Tamanho</label>

                    <select id="tamanho" name="tamanho" required>
                        <option value="" disabled selected>Selecione...</option>
                        <option value="P">P</option>
                        <option value="M">M</option>
                        <option value="G">G</option>
                        <option value="GG">GG</option>
                    </select>
                </div>

            </div>

            <div class="form-group">
                <label for="cor">Cor</label>

                <input
                    type="text"
                    id="cor"
                    name="cor"
                    placeholder="Ex: Azul Marinho"
                    maxlength="50"
                    required
                >
            </div>

            <div class="row">

                <div class="form-group">
                    <label for="preco">Preço (R$)</label>

                    <input
                        type="number"
                        id="preco"
                        name="preco"
                        step="0.01"
                        min="0"
                        placeholder="0.00"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="quantidade">Quantidade</label>

                    <input
                        type="number"
                        id="quantidade"
                        name="quantidade"
                        min="0"
                        step="1"
                        placeholder="0"
                        required
                    >
                </div>

            </div>

            <button type="submit">
                Cadastrar Produto
            </button>

        </form>

    </div>

</body>
</html>