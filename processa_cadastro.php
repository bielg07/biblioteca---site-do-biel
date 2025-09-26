<?php
session_start();

// Ativar exibição de erros (remova em produção)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Verifica se todos os campos foram preenchidos
    if (empty($_POST['autor']) || empty($_POST['titulo']) || empty($_POST['descricao'])) {
        $_SESSION['mensagem'] = "Por favor, preencha todos os campos.";
        $_SESSION['tipo'] = "erro";
        header("Location: cadastro.php");
        exit;
    }

    // Conectar com o banco de dados
    $servername = "127.0.0.1:3306";
    $username = "root";
    $password = "Senai@118";
    $dbname = "biblioteca";

    $conn = new mysqli($servername, $username, $password, $dbname);

    // Verifica a conexão
    if ($conn->connect_error) {
        $_SESSION['mensagem'] = "Erro na conexão: " . $conn->connect_error;
        $_SESSION['tipo'] = "erro";
        header("Location: cadastro.php");
        exit;
    }

    // Escapar os dados do formulário
    $autor = $conn->real_escape_string($_POST['autor']);
    $titulo = $conn->real_escape_string($_POST['titulo']);
    $descricao = $conn->real_escape_string($_POST['descricao']);

    // Comando SQL
    $sql = "INSERT INTO livros (autor, titulo, descricao) VALUES ('$autor', '$titulo', '$descricao')";

    // Executa a query
    if ($conn->query($sql) === TRUE) {
        $_SESSION['mensagem'] = "Cadastro realizado com sucesso!";
        $_SESSION['tipo'] = "sucesso";
    } else {
        $_SESSION['mensagem'] = "Erro ao cadastrar: " . $conn->error;
        $_SESSION['tipo'] = "erro";
    }

    // Fecha conexão
    $conn->close();

    // Redireciona de volta
    header("Location: cadastro.php");
    exit;
}
