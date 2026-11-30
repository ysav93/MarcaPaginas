<?php
    // Inicia a sessão para permitir armazenar e acessar informações do usuário durante a navegação.
    session_start();

    // Inclui o arquivo responsável pela conexão com o banco de dados.
    include ('../BD/conexao.php');

    // Verifica se o formulário de login foi enviado.
    if (isset($_POST['entrar'])) {

        // Recupera o e-mail e a senha informados pelo usuário.
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        // Busca no banco o ID, o nome e a senha criptografada do usuário que possui o e-mail informado.
        $sql = "SELECT id, nome, senha FROM usuario WHERE email = '$email'";

        // Executa a consulta e recupera os dados do usuário encontrado.
        $resultado = $conexao->query($sql);
        $usuario = $resultado->fetch_assoc();

        // Verifica se o usuário existe e se a senha digitada corresponde à senha armazenada no banco.
        if ($usuario && password_verify($senha, $usuario['senha'])) {

            // Armazena o ID e o nome do usuário na sessão para manter seu acesso durante a navegação.
            $_SESSION['idUsuario'] = $usuario['id'];
            $_SESSION['nomeUsuario'] = $usuario['nome'];

            // Redireciona o usuário para a página inicial após realizar o login.
            header("Location: ../inicio.php");
            exit;
        } else {
            // Exibe uma mensagem caso o e-mail não esteja cadastrado ou a senha esteja incorreta.
            echo "<script>alert('Email ou senha incorretos!');</script>";
        }
    }
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <!-- Define a codificação de caracteres e a adaptação da página para diferentes tamanhos de tela. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tela de Login</title>

    <!-- Importa a fonte utilizada no título da página. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Isometra&display=swap" rel="stylesheet">

    <!-- Importa o Bootstrap para utilizar seus recursos de estilização. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Organiza os elementos da página no centro da tela. */
        body {
            background-color: #fff8e7;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 20px;
        }

        /* Define a aparência do quadro que contém o formulário de login. */
        #quadrado {
            background-color: white;
            border: 2px solid #99182a;
            border-radius: 15px;
            padding: 30px;
            width: 350px;
            max-width: 100%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        /* Define a aparência do botão de login. */
        #entrar {
            background-color: #99182a;
            border-color: #99182a;
            width: 100%;
        }

        /* Altera a cor do botão quando o usuário passa o mouse sobre ele. */
        #entrar:hover {
            background-color: #751020;
            border-color: #751020;
        }

        /* Define a fonte e a cor do título. */
        #titulo {
            font-family: "Isometra", serif;
            color: #751020;
        }
    </style>
</head>

<body>

    <!-- Quadro que reúne o título e o formulário de login. -->
    <div id="quadrado">
        <h3 class="text-center mb-4" id="titulo">MarcaPáginas</h3>

        <!-- Formulário que envia o e-mail e a senha pelo método POST para validação no PHP. -->
        <form method="post">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>

                <!-- Campo para informar o e-mail utilizado no cadastro. -->
                <input type="email" class="form-control" id="email" name="email" placeholder="Digite seu email"
                    required>
            </div>

            <div class="mb-3">
                <label for="senha" class="form-label">Senha</label>

                <!-- Campo para informar a senha, ocultando os caracteres digitados. -->
                <input type="password" class="form-control" id="senha" name="senha" placeholder="Digite sua senha"
                    required>
            </div>

            <!-- Botão responsável por enviar os dados para a verificação do login. -->
            <button type="submit" name="entrar" class="btn btn-primary" id="entrar">
                Entrar
            </button>
        </form>

    </div>
    <br>

    <!-- Link que direciona o usuário para a página de cadastro de uma nova conta. -->
    <li class="nav-item">
        <a class="nav-link" href="cadastrarUsuario.php" style="color: #751020;">Cadastrar usuario</a>
    </li>

    <!-- Importa o JavaScript do Bootstrap para habilitar seus componentes interativos. -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
