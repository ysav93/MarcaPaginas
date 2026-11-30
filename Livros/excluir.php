<?php
    // Inicia a sessão para permitir o acesso às informações do usuário logado
    session_start();

    // Inclui o arquivo responsável pela conexão com o banco de dados
    include('../BD/conexao.php');

    // Verifica se existe um usuário logado antes de permitir a exclusão do livro
    if (!isset($_SESSION['idUsuario'])) {
        echo "<script>
                alert('Faça o login primeiro');
                window.location.href = '../Usuário/login.php';
              </script>";
        exit; // Interrompe a execução caso o usuário não esteja logado
    }

    // Verifica se o ID do livro foi enviado pela URL através do método GET
    if (isset($_GET['id'])) {

        // Recupera o ID do livro e o ID do usuário logado
        $livroId = (int) $_GET['id'];
        $usuarioId = (int) $_SESSION['idUsuario'];

        // Executa o comando SQL para excluir o livro com o ID informado
        $sql = "DELETE FROM livro WHERE id = $livroId";
    
        // Verifica se a consulta foi executada corretamente
        if (mysqli_query($conexao, $sql)) {

            // Redireciona o usuário para sua biblioteca após a exclusão
            header("Location: ../Biblioteca/minhaBiblioteca.php");
            exit;

        } else {
            // Exibe uma mensagem caso ocorra algum erro durante a exclusão
            echo "Erro ao excluir o livro: " . mysqli_error($conexao);
        }

    } else {
        // Caso nenhum ID seja informado na URL, retorna para a biblioteca
        header("Location: ../Biblioteca/minhaBiblioteca.php");
        exit;
    }

    // Encerra a conexão com o banco de dados
    mysqli_close($conexao);
?>
