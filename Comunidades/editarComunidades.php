


<?php
session_start();
include("../BD/conexao.php");

// Verifica se o usuário está logado.
if (!isset($_SESSION['idUsuario'])) {
    header("Location: ../usuarios/login.php");
    exit;
}

$idUsuario = (int) $_SESSION['idUsuario'];

// Recupera o ID da comunidade pela URL ou formulário.
$idComunidade = 0;

if (isset($_GET['id'])) {
    $idComunidade = (int) $_GET['id'];

} elseif (isset($_POST['idComunidade'])) {
    $idComunidade = (int) $_POST['idComunidade'];
}

// Busca a comunidade somente se ela pertence ao usuário.
$sqlComunidade = "SELECT *
FROM Comunidade
WHERE id = $idComunidade
AND usuario_id = $idUsuario";

$resultadoComunidade = mysqli_query(
    $conexao,
    $sqlComunidade
);

// Se não encontrar, o usuário não pode editar.
if (!$resultadoComunidade ||
    mysqli_num_rows($resultadoComunidade) == 0) {

    echo "<script>
        alert('Você não tem permissão para editar esta comunidade.');
        window.location.href = 'comunidades.php';
    </script>";
    exit;
}

// Guarda os dados atuais.
$comunidade = mysqli_fetch_assoc($resultadoComunidade);

if (isset($_POST['editar'])) {

    // Recebe os novos dados.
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

    // Verifica se os campos obrigatórios foram preenchidos.
    if (empty($nome) || empty($descricao)) {

        echo "<script>
            alert('Preencha o nome e a descrição.');
        </script>";

    } else {

        // Atualiza os dados da comunidade do usuário.
        $sqlEditar = "UPDATE Comunidade

        SET nome = '$nome',
            descricao = '$descricao',
            imagemRepresentativa = '$imagem'

        WHERE id = $idComunidade
        AND usuario_id = $idUsuario";

        if (mysqli_query($conexao, $sqlEditar)) {

            // Retorna para a comunidade editada.
            header("Location: comunidades.php?id=$idComunidade");
            exit;

        } else {

            echo "<script>
                alert('Não foi possível editar a comunidade.');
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

    <title>Editar Comunidade</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="styleFormularioComunidades.css">
</head>

<body>

    <div id="cabecalhoCadastro">
        <h1 id="titulo">Editar Comunidade</h1>
    </div>

    <div class="container">

        <form id="formulario"
              method="POST"
              action="editarComunidade.php">

            <!-- Envia o ID da comunidade que será editada. -->
            <input type="hidden"
                   name="idComunidade"
                   value="<?php echo $idComunidade; ?>">

            <p>Modifique as informações da sua comunidade.</p>

            <div class="mb-3">
                <label for="nome" class="form-label">
                    Nome da comunidade
                </label>

                <input type="text"
                       name="nome"
                       id="nome"
                       class="form-control"
                       maxlength="100"
                       value="<?php echo htmlspecialchars($comunidade['nome']); ?>"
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
                          required><?php echo htmlspecialchars($comunidade['descricao']); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="imagem" class="form-label">
                    Link da imagem
                </label>

                <input type="url"
                       name="imagem"
                       id="imagem"
                       class="form-control"
                       value="<?php echo htmlspecialchars($comunidade['imagemRepresentativa'] ?? ''); ?>">
            </div>

            <div id="botaoCadastrar">

                <button type="submit"
                        name="editar"
                        class="botoes">
                    Salvar alterações
                </button>

                <a href="comunidades.php?id=<?php echo $idComunidade; ?>"
                   class="botoes">
                    Cancelar
                </a>

            </div>

        </form>

    </div>

</body>
</html>


    </div>


</body>
</html>
