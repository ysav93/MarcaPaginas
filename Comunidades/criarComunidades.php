<?php
session_start();
include("../BD/conexao.php");

// Somente usuários logados podem criar comunidades.
if (!isset($_SESSION['idUsuario'])) {
    header("Location: ../usuarios/login.php");
    exit;
}

$idUsuario = (int) $_SESSION['idUsuario'];

if (isset($_POST['criar'])) {

    // Recebe e trata os dados do formulário.
    $nome = mysqli_real_escape_string(
        $conexao,
        trim($_POST['nome'])
    );

    $descricao = mysqli_real_escape_string(
        $conexao,
        trim($_POST['descricao'])
    );

    $imagem = mysqli_real_escape_string(
        $conexao,
        trim($_POST['imagem'])
    );

    // Verifica os campos obrigatórios.
    if (empty($nome) || empty($descricao)) {

        echo "<script>
            alert('Preencha o nome e a descrição da comunidade.');
        </script>";

    } else {

        // Cadastra a comunidade como pública.
        $sqlCriar = "INSERT INTO Comunidade
        (nome, descricao, imagemRepresentativa, conviteGeral,
         mensagens, usuario_id)

        VALUES
        ('$nome', '$descricao', '$imagem',
         1, '[]', $idUsuario)";

        if (mysqli_query($conexao, $sqlCriar)) {

            // Recupera o ID da comunidade cadastrada.
            $idComunidade = mysqli_insert_id($conexao);

            // Adiciona o criador como participante.
            $sqlParticipante = "INSERT INTO usuario_entra_comunidade
            (usuario_id, comunidade_id)

            VALUES
            ($idUsuario, $idComunidade)";

            if (mysqli_query($conexao, $sqlParticipante)) {

                // Abre a comunidade recém-criada.
                header("Location: comunidades.php?id=$idComunidade");
                exit;

            } else {

                echo "<script>
                    alert('A comunidade foi criada, mas não foi possível adicionar você como participante.');
                </script>";
            }

        } else {

            echo "<script>
                alert('Não foi possível criar a comunidade.');
            </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Criar Comunidade</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="styleFormularioComunidades.css">
</head>

<body>

    <div id="cabecalhoCadastro">
        <h1 id="titulo">Criar Comunidade</h1>
    </div>

    <div class="container">

        <form id="formulario"
              method="POST"
              action="criarComunidades.php">

            <p>
                Crie uma comunidade pública para reunir pessoas
                que gostam de ler e compartilhar opiniões.
            </p>

            <div class="mb-3">
                <label for="nome" class="form-label">
                    Nome da comunidade
                </label>

                <input type="text"
                       name="nome"
                       id="nome"
                       class="form-control"
                       maxlength="100"
                       required>
            </div>

            <div class="mb-3">
                <label for="descricao" class="form-label">
                    Descrição
                </label>

                <textarea name="descricao"
                          id="descricao"
                          class="form-control"
                          rows="4"
                          required></textarea>
            </div>

            <div class="mb-3">
                <label for="imagem" class="form-label">
                    Link da imagem (opcional)
                </label>

                <input type="url"
                       name="imagem"
                       id="imagem"
                       class="form-control"
                       placeholder="https://...">
            </div>

            <div id="botaoCadastrar">

                <button type="submit"
                        name="criar"
                        class="botoes">
                    Criar comunidade
                </button>

                <a href="comunidades.php"
                   class="botoes">
                    Voltar
                </a>

            </div>

        </form>

    </div>

</body>
</html>



 
