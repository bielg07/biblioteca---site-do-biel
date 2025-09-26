<?php
$servername = "127.0.0.1:3306";
$username = "root";
$password = "Senai@118";
$dbname = "biblioteca";

// Conexão com o banco de dados
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificação de conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Processar exclusão
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']); // Proteção contra SQL injection
    $conn->query("DELETE FROM livros WHERE id = $id");
    header("Location: visualizar_cadastros.php");
    exit;
}

// Processar edição via AJAX
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $column = $conn->real_escape_string($_POST['column']);
    $value = $conn->real_escape_string($_POST['value']);

    $allowedColumns = ['autor', 'titulo', 'descricao'];
    if (in_array($column, $allowedColumns)) {
        $sql = "UPDATE livros SET $column = '$value' WHERE id = $id";
        if ($conn->query($sql) === TRUE) {
            echo "Registro atualizado com sucesso.";
        } else {
            echo "Erro ao atualizar o registro: " . $conn->error;
        }
    } else {
        echo "Coluna inválida.";
    }
    exit;
}

// Consulta dos registros
$sql = "SELECT id, autor, titulo, descricao FROM livros";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Visualizar Cadastros de Carros</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .header-image {
            max-width: 50%;
            height: auto;
        }
        table {
            width: 100%;
        }
        th, td {
            padding: 8px;
        }
        td[contenteditable="true"] {
            background-color: #f1f1f1;
        }
        #statusMessage {
            margin-top: 15px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <img src="carro.png" alt="Biblioteca" class="header-image">
    <hr>

    <nav class="navbar navbar-expand-lg navbar-light bg-light justify-content-center mb-4">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="cadastro.php">Cadastro</a></li>
            <li class="nav-item"><a class="nav-link" href="visualizar_cadastros.php">Visualizar</a></li>
        </ul>
    </nav>

    <h2>Cadastros de Carros</h2>
    <div id="statusMessage" class="text-success"></div>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered table-hover mt-3">
            <thead class="thead-light">
                <tr>
                    <th>Marca</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td id="autor-<?= $row['id'] ?>" contenteditable="false" onblur="updateData(this, 'autor', <?= $row['id'] ?>)">
                        <?= htmlspecialchars($row['autor']) ?>
                    </td>
                    <td id="titulo-<?= $row['id'] ?>" contenteditable="false" onblur="updateData(this, 'titulo', <?= $row['id'] ?>)">
                        <?= htmlspecialchars($row['titulo']) ?>
                    </td>
                    <td id="descricao-<?= $row['id'] ?>" contenteditable="false" onblur="updateData(this, 'descricao', <?= $row['id'] ?>)">
                        <?= htmlspecialchars($row['descricao']) ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" onclick="enableEditing(<?= $row['id'] ?>)">✏️ Editar</button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteRow(<?= $row['id'] ?>)">🗑️ Excluir</button>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">Ainda não há cadastros.</div>
    <?php endif; ?>
</div>

<div class="footer text-center mt-4 mb-3">
    © 2024 Biblioteca
</div>

<script>
function enableEditing(id) {
    const fields = ['autor', 'titulo', 'descricao'];
    fields.forEach(function(field) {
        const cell = document.getElementById(field + '-' + id);
        cell.setAttribute('contenteditable', 'true');
        cell.focus();
    });
}

function updateData(element, column, id) {
    const value = element.innerText;

    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4) {
            document.getElementById('statusMessage').innerText = this.responseText;
            setTimeout(() => {
                document.getElementById('statusMessage').innerText = '';
            }, 3000);
        }
    };

    xhttp.open("POST", "visualizar_cadastros.php", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("id=" + id + "&column=" + column + "&value=" + encodeURIComponent(value));
}

function deleteRow(id) {
    if (confirm("Tem certeza que deseja excluir este registro?")) {
        window.location.href = "visualizar_cadastros.php?delete=" + id;
    }
}
</script>

</body>
</html>
