
<?php
    // Inicia a sessão para permitir o acesso aos dados do usuário logado.
    session_start();

    // Inclui o arquivo responsável pela conexão com o banco de dados.
    include ('../BD/conexao.php');

    // Verifica se existe um usuário autenticado antes de permitir a atualização dos dados.
    if (!isset($_SESSION['idUsuario'])) {
        echo "<script>
                alert('Faça o login primeiro');
                window.location.href = 'login.php';
              </script>";
        exit;
    }

    // Recupera o ID do usuário logado e converte seu valor para inteiro.
    $usuarioId = (int) $_SESSION['idUsuario'];

    // Busca todos os dados do usuário que está conectado.
    $sql = "SELECT * FROM usuario WHERE id = $usuarioId";

    // Executa a consulta e recupera os dados encontrados em formato associativo.
    $resultado = $conexao->query($sql);
    $usuario = $resultado->fetch_assoc();

    // Verifica se o formulário de atualização foi enviado.
    if (isset($_POST['atualizar'])) {

        // Recupera os novos dados informados pelo usuário no formulário.
        $nome = $_POST['tituloLivro'];
        $user = $_POST['usuario'];
        $email = $_POST['email'];

        // Criptografa a senha antes de armazená-la no banco de dados.
        $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
        
        // Atualiza as informações do usuário no banco de dados, utilizando seu ID para identificar o registro.
        $sql = "UPDATE usuario SET
                    nome = '$nome',
                    nomeDeUsuario = '$user',
                    email = '$email',
                    senha = '$senha'
                WHERE id = $usuarioId";

        // Executa a atualização e verifica se ela foi realizada com sucesso.
        if ($conexao->query($sql)) {

            // Redireciona o usuário para a página de seus dados após a atualização.
            header("Location: ../Usuario/dadosUsuario.php");
            exit;
        } else {
            // Exibe a mensagem de erro retornada pelo banco de dados caso a atualização falhe.
            echo "Erro de atualização: " . $conexao->error;
        }
    }
?>
