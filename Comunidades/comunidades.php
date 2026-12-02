
<?php
session_start();

include("../BD/conexao.php");

// Verifica se o usuário está logado.
if (!isset($_SESSION['idUsuario'])) {
    header("Location: ../Usuários/login.php");
    exit();
}

$idUsuario = (int) $_SESSION['idUsuario'];

// Protege os textos exibidos na página.
function proteger($texto) {
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// ======================================================
// 1. ENTRAR OU SAIR DE UMA COMUNIDADE
// ======================================================

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["acao"])) {

    $acao = $_POST["acao"];
    $idComunidade = (int) ($_POST["comunidade_id"] ?? 0);

    if ($idComunidade > 0) {

        $sql = "SELECT id, usuario_id
                FROM Comunidade
                WHERE id = ?";

        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "i", $idComunidade);
        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_get_result($stmt);
        $comunidade = mysqli_fetch_assoc($resultado);

        mysqli_stmt_close($stmt);

        if ($comunidade) {

            // Entrar na comunidade.
            if ($acao === "entrar") {

                $sql = "INSERT IGNORE INTO usuario_entra_comunidade
                        (comunidade_id, usuario_id)
                        VALUES (?, ?)";

                $stmt = mysqli_prepare($conexao, $sql);
                mysqli_stmt_bind_param($stmt, "ii", $idComunidade, $idUsuario);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                header("Location: comunidades.php?comunidade=" . $idComunidade);
                exit();
            }

            // Sair da comunidade, exceto se for o criador.
            if ($acao === "sair" && (int) $comunidade["usuario_id"] !== $idUsuario) {

                $sql = "DELETE FROM usuario_entra_comunidade
                        WHERE comunidade_id = ?
                        AND usuario_id = ?";

                $stmt = mysqli_prepare($conexao, $sql);
                mysqli_stmt_bind_param($stmt, "ii", $idComunidade, $idUsuario);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                header("Location: comunidades.php");
                exit();
            }
        }
    }
}

// ======================================================
// 2. ENVIAR MENSAGEM
// ======================================================

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["enviarMensagem"])) {

    $idComunidade = (int) ($_POST["comunidade_id"] ?? 0);
    $textoMensagem = trim($_POST["mensagem"] ?? "");

    if ($idComunidade > 0 && $textoMensagem !== "") {

        // Verifica se o usuário é participante ou criador.
        $sql = "SELECT id
                FROM Comunidade
                WHERE id = ?
                AND (
                    usuario_id = ?
                    OR EXISTS (
                        SELECT 1
                        FROM usuario_entra_comunidade
                        WHERE comunidade_id = Comunidade.id
                        AND usuario_id = ?
                    )
                )";

        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "iii", $idComunidade, $idUsuario, $idUsuario);
        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_get_result($stmt);
        $permissao = mysqli_fetch_assoc($resultado);

        mysqli_stmt_close($stmt);

        if ($permissao) {

            // Busca o nome do usuário.
            $sql = "SELECT nome
                    FROM usuario
                    WHERE id = ?";

            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "i", $idUsuario);
            mysqli_stmt_execute($stmt);

            $resultado = mysqli_stmt_get_result($stmt);
            $usuario = mysqli_fetch_assoc($resultado);

            mysqli_stmt_close($stmt);

            // Busca as mensagens já existentes.
            $sql = "SELECT mensagens
                    FROM Comunidade
                    WHERE id = ?";

            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "i", $idComunidade);
            mysqli_stmt_execute($stmt);

            $resultado = mysqli_stmt_get_result($stmt);
            $dados = mysqli_fetch_assoc($resultado);

            mysqli_stmt_close($stmt);

            $mensagens = json_decode($dados["mensagens"] ?? "[]", true);

            if (!is_array($mensagens)) {
                $mensagens = [];
            }

            // Adiciona a nova mensagem.
            $mensagens[] = [
                "usuario_id" => $idUsuario,
                "nome" => $usuario["nome"] ?? "Usuário",
                "mensagem" => $textoMensagem,
                "data" => date("d/m/Y H:i")
            ];

            $jsonMensagens = json_encode($mensagens, JSON_UNESCAPED_UNICODE);

            // Salva as mensagens no banco de dados.
            $sql = "UPDATE Comunidade
                    SET mensagens = ?
                    WHERE id = ?";

            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "si", $jsonMensagens, $idComunidade);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        header("Location: comunidades.php?comunidade=" . $idComunidade);
        exit();
    }
}

// ======================================================
// 3. PESQUISAR COMUNIDADES
// ======================================================

$pesquisa = trim($_GET["pesquisa"] ?? "");

// ======================================================
// 4. LISTAR COMUNIDADES
// ======================================================

$sql = "SELECT
            c.id,
            c.nome,
            c.descricao,
            c.imagemRepresentativa,
            c.usuario_id,
            u.nome AS criador,
            (
                SELECT COUNT(*)
                FROM usuario_entra_comunidade
                WHERE comunidade_id = c.id
            ) AS participantes

        FROM Comunidade c

        INNER JOIN usuario u
            ON c.usuario_id = u.id";

