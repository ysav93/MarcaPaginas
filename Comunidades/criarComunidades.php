
<?php
session_start();

// Verifica se o usuário está logado.
if (!isset($_SESSION['idUsuario'])) {
    header("Location: ../Usuários/login.php");
    exit();
}

include("../BD/conexao.php");

$idUsuario = (int) $_SESSION['idUsuario'];

$mensagem = "";

// Verifica se o formulário foi enviado.
if (isset($_POST['criar'])) {

    $nome = trim($_POST['nome'] ?? "");
    $descricao = trim($_POST['descricao'] ?? "");

    // Verifica os campos obrigatórios.
    if ($nome === "" || $descricao === "") {

        $mensagem = "Preencha o nome e a descrição da comunidade.";

    } else {

        // Verifica se uma imagem foi enviada.
        $imagem = null;

        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['imagem']['error'] !== UPLOAD_ERR_OK) {

                $mensagem = "Erro ao enviar a imagem.";

            } else {

                $tipoImagem = mime_content_type($_FILES['imagem']['tmp_name']);

                // Aceita somente imagens.
                if (!in_array($tipoImagem, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) {

                    $mensagem = "Envie uma imagem JPG, PNG, GIF ou WEBP.";

                } else {

                    $imagem = file_get_contents($_FILES['imagem']['tmp_name']);
                }
            }
        }

        // Continua o cadastro se não houver erros.
        if ($mensagem === "") {

            // Inicia uma transação para cadastrar a comunidade
            // e seu criador como participante.
            mysqli_begin_transaction($conexao);

            try {

                // Cadastra a comunidade como pública.
                $sql = "INSERT INTO Comunidade
                        (nome, descricao, conviteGeral, imagemRepresentativa, mensagens, usuario_id)
                        VALUES (?, ?, 1, ?, '[]', ?)";

                $stmt = mysqli_prepare($conexao, $sql);

                $imagemVazia = null;

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssbi",
                    $nome,
                    $descricao,
                    $imagemVazia,
                    $idUsuario
                );

                if ($imagem !== null) {
                    mysqli_stmt_send_long_data($stmt, 2, $imagem);
                }

                mysqli_stmt_execute($stmt);

                $idComunidade = mysqli_insert_id($conexao);

                mysqli_stmt_close($stmt);

                // Adiciona o criador como participante.
                $sql = "INSERT INTO usuario_entra_comunidade
                        (comunidade_id, usuario_id)
                        VALUES (?, ?)";

                $stmt = mysqli_prepare($conexao, $sql);

                mysqli_stmt_bind_param(
                    $stmt,
                    "ii",
                    $idComunidade,
                    $idUsuario
                );

                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                // Confirma as operações.
                mysqli_commit($conexao);

                header("Location: comunidades.php?comunidade=" . $idComunidade);
                exit();

            } catch (mysqli_sql_exception $erro) {

                // Desfaz as operações se ocorrer algum erro.
                mysqli_rollback($conexao);

                $mensagem = "Não foi possível criar a comunidade.";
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

    <title>Criar Comunidade</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

  <link rel="stylesheet" href="styleFormularioComunidades.css">
</head>

<body>

    <div class="container formulario-comunidade">

        <h1>Criar Comunidade</h1>

        <p>
            Crie uma comunidade pública para reunir pessoas
            que gostam de ler e compartilhar opiniões.
        </p>

        <?php if ($mensagem !== ""): ?>

            <div class="alert alert-danger">
                <?php echo htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8'); ?>
            </div>

        <?php endif; ?>

        <form
            method="POST"
            action="criarComunidades.php"
            enctype="multipart/form-data"
        >

            <!-- Nome da comunidade -->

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
                    value="<?php echo htmlspecialchars($_POST['nome'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >

            </div>

            <!-- Descrição da comunidade -->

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
                ><?php echo htmlspecialchars($_POST['descricao'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>

            </div>

            <!-- Imagem da comunidade -->

            <div class="mb-3">

                <label for="imagem" class="form-label">
                    Imagem da comunidade
                </label>

                <input
                    type="file"
                    name="imagem"
                    id="imagem"
                    class="form-control"
                    accept="image/jpeg,image/png,image/gif,image/webp"
                >

            </div>

            <p>
                Esta comunidade será pública e poderá ser encontrada
                pelos outros usuários.
            </p>

            <!-- Botões -->

            <button
                type="submit"
                name="criar"
                class="btn botao-principal"
            >
                Criar comunidade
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


    

 
