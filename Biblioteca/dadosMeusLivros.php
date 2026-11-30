<?php
    // Inicia a sessão para permitir o acesso às informações do usuário logado
    session_start();

    // Inclui o arquivo responsável pela conexão com o banco de dados
    include('../BD/conexao.php');

    // Verifica se existe um usuário logado para permitir o acesso à página
    if (!isset($_SESSION['idUsuario'])) {
        echo "<script>
                alert('Faça o login primeiro');
                window.location.href = '../Usuário/login.php';
              </script>";
        exit; // Interrompe a execução caso o usuário não esteja logado
    } else {
        // Recupera o ID do usuário que está logado
        $usuarioId = $_SESSION['idUsuario'];
    }

    // Recupera o ID do livro enviado pela URL através do método GET
    $id = $_GET['id'];

    // Consulta os dados gerais do livro utilizando seu ID
    $sql = "SELECT * FROM livro WHERE id = $id";

    // Executa a consulta e armazena o resultado
    $resultado = mysqli_query($conexao, $sql);

    // Consulta as informações de acompanhamento do livro pelo usuário
    // Recupera a quantidade de páginas concluídas e o status de leitura
    $sqlMeusDados = "SELECT numeroDePaginasConcluidas, statusLivro FROM usuario_acompanha_livro WHERE livro_id = $id";

    // Executa a consulta das informações de acompanhamento
    $resultadoAcompanhamento = mysqli_query($conexao, $sqlMeusDados);

    // Verifica se o livro foi encontrado no banco de dados
    if (mysqli_num_rows($resultado) > 0) {

        // Recupera os dados gerais do livro em formato associativo
        $livro = mysqli_fetch_assoc($resultado);

        // Recupera os dados de acompanhamento do livro
        $acompanhamento = mysqli_fetch_assoc($resultadoAcompanhamento);

        // Armazena as informações do livro, utilizando htmlspecialchars()
        // para evitar que caracteres especiais sejam interpretados como HTML
        $titulo = htmlspecialchars($livro['nome']);
        $autor = htmlspecialchars($livro['autor']);
        $editora = htmlspecialchars($livro['editora']);
        $capa = htmlspecialchars($livro['capa']);
        $numeroPaginas = htmlspecialchars($livro['numeroDePaginas']);

        // Armazena as informações de leitura do usuário
        $paginasLidas = htmlspecialchars($acompanhamento['numeroDePaginasConcluidas']);
        $statusLivro = htmlspecialchars($acompanhamento['statusLivro']);

        // Recupera a avaliação do livro e converte o valor para inteiro
        $estrelas = (int) $livro['avaliacaoEstrelas'];

        // Armazena o ID do livro para utilizá-lo nos links da página
        $id = $livro['id'];

    } else {
        // Exibe uma mensagem caso nenhum livro seja encontrado com o ID informado
        echo "Livro não encontrado.";
        exit; // Interrompe a execução da página
    }
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <!-- Define a codificação de caracteres da página -->
    <meta charset="UTF-8">

    <!-- Configura a página para se adaptar a diferentes tamanhos de tela -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Define o título da página com o nome do livro -->
    <title><?php echo $titulo; ?></title>

    <!-- Importa o arquivo CSS responsável pela aparência da página -->
    <link rel="stylesheet" href="styleDadosLivro.css">
</head>

<body>

    <!-- Agrupa a capa e as informações do livro -->
    <div id="dados">

        <!-- Exibe a imagem da capa do livro -->
        <div id="capaLivro">
            <img src="<?php echo $capa; ?>" alt="Capa de <?php echo $titulo; ?>">
        </div>

        <!-- Apresenta as informações gerais e de acompanhamento do livro -->
        <div id="informacoes">
            <h2><?php echo $titulo; ?></h2>
            <p><strong>Autor: </strong> <?php echo $autor; ?></p>
            <p><strong>Editora: </strong> <?php echo $editora; ?></p>
            <p><strong>Número de páginas: </strong> <?php echo $numeroPaginas; ?></p>
            <p><strong>Número de páginas concluídas: </strong> <?php echo $paginasLidas; ?></p>
            <p><strong>Status: </strong> <?php echo $statusLivro; ?></p>

            <!-- Exibe a avaliação do livro em estrelas -->
            <div id="avaliacao">
                <p><strong>Avaliação:</strong></p>
                <div class="estrelas">
                    <?php
                        // Percorre as cinco estrelas para definir quais serão preenchidas
                        for ($i = 1; $i <= 5; $i++) {

                            // Verifica se a estrela faz parte da avaliação
                            if ($i <= $estrelas) {
                                echo '<span class="estrela selecionada">&#9733;</span>';
                            } else {
                                // Exibe a estrela sem preenchimento
                                echo '<span class="estrela">&#9733;</span>';
                            }
                        }
                    ?>
                </div>
            </div>

            <!-- Disponibiliza os links para voltar à biblioteca ou atualizar o livro -->
            <div id="acoes">
                <a href="minhaBiblioteca.php" class="botoes">Voltar</a>
                <a href="../Livros/atualizar.php?id=<?php echo $id; ?>" class="botoes">Atualizar livro</a>
            </div>
        </div>
    </div>

</body>

</html>
