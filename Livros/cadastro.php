<?php
    // Inicia a sessão para permitir o acesso às informações do usuário logado
    session_start();

    // Inclui o arquivo responsável pela conexão com o banco de dados
    include ('../BD/conexao.php');

    // Verifica se existe um usuário logado antes de permitir o cadastro do livro
    if (!isset($_SESSION['idUsuario'])) {
        echo "<script>
                alert('Faça o login primeiro');
                window.location.href = '../Usuário/login.php';
              </script>";
        exit; // Interrompe a execução caso o usuário não esteja logado
    }

    // Verifica se o formulário foi enviado pelo botão com o nome "cadastrar"
    if (isset($_POST['cadastrar'])) {

        // Recupera o ID do usuário que está logado
        $usuarioId = (int) $_SESSION['idUsuario'];

        // Recupera os dados do livro enviados pelo formulário
        $nome = $_POST['tituloLivro'];
        $autor = $_POST['autor'];
        $editora = $_POST['editora'];
        $numeroPaginas = (int) $_POST['paginas'];
        $capa = $_POST['urlCapa'];

        // Obtém a data e o horário atuais no fuso UTC
        $dataHora = (new DateTimeImmutable('now', new DateTimeZone('UTC')))->format('Y-m-d H:i:s');

        // Insere as informações do novo livro na tabela 'livro',
        // relacionando-o ao usuário que realizou o cadastro
        $sqlLivro = "INSERT INTO livro (nome, autor, editora, capa, numeroDePaginas, usuario_id) 
                VALUES ('$nome', '$autor', '$editora', '$capa', $numeroPaginas, $usuarioId)";

        // Executa o comando SQL e verifica se o livro foi cadastrado
        if ($conexao->query($sqlLivro)) {

            // Recupera o ID gerado automaticamente para o livro recém-cadastrado
            $livroId = $conexao->insert_id;

            // Cria um registro na tabela de relacionamento,
            // indicando que o usuário acompanha esse livro
            // O livro começa com zero páginas lidas e status "Indefinido"
            $sqlAtualizacao = "INSERT INTO usuario_acompanha_livro (livro_id, usuario_id, numeroDePaginasConcluidas, statusLivro, dataHoraAtualizacao) 
                               VALUES ('$livroId', '$usuarioId', 0, 'Indefinido', '$dataHora')";

            // Executa a inserção do relacionamento entre o usuário e o livro
            if ($conexao->query($sqlAtualizacao)) {

                // Redireciona para a biblioteca do usuário após concluir o cadastro
                header("Location: ../Biblioteca/minhaBiblioteca.php");
                exit;
            }

        } else {
            // Exibe a mensagem de erro caso a inserção do livro não seja realizada
            echo "Erro de cadastro: " . $conexao->error;
        }

    }
?>
