<?php
    // Inclui o arquivo responsável por processar o cadastro do livro
    include ('cadastro.php');
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <!-- Define a codificação de caracteres da página -->
    <meta charset="UTF-8">

    <!-- Configura a página para se adaptar a diferentes tamanhos de tela -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Define o título exibido na aba do navegador -->
    <title>Cadastrar Livro</title>

    <!-- Permite estabelecer uma conexão antecipada com o servidor do Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Importa as fontes utilizadas no projeto -->
    <link href="https://fonts.googleapis.com/css2?family=Isometra&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Isometra&display=swap" rel="stylesheet">

    <!-- Importa o CSS do Bootstrap para utilizar seus estilos e componentes -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Importa o arquivo CSS personalizado da página de cadastro -->
    <link rel="stylesheet" href="styleCadLivro.css">
</head>

<body>

    <!-- Cabeçalho com o título da página -->
    <div id="cabecalhoCadastro">
        <h3 id="titulo">Cadastrar Livro</h3>
    </div>

    <!-- Formulário responsável por enviar os dados do novo livro -->
    <form id="formulario" method="post">

        <!-- Campo para informar o nome do livro -->
        <div class="mb-4">
            <label for="tituloLivro" class="form-label">
                Nome do livro:
            </label>
            <input type="text" class="form-control" id="tituloLivro" name="tituloLivro" placeholder="Digite o nome do livro" required>
        </div>

        <!-- Campo para informar o endereço da imagem da capa do livro -->
        <div class="mb-4">
            <label for="urlCapa" class="form-label">
                URL da capa do livro:
            </label>
            <input type="url" class="form-control" id="urlCapa" name="urlCapa" placeholder="https://exemplo.com/capa.jpg" required>
        </div>

        <!-- Campo para informar o nome do autor ou autora -->
        <div class="mb-4">
            <label for="autor" class="form-label">
                Autor(a) do livro:
            </label>
            <input type="text" class="form-control" id="autor" name="autor" placeholder="Digite o nome do autor" required>
        </div>

        <!-- Campo para informar o nome da editora -->
        <div class="mb-4">
            <label for="editora" class="form-label">
                Editora do livro:
            </label>
            <input type="text" class="form-control" id="editora" name="editora" placeholder="Digite o nome do autor" required>
        </div>

        <!-- Campo numérico para informar a quantidade total de páginas do livro -->
        <div class="mb-3">
            <label for="paginas" class="form-label">
                Número de páginas:
            </label>
            <input type="number" class="form-control" id="paginas" name="paginas" placeholder="Digite o número de páginas" min="1" required>
        </div>

        <!-- Botão que envia os dados do formulário pelo método POST -->
        <div id="botaoCadastrar">
            <button type="submit" name="cadastrar" class="botoes">
                Cadastrar
            </button>
        </div>

    </form>

    <!-- Importa o JavaScript do Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Função que deveria retornar à página anterior do navegador
        function cadastrar() {
            window.history.back;
        }
    </script>

</body>

</html>
