<?php
    // Inicia a sessão para permitir o acesso aos dados do usuário logado.
    session_start();

    // Inclui o arquivo responsável pela conexão com o banco de dados.
    include('../BD/conexao.php');

    // Verifica se existe um usuário autenticado antes de permitir o acesso ao perfil.
    if (!isset($_SESSION['idUsuario'])) {
        echo "<script>
                alert('Faça o login primeiro');
                window.location.href = '../Usuário/login.php';
              </script>";
        exit;
    } else {
        // Recupera o ID do usuário que está conectado.
        $usuarioId = $_SESSION['idUsuario'];
    }

    // Busca os dados do usuário no banco utilizando seu ID.
    $sql = "SELECT * FROM usuario WHERE id = $usuarioId";

    // Executa a consulta e armazena os registros encontrados.
    $resultado = mysqli_query($conexao, $sql);

    // Verifica se a consulta encontrou o usuário.
    if (mysqli_num_rows($resultado) > 0) {

        // Recupera os dados do usuário em formato associativo.
        $usuario = mysqli_fetch_assoc($resultado);

        // Armazena os dados pessoais em variáveis, utilizando htmlspecialchars para evitar que caracteres especiais sejam interpretados como HTML.
        $nome = htmlspecialchars($usuario['nome']);
        $nomeUsuario = htmlspecialchars($usuario['nomeDeUsuario']);
        $email = htmlspecialchars($usuario['email']);

        // Consulta a quantidade de livros acompanhados pelo usuário em cada categoria.
        $sql = "SELECT 
                    statusLivro, COUNT(livro_id) AS total
                FROM 
                    usuario_acompanha_livro
                WHERE 
                    usuario_id = $usuarioId
                GROUP BY 
                    statusLivro";

        // Executa a consulta e recupera as quantidades agrupadas por status de leitura.
        $resultado = mysqli_query($conexao, $sql);

        // Inicializa as quantidades de livros de cada categoria com zero.
        $lidos = $lendo = $queroLer = 0;

        // Percorre os resultados e identifica a quantidade correspondente a cada status.
        while ($quantidade = mysqli_fetch_assoc($resultado)) {
            if ($quantidade['statusLivro'] == 'lido') {
                $lidos = $quantidade['total'];
            } else if ($quantidade['statusLivro'] == 'lendo') {
                $lendo = $quantidade['total'];
            } else if ($quantidade['statusLivro'] == 'queroLer') {
                $queroLer = $quantidade['total'];
            }
        }

        // Soma as quantidades das três categorias para obter o total de livros do usuário.
        $total = $queroLer + $lendo + $lidos;

    } else {
        // Informa quando não existe um usuário com o ID armazenado na sessão.
        echo "Usuário não encontrado.";
        exit;
    }
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <!-- Define a codificação de caracteres e a adaptação da página para diferentes tamanhos de tela. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Minha área</title>
    
    <!-- Importa as fontes utilizadas no projeto. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Isometra&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Isometra&display=swap" rel="stylesheet">

    <!-- Importa o Bootstrap e o arquivo CSS responsável pela aparência da página. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styleDadosUsuario.css">
</head>
<body>

    <!-- Barra de navegação com os links para as principais páginas da plataforma. -->
    <nav class="navbar navbar-expand-lg fixed-top" id="contorno">
        <div class="container-fluid">
            <a class="navbar-brand" href="#" id="nome">MarcaPaginas</a>

            <!-- Botão que permite expandir ou recolher o menu de navegação em telas menores. -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Abrir menu">

                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Links de acesso às páginas principais do sistema. -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="../inicio.php">Início</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../Comunidades/comunidades.php">Comunidades</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../Grupos/grupos.php">Grupos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../Biblioteca/minhaBiblioteca.php">Minha biblioteca</a>
                    </li>
                    <!-- Indica que a página atual corresponde à área do perfil. -->
                    <li class="nav-item active">
                        <a class="nav-link" href="dadosUsuario.php">Meu perfil</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Área destinada à apresentação das informações pessoais e estatísticas de leitura do usuário. -->
    <div id="dados">
        <div id="informacoes">
            <h2><?php echo $nomeUsuario; ?></h2>
            <p><strong>Nome: </strong> <?php echo $nome; ?></p>
            <p><strong>E-mail: </strong> <?php echo $email; ?></p>
            <p><strong>Número de livros lidos: </strong> <?php echo $lidos; ?></p>
            <p><strong>Quantidade de livros em espera: </strong> <?php echo $queroLer; ?></p>
            <p><strong>Livros que estou lendo: </strong> <?php echo $lendo; ?></p>
            <p><strong>Todos os meus livros: </strong> <?php echo $total; ?></p>
            
        </div>

        <!-- Reúne as ações disponíveis para o gerenciamento da conta. -->
        <div id="acoes">
                <a href="minhaBiblioteca.php" class="botoes" 
                    onclick="return confirm('Tem certeza que deseja excluir esta conta?');">
                    Apagar conta
                </a>

                <!-- Encaminha o usuário para o formulário de atualização do perfil, enviando seu ID pela URL. -->
                <a href="atualizar.php?id=<?php echo $usuarioId; ?>" class="botoes">Atualizar perfil</a>
        </div>
    </div>

    <!-- Importa o JavaScript do Bootstrap para habilitar os componentes interativos da navegação. -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Funções responsáveis por redirecionar o usuário para outras páginas da biblioteca e do cadastro de livros.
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