if ($pesquisa !== "") {
    $sql .= " WHERE c.nome LIKE ?";
}

$sql .= " ORDER BY c.nome ASC";

$stmtComunidades = mysqli_prepare($conexao, $sql);

if ($pesquisa !== "") {
    $termo = "%" . $pesquisa . "%";
    mysqli_stmt_bind_param($stmtComunidades, "s", $termo);
}

mysqli_stmt_execute($stmtComunidades);
$resultadoComunidades = mysqli_stmt_get_result($stmtComunidades);

// ======================================================
// 5. BUSCAR A COMUNIDADE SELECIONADA
// ======================================================

$comunidadeSelecionada = null;

if (isset($_GET["comunidade"])) {

    $idSelecionada = (int) $_GET["comunidade"];

    $sql = "SELECT
                c.id,
                c.nome,
                c.descricao,
                c.usuario_id,
                c.mensagens,
                u.nome AS criador

            FROM Comunidade c

            INNER JOIN usuario u
                ON c.usuario_id = u.id

            WHERE c.id = ?
            AND (
                c.usuario_id = ?
                OR EXISTS (
                    SELECT 1
                    FROM usuario_entra_comunidade
                    WHERE comunidade_id = c.id
                    AND usuario_id = ?
                )
            )";

    $stmt = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iii",
        $idSelecionada,
        $idUsuario,
        $idUsuario
    );

    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);
    $comunidadeSelecionada = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Comunidades - EntrePáginas</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="styleComunidades.css">

</head>

<body>

