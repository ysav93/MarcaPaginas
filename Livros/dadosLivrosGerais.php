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

    // Consulta os dados do livro e calcula a média das avaliações feitas pelos usuários
    // A subconsulta AVG() considera todas as avaliações registradas para aquele livro
    $sql = "SELECT 
                *, (SELECT 
                        AVG(avaliacaoEstrelas)
                    FROM 
                        usuario_acompanha_livro
                    WHERE 
                        livro_id = livro.id) AS media
            FROM 
                livro
            WHERE 
                id = $id";

    // Executa a consulta no banco de dados
    $resultado = mysqli_query($conexao, $sql);

    // Verifica se a consulta encontrou algum livro
    if (mysqli_num_rows($resultado) > 0) {

        // Recupera os dados do livro encontrado em formato associativo
        $livro = mysqli_fetch_assoc($resultado);

        // Armazena os dados do livro, utilizando htmlspecialchars() para evitar
        // que caracteres especiais sejam interpretados como código HTML
        $titulo = htmlspecialchars($livro['nome']);
        $autor = htmlspecialchars($livro['autor']);
        $editora = htmlspecialchars($livro['editora']);
        $capa = htmlspecialchars($livro['capa']);
        $numeroPaginas = htmlspecialchars($livro['numeroDePaginas']);

        // Armazena o ID do livro para utilizá-lo nos links da página
        $id = $livro['id'];

        // Verifica se existe uma média de avaliações cadastrada para o livro
        if ($livro['media'] !== NULL) {
            // Converte a média para um número decimal
            $estrelas = (float) $livro['media'];
        } else {
            // Define a avaliação como zero caso nenhum usuário tenha avaliado o livro
            $estrelas = 0;
        }

    } else {
        // Exibe uma mensagem caso nenhum livro seja encontrado com o ID informado
        echo "Livro não encontrado.";
        exit; // Interrompe a execução da página
    }
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">

    <!-- Configura a página para se adaptar a diferentes tamanhos de tela -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Define o título da página utilizando o nome do livro -->
    <title><?php echo $titulo; ?></title>

    <!-- Importa o arquivo CSS responsável pela aparência da página -->
    <link rel="stylesheet" href="../Biblioteca/styleDadosLivro.css">
</head>

<body>
    
    <!-- Agrupa a capa e as informações do livro -->
    <div id="dados">

        <!-- Exibe a imagem da capa do livro -->
        <div id="capaLivro">
            <img src="<?php echo $capa; ?>" alt="Capa de <?php echo $titulo; ?>">
        </div>

        <!-- Apresenta as informações principais do livro -->
        <div id="informacoes">
            <h2><?php echo $titulo; ?></h2>
            <p><strong>Autor: </strong> <?php echo $autor; ?></p>
            <p><strong>Editora: </strong> <?php echo $editora; ?></p>
            <p><strong>Número de páginas: </strong> <?php echo $numeroPaginas; ?></p>

            <!-- Exibe a avaliação média do livro em estrelas -->
            <div id="avaliacao">
                <p><strong>Avaliação:</strong></p>
                <div class="estrelas">
                    <?php
                        // Percorre as cinco estrelas para definir quais serão preenchidas
                        for ($i = 1; $i <= 5; $i++) {

                            // Verifica se a estrela deve ficar completamente preenchida
                            if ($i <= floor($estrelas)) {
                                echo '<span class="estrela selecionada">&#9733;</span>';

                            // Verifica se a estrela deve ficar parcialmente preenchida
                            } else if ($i - 0.5 <= $estrelas) {
                                echo '<span class="estrela metade">&#9733;</span>';

                            // Exibe a estrela sem preenchimento caso não faça parte da avaliação
                            } else {
                                echo '<span class="estrela">&#9733;</span>';
                            }
                        }
                    ?>
                </div>
            </div>

            <!-- Disponibiliza os links para voltar à página inicial ou atualizar o livro -->
            <div id="acoes">
                <a href="../inicio.php" class="botoes">Voltar ao inicio</a>
                <a href="../Livros/atualizar.php?id=<?php echo $id; ?>" class="botoes">Atualizar livro</a>
            </div>
        </div>
    </div>

    <!-- Importa o JavaScript do Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Funções responsáveis por redirecionar o usuário para as páginas do sistema

        function queroLer() {
            window.location.href = "Status da Leitura/queroLer.php";
        }

        function lidos() {
            window.location.href = "Status da Leitura/lidos.php";
        }

        function lendo() {
            window.location.href = "Status da Leitura/lendo.php";
        }

        function cadastrar() {
            window.location.href = "Livros/telaCadastro.php";
        }

        function atualizar() {
            window.location.href = "Livros/atualizar.php";
        }
    </script>
</body>

</html>
