<?php
    // Inicia a sessão para permitir o acesso aos dados do usuário logado.
    session_start();

    // Inclui o arquivo responsável pela conexão com o banco de dados.
    include('../BD/conexao.php');

    // Verifica se existe um usuário autenticado antes de permitir a exclusão da conta.
    if (!isset($_SESSION['idUsuario'])) {
        echo "<script>
                alert('Faça o login primeiro');
                window.location.href = 'login.php';
              </script>";
        exit;
    }

    // Recupera o ID do usuário logado e converte seu valor para inteiro.
    $usuarioId = (int) $_SESSION['idUsuario'];

    // Exclui da tabela usuario o registro correspondente ao usuário autenticado.
    $sql = "DELETE FROM usuario WHERE id = $usuarioId";
    
    // Executa a exclusão e verifica se ela foi realizada com sucesso.
    if (mysqli_query($conexao, $sql)) {

        // Redireciona para a página inicial após a exclusão da conta.
        header("Location: ../index.php");
        exit;
    } else {
        // Exibe a mensagem de erro retornada pelo banco de dados caso a exclusão falhe.
        echo "Erro ao excluir a conta: " . mysqli_error($conexao);
    }
    
    // Encerra a conexão com o banco de dados.
    mysqli_close($conexao);
?>