<main class="pagina-comunidades">

    <h1 class="titulo-pagina">Comunidades</h1>

    <div class="container-fluid">

        <div class="row g-4">

            <!-- LISTA DE COMUNIDADES -->

            <div class="col-lg-5">

                <section class="painel-comunidades">

                    <h4>Comunidades disponíveis</h4>

                    <!-- Pesquisa pelo nome -->

                    <form
                        method="GET"
                        action="comunidades.php"
                        class="form-pesquisa"
                    >

                        <label for="pesquisa">
                            Pesquisar comunidade
                        </label>

                        <input
                            type="text"
                            name="pesquisa"
                            id="pesquisa"
                            class="form-control"
                            placeholder="Digite o nome da comunidade"
                            value="<?php echo proteger($pesquisa); ?>"
                        >

                        <button
                            type="submit"
                            class="btn botao-principal mt-2"
                        >
                            Pesquisar
                        </button>

                    </form>

                    <!-- Criar comunidade -->

                    <a
                        href="criarComunidades.php"
                        class="btn botao-principal w-100 mb-4"
                    >
                        Criar comunidade
                    </a>

                    <?php if (mysqli_num_rows($resultadoComunidades) > 0): ?>

                        <?php while ($comunidade = mysqli_fetch_assoc($resultadoComunidades)): ?>

                            <?php

                            $idAtual = (int) $comunidade["id"];
                            $idCriador = (int) $comunidade["usuario_id"];

                            // Verifica se o usuário participa.
                            $sqlParticipa = "SELECT usuario_id
                                             FROM usuario_entra_comunidade
                                             WHERE comunidade_id = ?
                                             AND usuario_id = ?";

                            $stmtParticipa = mysqli_prepare($conexao, $sqlParticipa);

                            mysqli_stmt_bind_param(
                                $stmtParticipa,
                                "ii",
                                $idAtual,
                                $idUsuario
                            );

                            mysqli_stmt_execute($stmtParticipa);

                            $resultadoParticipa = mysqli_stmt_get_result($stmtParticipa);
                            $participa = mysqli_num_rows($resultadoParticipa) > 0;

                            mysqli_stmt_close($stmtParticipa);

                            ?>

                            <article class="card-comunidade">

                                <!-- Imagem da comunidade -->

                                <?php if (!empty($comunidade["imagemRepresentativa"])): ?>

                                    <?php
                                    $imagem = $comunidade["imagemRepresentativa"];

                                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                                    $tipoImagem = finfo_buffer($finfo, $imagem);
                                    finfo_close($finfo);

                                    if (strpos($tipoImagem, "image/") !== 0) {
                                        $tipoImagem = "image/jpeg";
                                    }
                                    ?>

                                    <img
                                        src="data:<?php echo proteger($tipoImagem); ?>;base64,<?php echo base64_encode($imagem); ?>"
                                        class="imagem-comunidade"
                                        alt="Imagem da comunidade"
                                    >

                                <?php endif; ?>

                                <h5>
                                    <?php echo proteger($comunidade["nome"]); ?>
                                </h5>

                                <p>
                                    <?php echo nl2br(proteger($comunidade["descricao"])); ?>
                                </p>

                                <p>
                                    <strong>Criador:</strong>
                                    <?php echo proteger($comunidade["criador"]); ?>
                                </p>

                                <p>
                                    <strong>Participantes:</strong>
                                    <?php echo (int) $comunidade["participantes"]; ?>
                                </p>

                                <?php if ($participa || $idCriador === $idUsuario): ?>

                                    <a
                                        href="comunidades.php?comunidade=<?php echo $idAtual; ?>"
                                        class="btn botao-principal w-100 mb-2"
                                    >
                                        Abrir comunidade
                                    </a>

                                    <?php if ($idCriador !== $idUsuario): ?>

                                        <!-- Sair da comunidade -->

                                        <form method="POST" action="comunidades.php">

                                            <input
                                                type="hidden"
                                                name="comunidade_id"
                                                value="<?php echo $idAtual; ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="acao"
                                                value="sair"
                                            >

                                            <button
                                                type="submit"
                                                class="btn botao-sair w-100"
                                            >
                                                Sair da comunidade
                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <p class="participando">
                                            Você é o criador desta comunidade.
                                        </p>

                                        <!-- Editar comunidade -->

                                        <a
                                            href="editarComunidades.php?id=<?php echo $idAtual; ?>"
                                            class="btn botao-secundario w-100 mb-2"
                                        >
                                            Editar comunidade
                                        </a>

                                        <!-- Excluir comunidade -->

                                        <form method="POST" action="excluirComunidades.php">

                                            <input
                                                type="hidden"
                                                name="idComunidade"
                                                value="<?php echo $idAtual; ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="btn botao-excluir w-100"
                                            >
                                                Excluir comunidade
                                            </button>

                                        </form>

                                    <?php endif; ?>

                                <?php else: ?>

                                    <!-- Entrar na comunidade -->

                                    <form method="POST" action="comunidades.php">

                                        <input
                                            type="hidden"
                                            name="comunidade_id"
                                            value="<?php echo $idAtual; ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="acao"
                                            value="entrar"
                                        >

                                        <button
                                            type="submit"
                                            class="btn botao-principal w-100"
                                        >
                                            Entrar na comunidade
                                        </button>

                                    </form>

                                <?php endif; ?>

                            </article>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <p class="mensagem-vazia">
                            Nenhuma comunidade encontrada.
                        </p>

                    <?php endif; ?>

                </section>

            </div>

            <!-- CHAT DA COMUNIDADE -->

            <div class="col-lg-7">

                <section class="painel-chat">

                    <?php if ($comunidadeSelecionada): ?>

                        <div class="cabecalho-chat">

                            <h3>
                                <?php echo proteger($comunidadeSelecionada["nome"]); ?>
                            </h3>

                            <p>
                                <?php echo nl2br(proteger($comunidadeSelecionada["descricao"])); ?>
                            </p>

                            <p>
                                <strong>Criador:</strong>
                                <?php echo proteger($comunidadeSelecionada["criador"]); ?>
                            </p>

                        </div>

                        <!-- Área das mensagens -->

                        <div class="area-mensagens" id="areaMensagens">

                            <?php

                            $mensagens = json_decode(
                                $comunidadeSelecionada["mensagens"] ?? "[]",
                                true
                            );

                            if (!is_array($mensagens)) {
                                $mensagens = [];
                            }

                            ?>

                            <?php if (count($mensagens) > 0): ?>

                                <?php foreach ($mensagens as $msg): ?>

                                    <div class="mensagem">

                                        <strong>
                                            <?php echo proteger($msg["nome"] ?? "Usuário"); ?>
                                        </strong>

                                        <p>
                                            <?php echo nl2br(proteger($msg["mensagem"] ?? "")); ?>
                                        </p>

                                        <small>
                                            <?php echo proteger($msg["data"] ?? ""); ?>
                                        </small>

                                    </div>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <p class="mensagem-vazia">
                                    Ainda não existem mensagens nesta comunidade.
                                </p>

                            <?php endif; ?>

                        </div>

                        <!-- Enviar mensagem -->

                        <form
                            method="POST"
                            action="comunidades.php"
                            class="form-mensagem"
                        >

                            <input
                                type="hidden"
                                name="comunidade_id"
                                value="<?php echo (int) $comunidadeSelecionada["id"]; ?>"
                            >

                            <input
                                type="text"
                                name="mensagem"
                                class="form-control"
                                placeholder="Digite sua mensagem..."
                                maxlength="1000"
                                required
                            >

                            <button
                                type="submit"
                                name="enviarMensagem"
                                class="btn botao-principal"
                            >
                                Enviar
                            </button>

                        </form>

                    <?php else: ?>

                        <div class="chat-inicial">

                            <h3>Chat da comunidade</h3>

                            <p>
                                Selecione uma comunidade da lista para visualizar
                                as mensagens e participar da conversa.
                            </p>

                        </div>

                    <?php endif; ?>

                </section>

            </div>

        </div>

    </div>

</main>

<script>
    // Mantém a conversa posicionada na última mensagem.
    const areaMensagens = document.getElementById("areaMensagens");

    if (areaMensagens) {
        areaMensagens.scrollTop = areaMensagens.scrollHeight;
    }
</script>

</body>
</html>

<?php
mysqli_stmt_close($stmtComunidades);
?>



