<?php
    // Inclui o arquivo responsável por processar o cadastro do usuário e inserir seus dados no banco de dados.
    include ('cadastroUsuario.php');
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <!-- Define a codificação de caracteres e a adaptação da página para diferentes tamanhos de tela. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastrar Usuário</title>

    <!-- Importa as fontes utilizadas no projeto. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Isometra&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Isometra&display=swap" rel="stylesheet">

    <!-- Importa o Bootstrap para utilizar seus recursos de estilização. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Inclui o arquivo CSS responsável pela aparência da página de cadastro. -->
    <link rel="stylesheet" href="styleCadUser.css">
    
</head>

<body>

    <!-- Cabeçalho que identifica a página de cadastro. -->
    <div id="cabecalhoCadastro">
        <h3 id="titulo">Cadastrar Usuario</h3>
    </div>

    <!-- Formulário responsável por coletar os dados necessários para cadastrar um novo usuário. -->
    <form id="formulario" method="POST">

        <div class="mb-4">
            <label for="nomeUsuario" class="form-label">
                Nome:
            </label>

            <!-- Campo para informar o nome completo do usuário. -->
            <input type="text" class="form-control" id="nomeUsuario" name="nome" placeholder="Digite o nome do usuario" required>
        </div>

        <div class="mb-4">
            <label for="nomeUser" class="form-label">
                Nome de Usuario:
            </label>

            <!-- Campo para informar o nome de usuário utilizado na plataforma. -->
            <input type="text" class="form-control" id="nomeUser" name="usuario" placeholder="Digite o nome do usuario" required>
        </div>

        <div class="mb-4">
            <label for="emailUsuario" class="form-label">
                Email do usuario:
            </label>

            <!-- Campo para informar o endereço de e-mail do usuário. -->
            <input type="email" class="form-control" id="emailUsuario" name="email" placeholder="Digite seu email" required>
        </div>

        <div class="mb-3">
            <label for="senha" class="form-label">Senha</label>

            <!-- Campo para informar a senha, ocultando os caracteres digitados. -->
            <input type="password" class="form-control" id="senha" name="senha" placeholder="Digite sua senha" required>
        </div>

        <!-- Botão que envia os dados preenchidos para o processamento do cadastro. -->
        <div id="botaoCadastrar">
            <button type="submit" name="cadastrar" class="botoes">
                Cadastrar
            </button>
        </div>

    </form>

    <!-- Importa o JavaScript do Bootstrap para habilitar seus componentes interativos. -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
