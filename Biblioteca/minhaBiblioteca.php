<?php
    // Inicia a sessão para permitir o acesso às informações do usuário logado
    session_start();

    // Inclui o arquivo responsável pela conexão com o banco de dados
    include ('../BD/conexao.php');

    // Recupera o ID do usuário logado e converte o valor para inteiro
    $usuarioId = (int) $_SESSION['idUsuario'];

    // Consulta os livros cadastrados pelo usuário logado
    $sql = "SELECT * FROM livro WHERE usuario_id = $usuarioId";

    // Executa a consulta e armazena o resultado
    $resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <!-- Define a codificação de caracteres da página -->
    <meta charset="UTF-8">

    <!-- Configura a página para se adaptar a diferentes tamanhos de tela -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Define o título exibido na aba do navegador -->
    <title>Minha biblioteca</title>

    <!-- Permite estabelecer uma conexão antecipada com o servidor do Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Importa as fontes utilizadas no projeto -->
    <link href="https://fonts.googleapis.com/css2?family=Isometra&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Isometra&display=swap" rel="stylesheet">

    <!-- Importa o CSS do Bootstrap para utilizar seus estilos e componentes -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Importa o arquivo CSS personalizado da página -->
    <link rel="stylesheet" href="styleMinhaBiblioteca.css">
    
</head>

<body>

    <!-- Barra de navegação principal do site -->
    <nav class="navbar navbar-expand-lg fixed-top" id="contorno">
        <div class="container-fluid">

            <!-- Nome da plataforma -->
            <a class="navbar-brand" href="#" id="nome">MarcaPaginas</a>

            <!-- Botão que permite abrir ou recolher o menu em telas menores -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Abrir menu">

                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Links de navegação do site -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="../inicio.php">Início</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../Comunidades/comunidades.html">Comunidades</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../Grupos/grupos.html">Grupos</a>
                    </li>
                    <li class="nav-item active">
                        <a class="nav-link" href="minhaBiblioteca.php">Minha biblioteca</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../Usuário/dadosUsuario.php">Meu perfil</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Barra de pesquisa para localizar livros pelo nome -->
    <nav id="barraPesquisa">
        <div class="container-fluid">
            <form method="post" action="../pesquisa.php" class="d-flex" role="search">

                <!-- Campo que recebe o nome do livro pesquisado -->
                <input name="nomeLivro" class="form-control" type="search" placeholder="Pesquisar livros..." aria-label="Pesquisar livros">

                <!-- Botão que envia o termo pesquisado -->
                <button name="pesquisar" class="botaoPesquisa" type="submit">Pesquisar</button>
            </form>
        </div>
    </nav>

    <!-- Cabeçalho da biblioteca com o título e os botões de navegação -->
    <div id="cabecalhoLendo">
        <h3 id="titulo">Meus livros</h3>

        <!-- Botões que direcionam para as diferentes categorias de leitura -->
        <div class="grupoBotoes">
            <button type="button" class="botoes" onclick="queroLer()">Quero ler</button>
            <button type="button" class="botoes" onclick="lidos()">Lido</button>
            <button type="button" class="botoes" onclick="lendo()">Lendo</button>
            <button type="button" class="botoes" onclick="cadastrar()">Novo Livro</button>
        </div>
    </div>

    <!-- Área responsável por exibir os livros cadastrados pelo usuário -->
    <div id="livros" class="d-flex flex-wrap gap-4">
        <?php
            // Verifica se a consulta encontrou algum livro
            if (mysqli_num_rows($resultado) > 0) {

                // Percorre todos os livros encontrados no banco de dados
                while ($livro = mysqli_fetch_assoc($resultado)) {

                    // Recupera a capa e o título do livro,
                    // utilizando htmlspecialchars() para evitar interpretação de HTML
                    $capa = htmlspecialchars($livro['capa']);
                    $titulo = htmlspecialchars($livro['nome']);

                    // Recupera o ID do livro para utilizá-lo nos links
                    $id = $livro['id'];

                    // Monta o card de cada livro com sua capa, título e opções de edição e exclusão
                    echo "
                        <div class='card-livro text-center'>
                            <a href='dadosMeusLivros.php?id=$id'>
                                <img src='$capa' class='imagemLivro' alt='Capa de $titulo'>
                            </a>
                            <p class='mt-2 mb-1'><strong>$titulo</strong></p>
                            <div class='acoes mb-2'>
                                <a href='../Livros/atualizar.php?id=$id' class='botoes'>Editar</a>
                                <a href='../Livros/excluir.php?id=$id' class='botoes'
                                    onclick=\"return confirm('Tem certeza que deseja excluir este livro?');\">
                                    Excluir</a>
                            </div>
                            
                        </div>";

                }
            } else {
                // Exibe uma mensagem caso o usuário ainda não tenha livros cadastrados
                echo '<p>Nenhum livro encontrado.</p>';
            }

            // Encerra a conexão com o banco de dados
            mysqli_close($conexao);
        ?>
    </div>

    <!-- Importa o JavaScript do Bootstrap para o funcionamento dos componentes -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Funções responsáveis por redirecionar o usuário para as páginas de cada categoria

        function queroLer() {
            window.location.href = "../Status da Leitura/queroLer.php";
        }

        function lidos() {
            window.location.href = "../Status da Leitura/lidos.php";
        }

        function lendo() {
            window.location.href = "../Status da Leitura/lendo.php";
        }

        function cadastrar() {
            window.location.href = "../Livros/telaCadastro.php";
        }
    </script>

</body>

</html>
