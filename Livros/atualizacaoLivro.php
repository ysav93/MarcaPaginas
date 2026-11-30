<?php
    // Inicia a sessão para permitir o acesso aos dados do usuário logado.
    session_start();

    // Inclui o arquivo responsável pela conexão com o banco de dados.
    include ('../BD/conexao.php');

    // Verifica se existe um usuário autenticado antes de permitir a atualização do livro.
    if (!isset($_SESSION['idUsuario'])) {
        echo "<script>
                alert('Faça o login primeiro');
                window.location.href = '../Usuário/login.php';
              </script>";
        exit;
    }

    // Recupera o ID do usuário logado e converte seu valor para inteiro.
    $usuarioId = (int) $_SESSION['idUsuario'];

    // Verifica se o ID do livro foi enviado pela URL.
    if (isset($_GET['id'])) {
        $id = (int) $_GET['id'];

        // Busca os dados do livro, verificando se ele pertence ao usuário logado.
        $sql = "SELECT * FROM livro WHERE id = $id AND usuario_id = $usuarioId";

        // Executa a consulta e recupera os dados do livro encontrado.
        $resultado = $conexao->query($sql);
        $livro = $resultado->fetch_assoc();
    }

    // Verifica se o formulário de atualização foi enviado.
    if (isset($_POST['atualizar'])) {

        // Recupera novamente o ID do usuário logado.
        $usuarioId = (int) $_SESSION['idUsuario'];

        // Recupera os novos dados do livro informados no formulário.
        $nome = $_POST['tituloLivro'];
        $autor = $_POST['autor'];
        $editora = $_POST['editora'];
        $numeroPaginas = (int) $_POST['paginas'];
        $paginasLidas = (int) $_POST['paginasLidas'];
        $statusLivro = $_POST['estadoLivro'];

        // Recupera a avaliação enviada pelo formulário; caso ela não exista, atribui zero.
        $estrelas = isset($_POST['avaliacao']) ? (int) $_POST['avaliacao'] : 0;

        // Recupera o endereço da imagem da capa informado pelo usuário.
        $capa = $_POST['urlCapa'];

        // Obtém a data e a hora atuais no fuso UTC para registrar a última atualização do acompanhamento.
        $dataHora = (new DateTimeImmutable('now', new DateTimeZone('UTC')))->format('Y-m-d H:i:s');

        // Atualiza as informações gerais do livro na tabela livro, identificando-o pelo ID e pelo usuário responsável.
        $sqlLivro = "UPDATE livro SET
                         nome = '$nome',
                         autor = '$autor',
                         editora = '$editora',
                         capa = '$capa',
                         numeroDePaginas = '$numeroPaginas'
                     WHERE 
                         id = $id AND usuario_id = $usuarioId";

        // Atualiza as informações de acompanhamento do livro na tabela de relacionamento entre usuários e livros.
        $sqlAcompanhamento = "UPDATE usuario_acompanha_livro SET
                                  statusLivro = '$statusLivro',
                                  numeroDePaginasConcluidas = '$paginasLidas',
                                  dataHoraAtualizacao = '$dataHora',
                                  avaliacaoEstrelas = '$estrelas'
                              WHERE 
                                  livro_id = $id AND usuario_id = $usuarioId";

        // Executa as duas atualizações e verifica se ambas foram realizadas com sucesso.
        if ($conexao->query($sqlLivro) && $conexao->query($sqlAcompanhamento)) {

            // Redireciona o usuário para sua biblioteca após salvar as alterações.
            header("Location: ../Biblioteca/minhaBiblioteca.php");
            exit;
        } else {
            // Exibe a mensagem de erro retornada pelo banco de dados caso alguma atualização falhe.
            echo "Erro de atualização: " . $conexao->error;
        }
    }
?>
