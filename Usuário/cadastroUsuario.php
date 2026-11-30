<?php
    // Inicia a sessão para permitir armazenar e acessar informações do usuário durante a navegação.
    session_start();

    // Inclui o arquivo responsável pela conexão com o banco de dados.
    include ('../BD/conexao.php');

    // Verifica se o formulário de cadastro foi enviado.
    if (isset($_POST['cadastrar'])) {

        // Recupera os dados informados pelo usuário no formulário.
        $nome = $_POST['nome'];
        $usuario = $_POST['usuario'];
        $email = $_POST['email'];

        // Criptografa a senha antes de armazená-la no banco de dados.
        $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

        // Insere os dados do novo usuário na tabela usuario.
        $sql = "INSERT INTO usuario (nome, nomeDeUsuario, email, senha) 
                VALUES ('$nome', '$usuario', '$email', '$senha')";

        // Executa o comando SQL e verifica se o cadastro foi realizado com sucesso.
        if ($conexao->query($sql)) {

            // Armazena na sessão o ID gerado pelo banco para o novo usuário.
            $_SESSION['idUsuario'] = $conexao->insert_id;

            // Armazena o nome do usuário na sessão para utilizá-lo durante a navegação.
            $_SESSION['nomeUsuario'] = $nome;

            // Redireciona o usuário para a página inicial após concluir o cadastro.
            header("Location: ../inicio.php"); 
            exit;
        } else {
            // Exibe a mensagem de erro retornada pelo banco de dados caso o cadastro falhe.
            echo "Erro de cadastro: " . $conexao->error;
        }
    }
?>
