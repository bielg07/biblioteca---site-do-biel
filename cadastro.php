<?php
session_start();

// Ativar exibição de erros (remova em produção)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Captura mensagem da sessão, se houver
$mensagem = $_SESSION['mensagem'] ?? '';
$tipo = $_SESSION['tipo'] ?? '';

unset($_SESSION['mensagem'], $_SESSION['tipo']);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Carros</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .container { max-width: 600px; margin-top: 30px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Cadastro de Carros</h2>
    <form action="processa_cadastro.php" method="POST">
        <div class="form-group">
            <label for="autor">Marca do Carro:</label>
            <input type="text" id="autor" name="autor" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="titulo">Nome do Carro:</label>
            <input type="text" id="titulo" name="titulo" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="descricao">Descrição do Carro:</label>
            <input type="text" id="descricao" name="descricao" class="form-control" required>
        </div>
        <button type="submit" class="btn">Cadastrar</button>
    </form>

    <?php if (!empty($mensagem)): ?>
        <div class="alert alert-<?php echo ($tipo == 'erro') ? 'danger' : 'success'; ?> mt-3" role="alert">
            <?php echo $mensagem; ?>
        </div>
    <?php endif; ?>

    <hr>
    <a href="visualizar_cadastros.php" class="btn btn-secondary">Visualizar Cadastros</a>
</div>

</body>
</html>
