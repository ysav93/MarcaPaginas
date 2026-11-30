
<?php
    // Inicia a sessão e permite acessar os dados do usuário logado.
    session_start();

    // Inclui o arquivo responsável pela conexão com o banco de dados.
    include ('../BD/conexao.php');

    // Verifica se existe um usuário autenticado no sistema.
    if (!isset($_SESSION['idUsuario'])) {
        echo "<script>
                alert('Faça o login primeiro');
                window.location.href = '../Usuário/login.php';
              </script>";
        exit;
    } else {
        // Armazena o ID do usuário logado para utilizá-lo nas consultas ao banco de dados.
        $usuarioId = $_SESSION['idUsuario'];
    }

    // Consulta os livros acompanhados pelo usuário, filtrando apenas aqueles com status 'lendo'.
    // O INNER JOIN relaciona as tabelas livro e usuario_acompanha_livro por meio do ID do livro.
    $sql = "SELECT * 
            FROM  
                livro INNER JOIN usuario_acompanha_livro ON (id = livro_id) 
            WHERE 
                statusLivro = 'lendo' AND usuario_acompanha_livro.usuario_id = $usuarioId";

    // Executa a consulta e armazena os registros encontrados.
    $resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <!-- Define a codificação de caracteres e a adaptação da página a diferentes tamanhos de tela. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Define o título da página exibido na aba do navegador. -->
    <title>Em andamento</title>

    <!-- Importa as fontes utilizadas na identidade visual do site. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Isometra&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Isometra&display=swap" rel="stylesheet">

    <!-- Importa o Bootstrap e o arquivo CSS específico da página. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styleLendo.css">
    
</head>

<body>

    <!-- Barra de navegação principal, com acesso às demais áreas do sistema. -->
    <nav class="navbar navbar-expand-lg fixed-top" id="contorno">
        <div class="container-fluid">
            <a class="navbar-brand" href="#" id="nome">MarcaPaginas</a>

            <!-- Botão responsável por expandir e recolher o menu em telas menores. -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Abrir menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Links de navegação do sistema. -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="../inicio.php">Início</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../Comunidades/comunidades.php">Comunidades</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../Grupos/grupos.php">Grupos</a>
                    </li>
                    <li class="nav-item active">
                        <a class="nav-link" href="../Biblioteca/minhaBiblioteca.php">Minha biblioteca</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../Usuário/dadosUsuario.php">Meu perfil</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Barra de pesquisa que envia o nome do livro para a página de pesquisa pelo método POST. -->
    <nav id="barraPesquisa">
        <div class="container-fluid">
            <form method="post" action="../pesquisa.php" class="d-flex" role="search">
                <input name="nomeLivro" class="form-control" type="search" placeholder="Pesquisar livros..." aria-label="Pesquisar livros">
                <button name="pesquisar" class="botaoPesquisa" type="submit">Pesquisar</button>
            </form>
        </div>
    </nav>

    <!-- Cabeçalho da estante, com opções para acessar outras categorias da biblioteca. -->
    <div id="cabecalhoLidos">
        <h3 id="titulo">Em andamento</h3>

        <div class="grupoBotoes">
            <button type="button" class="botoes" onclick="queroLer()">Quero ler</button>
            <button type="button" class="botoes" onclick="lidos()">Lidos</button>
            <button type="button" class="botoes" onclick="cadastrar()">Novo Livro</button>
        </div>
    </div>

    <!-- Área destinada à exibição dos livros que estão sendo lidos pelo usuário. -->
    <div id="lendo" class="d-flex flex-wrap gap-4">
        <?php 
            // Verifica se a consulta retornou algum livro.
            if (mysqli_num_rows($resultado) > 0) {

                // Percorre os registros encontrados, recuperando os dados de cada livro.
                while ($livro = mysqli_fetch_assoc($resultado)) {

                    // Recupera os dados necessários para montar os cards.
                    // htmlspecialchars() evita que caracteres especiais sejam interpretados como HTML.
                    $capa = htmlspecialchars($livro['capa']);
                    $titulo = htmlspecialchars($livro['nome']);
                    $id = $livro['id'];

                    // Converte os valores de páginas para números inteiros.
                    $pageTotal = (int) $livro['numeroDePaginas'];
                    $pageConcluidas = (int) $livro['numeroDePaginasConcluidas'];
                
                    // Calcula a porcentagem de leitura concluída.
                    if ($pageTotal > 0) {
                        $porcentagemConcluida = round(($pageConcluidas / $pageTotal) * 100);
                    } else {
                        // Evita uma divisão por zero caso o total de páginas seja inválido.
                        $porcentagemConcluida = 0;
                    }

                    // Monta o card com as informações e as opções de gerenciamento do livro.
                    echo "
                        <div class='card-livro text-center'>

                            <!-- Capa do livro, com acesso à página de detalhes por meio do seu ID. -->
                            <a href='../Biblioteca/dadosMeusLivros.php?id=$id'>
                                <img src='$capa' class='imagemLivro' alt='Capa de $titulo'>
                            </a>

                            <!-- Título do livro. -->
                            <p class='mt-2 mb-1'><strong>$titulo</strong></p>

                            <!-- Opções para editar ou excluir o livro. -->
                            <div class='acoes mb-2'>
                                <a href='../Livros/atualizar.php?id=$id' class='botoes'>Editar</a>
                                <a href='../Livros/excluir.php?id=$id' class='botoes'
                                    onclick=\"return confirm('Tem certeza que deseja excluir este livro?');\">
                                    Excluir</a>
                            </div>

                            <!-- Barra de progresso que representa visualmente a porcentagem de leitura concluída. -->
                            <div class='progress progressoLivro' role='progressbar' aria-label='Progresso de leitura' aria-valuenow='$porcentagemConcluida' aria-valuemin='0' aria-valuemax='100'>
                                <div class='progress-bar' style='width: $porcentagemConcluida%'>$porcentagemConcluida%</div>
                            </div>
                        </div>";
                }
            } else {
                // Informa ao usuário quando não existem livros nessa categoria.
                echo '<p>Nenhum livro marcado como lendo foi encontrado.</p>';
            }

            // Encerra a conexão com o banco de dados após a utilização dos registros.
            mysqli_close($conexao);
        ?>
    </div>

    <!-- Importa o JavaScript do Bootstrap para habilitar os componentes interativos. -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Funções responsáveis por redirecionar o usuário para outras páginas da biblioteca e do cadastro.
        function queroLer() {
            window.location.href = "queroLer.php";
        }

        function lidos() {
            window.location.href = "lidos.php";
        }

        function cadastrar() {
            window.location.href = "../Livros/telaCadastro.php";
        }
    </script>

</body>
</html>
