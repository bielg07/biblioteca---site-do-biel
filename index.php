
<!DOCTYPE html>
<html>
<head>
    <!-- Define a codificação de caracteres para este documento HTML -->
    <meta charset="UTF-8">
    <!-- Título que aparecerá na aba do navegador -->
    <title>Biblioteca</title>
    <!-- Link para a folha de estilos do Bootstrap, um framework CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <!-- Link para a sua própria folha de estilos -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <!-- Imagem do cabeçalho -->
    <img src="carro.png" alt="Biblioteca" class="header-image">
    <!-- Linha horizontal para separação de conteúdo -->
    <hr>
    <!-- Barra de navegação com links para outras páginas ou seções -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light justify-content-center">
        <ul class="navbar-nav">
            <!-- Item de navegação 'Home' -->
            <li class="nav-item">
                <a class="nav-link" href="#">Home</a>
            </li>
            <!-- Item de navegação 'Cadastro' com link para a página de cadastro -->
            <li class="nav-item">
                <a class="nav-link" href="cadastro.php">Cadastro</a>
            </li>
            <!-- Item de navegação 'Visualizar' com link para a página de visualização de cadastros -->
            <li class="nav-item">
                <a class="nav-link" href="visualizar_cadastros.php">Visualizar</a>
            </li>
        </ul>
    </nav>
    <!-- Linha horizontal para separação de conteúdo -->
    <hr>
    <!-- Título principal da página -->
    <h1>AutoFácil</h1><br>
    <!-- Citação destacada -->
    <p class="citation">"Encontre ou Cadastre o Carro Perfeito para Você"   </p>

    <!-- Parágrafo com justificação de texto, explicando a importância das bibliotecas -->
    <p class="justified"> Bem-vindo à AutoFácil — o lugar ideal para quem quer vender, comprar ou apenas dar uma olhada nos melhores carros do mercado.
    <!-- Outro parágrafo justificado, descrevendo o que é uma biblioteca -->
    <p class="justified">Explore centenas de anúncios atualizados diariamente. Use nossos filtros inteligentes para encontrar exatamente o que você procura — por marca, modelo, ano, preço, localização e muito mais.

<!-- Rodapé da página -->
<div class="footer">
    © 2024 Biblioteca
</div>

<!-- Scripts do jQuery, Popper.js e Bootstrap necessários para funcionalidades interativas -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</body>
</html>