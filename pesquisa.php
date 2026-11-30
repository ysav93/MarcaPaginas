
<?php
    // Inicia a sessão para permitir o acesso aos dados do usuário durante a navegação.
    session_start();

    // Inclui o arquivo responsável pela conexão com o banco de dados.
    include('BD/conexao.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Define a codificação de caracteres e a adaptação da página para diferentes telas. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Resultados</title>

    <!-- Importa as fontes utilizadas no projeto. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Isometra&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Isometra&display=swap" rel="stylesheet">

    <!-- Importa o Bootstrap para utilizar seus recursos de estilização e organização dos elementos. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Estilização geral da página. */
        body {
            background-color: #fff8e7;
            margin: 0;
            padding: 0;
        }

        #titulo {
            font-family: "Isometra", serif;
            color: #751020;
            margin: 0;
        }

        /* Botões */

        /* Define a aparência padrão dos botões. */
        .botoes {
            width: 105px;
            height: 50px;
            border: 2px solid #751020;
            border-radius: 30px;
            background-color: #f8ccd7;
            color: #751020;
            font-family: "Isometra", serif;
            cursor: pointer;
            text-decoration: none;
        }

        /* Altera as cores do botão quando o usuário passa o mouse sobre ele. */
        .botoes:hover {
            background-color: #751020;
            color: white;
        }

        /* Organiza os botões de edição e exclusão lado a lado. */
        .acoes {
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        /* Ajusta o tamanho e o alinhamento dos botões dentro dos cards. */
        .acoes .botoes {
            width: 65px;
            height: 30px;
            font-size: 11px;
            text-align: center;
            border-radius: 20px;
            padding: 0;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Livro */

        /* Define as dimensões e a aparência das capas dos livros. */
        .imagemLivro {
            width: 130px;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
        }

        /* Adapta os botões e as capas para telas menores. */
        @media (max-width: 500px) {
            .botoes {
                width: auto;
                padding: 5px 10px;
                font-size: 12px;
            }

            .imagemLivro {
                width: 100px;
                height: 150px;
            }
        }
    </style>
</head>
<body>

     <div class="container mt-5">
        <!-- Permite retornar à página inicial. -->
        <a href="inicio.php" class="botoes">Voltar ao início</a>

        <h3 class="mt-3 mb-4">Resultados da Pesquisa</h3>

        <div id="lendo" class="d-flex flex-wrap gap-4">
            <?php
                // Verifica se o formulário de pesquisa foi enviado pelo método POST.
                if (isset($_POST['pesquisar'])) {

                    // Recupera o ID do usuário logado e o nome digitado no campo de pesquisa.
                    $usuarioId = (int) $_SESSION['idUsuario'];
                    $nomeDigitado = $_POST['nomeLivro'];

                    // Busca no banco os livros cujo nome contém o texto digitado pelo usuário.
                    $sql = "SELECT nome, capa, id FROM livro WHERE nome LIKE '%$nomeDigitado%'";

                    // Executa a consulta e armazena os resultados encontrados.
                    $resultado = mysqli_query($conexao, $sql);

                    // Verifica se a pesquisa retornou pelo menos um livro.
                    if (mysqli_num_rows($resultado) > 0) {

                        // Percorre os resultados, recuperando os dados de cada livro.
                        while ($livro = mysqli_fetch_assoc($resultado)) {

                            // Armazena os dados do livro em variáveis para utilizá-los na montagem do card.
                            $capa = $livro['capa'];
                            $titulo = $livro['nome'];
                            $id = $livro['id'];

                            // Exibe um card com a capa, o título e as opções de edição e exclusão do livro.
                            echo "
                                <div class='card-livro text-center'>
                                    <!-- Ao clicar na capa, o usuário acessa a página de detalhes do livro, identificada pelo ID. -->
                                    <a href='Livros/dadosLivrosGerais.php?id=$id'>
                                        <img src='$capa' class='imagemLivro' alt='Capa de $titulo'>
                                    </a>

                                    <p class='mt-2 mb-1'><strong>$titulo</strong></p>

                                    <div class='acoes mb-2'>
                                        <!-- Permite acessar a página de atualização dos dados do livro. -->
                                        <a href='Livros/atualizar.php?id=$id' class='botoes'>Editar</a>

                                        <!-- Direciona para a exclusão do livro após solicitar a confirmação do usuário. -->
                                        <a href='Livros/excluir.php?id=$id' class='botoes'
                                            onclick=\"return confirm('Tem certeza que deseja excluir este livro?');\">
                                            Excluir
                                        </a>
                                    </div>
                                </div>";
                        }

                    } else {
                        // Informa ao usuário quando nenhum livro corresponde ao texto pesquisado.
                        echo '<p>Nenhum livro encontrado.</p>';
                    }
                }
            ?>
        </div>
    </div>
    
</body>
</html>
