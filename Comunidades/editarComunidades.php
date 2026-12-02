
<?php
session_start();

// Verifica se o usuário está logado.
if (!isset($_SESSION['idUsuario'])) {
    header("Location: ../Usuários/login.php");
    exit();
}

include("../BD/conexao.php");

$idUsuario = (int) $_SESSION['idUsuario'];
$idComunidade = (int) ($_GET['id'] ?? 0);

$mensagem = "";

// Busca a comunidade e verifica se pertence ao usuário.
$sql = "SELECT nome, descricao
        FROM Comunidade
        WHERE id = ?
        AND usuario_id = ?";

$stmt = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $idComunidade,
    $idUsuario
);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$comunidade = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

// Impede a edição de uma comunidade que não pertence ao usuário.
if (!$comunidade) {
    header("Location: comunidades.php");
    exit();
}

// Verifica se o formulário foi enviado.
if (isset($_POST['editar'])) {

    $nome = trim($_POST['nome'] ?? "");
    $descricao = trim($_POST['descricao'] ?? "");

    if ($nome === "" || $descricao === "") {

        $mensagem = "Preencha o nome e a descrição da comunidade.";

    } else {

        $imagem = null;
        $atualizarImagem = false;

        // Verifica se uma nova imagem foi enviada.
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['imagem']['error'] !== UPLOAD_ERR_OK) {

                $mensagem = "Erro ao enviar a imagem.";

            } else {

                $tipoImagem = mime_content_type($_FILES['imagem']['tmp_name']);

                if (!in_array($tipoImagem, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) {

                    $mensagem = "Envie uma imagem JPG, PNG, GIF ou WEBP.";

                } else {

                    $imagem = file_get_contents($_FILES['imagem']['tmp_name']);
                    $atualizarImagem = true;
                }
            }
        }

        if ($mensagem === "") {

            if ($atualizarImagem) {

                // Atualiza nome, descrição e imagem.
                $sql = "UPDATE Comunidade
                        SET nome = ?, descricao = ?, imagemRepresentativa = ?
                        WHERE id = ?
                        AND usuario_id = ?";

                $stmt = mysqli_prepare($conexao, $sql);

                $imagemVazia = null;

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssbii",
                    $nome,
                    $descricao,
                    $imagemVazia,
                    $idComunidade,
                    $idUsuario
                );

                mysqli_stmt_send_long_data($stmt, 2, $imagem);

            } else {

                // Atualiza somente nome e descrição.
                $sql = "UPDATE Comunidade
                        SET nome = ?, descricao = ?
                        WHERE id = ?
                        AND usuario_id = ?";

                $stmt = mysqli_prepare($conexao, $sql);

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssii",
                    $nome,
                    $descricao,
                    $idComunidade,
                    $idUsuario
                );
            }

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                header("Location: comunidades.php?comunidade=" . $idComunidade);
                exit();

            } else {

                $mensagem = "Não foi possível atualizar a comunidade.";
                mysqli_stmt_close($stmt);
            }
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

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="styleFormularioComunidades.css">

</head>

<body>

    <div class="container formulario-comunidade">

        <h1>Editar Comunidade</h1>

        <p>
            Altere as informações da sua comunidade.
        </p>

        <?php if ($mensagem !== ""): ?>

            <div class="alert alert-danger">
                <?php echo htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8'); ?>
            </div>

        <?php endif; ?>

        <form
            method="POST"
            action="editarComunidades.php?id=<?php echo $idComunidade; ?>"
            enctype="multipart/form-data"
        >

            <!-- Nome -->

            <div class="mb-3">

                <label for="nome" class="form-label">
                    Nome da comunidade
                </label>

                <input
                    type="text"
                    name="nome"
                    id="nome"
                    class="form-control"
                    maxlength="100"
                    value="<?php echo htmlspecialchars($_POST['nome'] ?? $comunidade['nome'], ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >

            </div>

            <!-- Descrição -->

            <div class="mb-3">

                <label for="descricao" class="form-label">
                    Descrição
                </label>

                <textarea
                    name="descricao"
                    id="descricao"
                    class="form-control"
                    rows="4"
                    required
                ><?php echo htmlspecialchars($_POST['descricao'] ?? $comunidade['descricao'], ENT_QUOTES, 'UTF-8'); ?></textarea>

            </div>

            <!-- Nova imagem -->

            <div class="mb-3">

                <label for="imagem" class="form-label">
                    Nova imagem da comunidade
                </label>

                <input
                    type="file"
                    name="imagem"
                    id="imagem"
                    class="form-control"
                    accept="image/jpeg,image/png,image/gif,image/webp"
                >

                <small class="form-text text-muted">
                    Se não enviar uma nova imagem, a imagem atual será mantida.
                </small>

            </div>

            <button
                type="submit"
                name="editar"
                class="btn botao-principal"
            >
                Salvar alterações
            </button>

            <a
                href="comunidades.php"
                class="btn botao-secundario"
            >
                Voltar
            </a>

        </form>

    </div>

</body>

</html>




