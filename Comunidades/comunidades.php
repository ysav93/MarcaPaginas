<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['idUsuario'])) {
    header("Location: ../usuarios/login.php");
    exit;
}

// Conecta ao banco de dados
include("../BD/conexao.php");

// Identifica o usuário logado
$idUsuario = (int) $_SESSION['idUsuario'];

// Guarda mensagens de retorno
$mensagem = "";

// ======================================================
// 1. ENTRAR EM UMA COMUNIDADE
// ======================================================

if (isset($_POST['entrar'])) {

    // Recebe o ID da comunidade
    $idComunidade = (int) $_POST['idComunidade'];

    // Verifica se a comunidade existe
    $sqlVerificar = "SELECT idComunidade
    FROM comunidades
    WHERE idComunidade = $idComunidade";

    $resultadoVerificar = mysqli_query(
        $conexao,
        $sqlVerificar
    );

    if (mysqli_num_rows($resultadoVerificar) > 0) {

        // Verifica se o usuário já participa
        $sqlParticipacao = "SELECT *
        FROM Usuario_Entra_Comunidade
        WHERE Usuario_IdUsuario = $idUsuario
        AND comunidade_idComunidade = $idComunidade";

        $resultadoParticipacao = mysqli_query(
            $conexao,
            $sqlParticipacao
        );

        // Se ainda não participa, adiciona
        if (mysqli_num_rows($resultadoParticipacao) == 0) {

            $sqlEntrar = "INSERT INTO Usuario_Entra_Comunidade
            (Usuario_IdUsuario, comunidade_idComunidade)

            VALUES
            ($idUsuario, $idComunidade)";

            if (mysqli_query($conexao, $sqlEntrar)) {

                // Abre a comunidade após entrar
                header("Location: comunidades.php?id=$idComunidade");
                exit;

            } else {

                $mensagem = "Não foi possível entrar na comunidade.";
            }

        } else {

            // Caso já participe, abre a comunidade
            header("Location: comunidades.php?id=$idComunidade");
            exit;
        }

    } else {

        $mensagem = "Comunidade não encontrada.";
    }
}

// ======================================================
// 2. SAIR DE UMA COMUNIDADE
// ======================================================

if (isset($_POST['sair'])) {

    // Recebe o ID da comunidade
    $idComunidade = (int) $_POST['idComunidade'];

    // Verifica se o usuário é o criador
    $sqlCriador = "SELECT idComunidade
    FROM comunidades
    WHERE idComunidade = $idComunidade
    AND Usuario_IdUsuario = $idUsuario";

    $resultadoCriador = mysqli_query(
        $conexao,
        $sqlCriador
    );

    // O criador não pode sair usando esse botão
    if (mysqli_num_rows($resultadoCriador) == 0) {

        // Remove o usuário da comunidade
        $sqlSair = "DELETE FROM Usuario_Entra_Comunidade
        WHERE Usuario_IdUsuario = $idUsuario
        AND comunidade_idComunidade = $idComunidade";

        mysqli_query($conexao, $sqlSair);
    }

    // Volta para a listagem
    header("Location: comunidades.php");
    exit;
}

// ======================================================
// 3. ENVIAR MENSAGEM NO CHAT
// ======================================================

if (isset($_POST['enviarMensagem'])) {

    // Recebe o ID da comunidade
    $idComunidade = (int) $_POST['idComunidade'];

    // Recebe o texto da mensagem
    $texto = trim($_POST['mensagem']);

    // Verifica se a mensagem não está vazia
    if (!empty($texto)) {

        // Verifica se o usuário participa da comunidade
        $sqlParticipa = "SELECT *
        FROM Usuario_Entra_Comunidade
        WHERE Usuario_IdUsuario = $idUsuario
        AND comunidade_idComunidade = $idComunidade";

        $resultadoParticipa = mysqli_query(
            $conexao,
            $sqlParticipa
        );

        if (mysqli_num_rows($resultadoParticipa) > 0) {

            // Busca o nome do usuário
            $sqlUsuario = "SELECT nome
            FROM usuario
            WHERE id = $idUsuario";

            $resultadoUsuario = mysqli_query(
                $conexao,
                $sqlUsuario
            );

            $usuario = mysqli_fetch_assoc(
                $resultadoUsuario
            );

            // Busca as mensagens da comunidade
            $sqlMensagens = "SELECT mensagens
            FROM comunidades
            WHERE idComunidade = $idComunidade";

            $resultadoMensagens = mysqli_query(
                $conexao,
                $sqlMensagens
            );

            $comunidadeMensagens = mysqli_fetch_assoc(
                $resultadoMensagens
            );

            // Converte o JSON para um array PHP
            $mensagens = json_decode(
                $comunidadeMensagens['mensagens'],
                true
            );

            // Se não existir um array válido, cria um vazio
            if (!is_array($mensagens)) {

                $mensagens = [];
            }

            // Cria a nova mensagem
            $novaMensagem = [
                "usuarioId" => $idUsuario,
                "nome" => $usuario['nome'],
                "texto" => $texto,
                "data" => date("d/m/Y H:i")
            ];

            // Adiciona a mensagem ao array
            $mensagens[] = $novaMensagem;

            // Converte o array para JSON
            $mensagensJSON = json_encode(
                $mensagens,
                JSON_UNESCAPED_UNICODE
            );

            // Escapa o JSON para a consulta SQL
            $mensagensJSON = mysqli_real_escape_string(
                $conexao,
                $mensagensJSON
            );

            // Atualiza as mensagens da comunidade
            $sqlAtualizarMensagens = "UPDATE comunidades

            SET mensagens = '$mensagensJSON'

            WHERE idComunidade = $idComunidade";

            mysqli_query(
                $conexao,
                $sqlAtualizarMensagens
            );

            // Redireciona para evitar envio duplicado
            header("Location: comunidades.php?id=$idComunidade");
            exit;
        }
    }
}

// ======================================================
// 4. PESQUISAR COMUNIDADES PELO NOME
// ======================================================

$pesquisa = "";

// Verifica se o usuário realizou uma pesquisa
if (isset($_GET['pesquisa'])) {

    // Escapa o texto para utilizar na consulta
    $pesquisa = mysqli_real_escape_string(
        $conexao,
        trim($_GET['pesquisa'])
    );
}

// ======================================================
// 5. LISTAR TODAS AS COMUNIDADES PÚBLICAS
// ======================================================

$sqlComunidades = "SELECT comunidades.*,
usuario.nome AS nomeCriador,

(SELECT COUNT(*)
 FROM Usuario_Entra_Comunidade
 WHERE comunidade_idComunidade =
 comunidades.idComunidade) AS participantes

FROM comunidades

INNER JOIN usuario
ON comunidades.Usuario_IdUsuario = usuario.id

WHERE comunidades.conviteGeral = 1";

// Se existir pesquisa, acrescenta o filtro pelo nome
if (!empty($pesquisa)) {

    $sqlComunidades .= " AND comunidades.nome
    LIKE '%$pesquisa%'";
}

// Organiza as comunidades pelo nome
$sqlComunidades .= " ORDER BY comunidades.nome";

$resultadoComunidades = mysqli_query(
    $conexao,
    $sqlComunidades
);

// ======================================================
// 6. SELECIONAR COMUNIDADE PARA ABRIR O CHAT
// ======================================================

$idComunidadeSelecionada = 0;

// Verifica se o ID foi enviado pela URL
if (isset($_GET['id'])) {

    $idComunidadeSelecionada = (int) $_GET['id'];
}

// Guarda os dados da comunidade selecionada
$comunidadeSelecionada = null;

// Verifica se o usuário participa da comunidade
if ($idComunidadeSelecionada > 0) {

    $sqlSelecionada = "SELECT comunidades.*,
    usuario.nome AS nomeCriador,

    (SELECT COUNT(*)
     FROM Usuario_Entra_Comunidade
     WHERE comunidade_idComunidade =
     comunidades.idComunidade) AS participantes

    FROM comunidades

    INNER JOIN usuario
    ON comunidades.Usuario_IdUsuario = usuario.id

    INNER JOIN Usuario_Entra_Comunidade
    ON comunidades.idComunidade =
    Usuario_Entra_Comunidade.comunidade_idComunidade

    WHERE comunidades.idComunidade =
    $idComunidadeSelecionada

    AND Usuario_Entra_Comunidade.Usuario_IdUsuario =
    $idUsuario";

    $resultadoSelecionada = mysqli_query(
        $conexao,
        $sqlSelecionada
    );

    if (mysqli_num_rows($resultadoSelecionada) > 0) {

        $comunidadeSelecionada = mysqli_fetch_assoc(
            $resultadoSelecionada
        );
    }
}

// ======================================================
// 7. RECUPERAR AS MENSAGENS
// ======================================================

$mensagens = [];

if ($comunidadeSelecionada != null) {

    // Recupera o JSON armazenado no banco
    $mensagens = json_decode(
        $comunidadeSelecionada['mensagens'],
        true
    );

    // Verifica se o JSON é um array válido
    if (!is_array($mensagens)) {

        $mensagens = [];
    }
}

// ======================================================
// 8. VERIFICAR SE O USUÁRIO É O CRIADOR
// ======================================================

$ehCriador = false;

if ($comunidadeSelecionada != null) {

    if (
        $comunidadeSelecionada['Usuario_IdUsuario']
        == $idUsuario
    ) {

        $ehCriador = true;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Comunidades</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="styleComunidades.css">

</head>

<body>

    <div class="container-fluid pagina-comunidades">

        <h1 class="titulo-pagina">
            Comunidades
        </h1>

        <!-- Mensagem de retorno -->
        <?php if (!empty($mensagem)) { ?>

            <div class="alert alert-warning">

                <?php
                echo htmlspecialchars($mensagem);
                ?>

            </div>

        <?php } ?>

        <div class="row">

            <!-- COLUNA DAS COMUNIDADES -->
            <div class="col-lg-4">

                <div class="painel-comunidades">

                    <!-- Botão de criação -->
                    <a href="criarComunidades.php"
                       class="btn botao-principal w-100 mb-3">

                        + Criar Comunidade

                    </a>

                    <!-- Formulário de pesquisa -->
                    <form method="GET"
                          action="comunidades.php"
                          class="form-pesquisa">

                        <label for="pesquisa">

                            Buscar comunidade

                        </label>

                        <div class="input-group">

                            <input type="text"
                                   name="pesquisa"
                                   id="pesquisa"
                                   class="form-control"
                                   value="<?php
                                   echo htmlspecialchars($pesquisa);
                                   ?>"
                                   placeholder="Digite o nome">

                            <button type="submit"
                                    class="btn botao-principal">

                                Buscar

                            </button>

                        </div>

                    </form>

                    <h4>
                        Comunidades públicas
                    </h4>

                    <!-- Lista das comunidades -->
                    <?php if (
                        mysqli_num_rows($resultadoComunidades) > 0
                    ) { ?>

                        <?php while (
                            $comunidade = mysqli_fetch_assoc(
                                $resultadoComunidades
                            )
                        ) { ?>

                            <div class="card-comunidade">

                                <!-- Imagem da comunidade -->
                                <?php if (
                                    !empty($comunidade['imagem'])
                                ) { ?>

                                    <img src="<?php
                                    echo htmlspecialchars(
                                        $comunidade['imagem']
                                    );
                                    ?>"
                                         class="imagem-comunidade"
                                         alt="Imagem da comunidade">

                                <?php } ?>

                                <!-- Nome -->
                                <h5>

                                    <?php
                                    echo htmlspecialchars(
                                        $comunidade['nome']
                                    );
                                    ?>

                                </h5>

                                <!-- Descrição -->
                                <p>

                                    <?php
                                    echo htmlspecialchars(
                                        $comunidade['descricao']
                                    );
                                    ?>

                                </p>

                                <!-- Criador -->
                                <p>

                                    Criador:
                                    <?php
                                    echo htmlspecialchars(
                                        $comunidade['nomeCriador']
                                    );
                                    ?>

                                </p>

                                <!-- Número de participantes -->
                                <p>

                                    Participantes:
                                    <?php
                                    echo $comunidade['participantes'];
                                    ?>

                                </p>

                                <?php

                                // Guarda o ID da comunidade
                                $idComunidadeCard = (int)
                                $comunidade['idComunidade'];

                                // Verifica se o usuário participa
                                $sqlParticipa = "SELECT *
                                FROM Usuario_Entra_Comunidade

                                WHERE Usuario_IdUsuario = $idUsuario

                                AND comunidade_idComunidade =
                                $idComunidadeCard";

                                $resultadoParticipa = mysqli_query(
                                    $conexao,
                                    $sqlParticipa
                                );

                                ?>

                                <!-- Verifica se já participa -->
                                <?php if (
                                    mysqli_num_rows(
                                        $resultadoParticipa
                                    ) > 0
                                ) { ?>

                                    <p class="participando">

                                        Você já participa desta comunidade!

                                    </p>

                                    <!-- Botão para abrir o chat -->
                                    <a href="comunidades.php?id=<?php
                                    echo $idComunidadeCard;
                                    ?>"
                                       class="btn botao-principal w-100 mb-2">

                                        Abrir comunidade

                                    </a>

                                    <!-- Se for criador, apresenta edição -->
                                    <?php if (
                                        $comunidade['Usuario_IdUsuario']
                                        == $idUsuario
                                    ) { ?>

                                        <a href="editarComunidade.php?id=<?php
                                        echo $idComunidadeCard;
                                        ?>"
                                           class="btn botao-secundario w-100 mb-2">

                                            Editar comunidade

                                        </a>

                                    <?php } else { ?>

                                        <!-- Formulário para sair -->
                                        <form method="POST"
                                              action="comunidades.php">

                                            <input type="hidden"
                                                   name="idComunidade"
                                                   value="<?php
                                                   echo $idComunidadeCard;
                                                   ?>">

                                            <button type="submit"
                                                    name="sair"
                                                    class="btn botao-sair w-100">

                                                Sair da comunidade

                                            </button>

                                        </form>

                                    <?php } ?>

                                <?php } else { ?>

                                    <!-- Botão para participar -->
                                    <form method="POST"
                                          action="comunidades.php">

                                        <input type="hidden"
                                               name="idComunidade"
                                               value="<?php
                                               echo $idComunidadeCard;
                                               ?>">

                                        <button type="submit"
                                                name="entrar"
                                                class="btn botao-principal w-100">

                                            Participar

                                        </button>

                                    </form>

                                <?php } ?>

                            </div>

                        <?php } ?>

                    <?php } else { ?>

                        <p>
                            Nenhuma comunidade encontrada.
                        </p>

                    <?php } ?>

                </div>

            </div>

            <!-- COLUNA DO CHAT -->
            <div class="col-lg-8">

                <div class="painel-chat">

                    <?php if (
                        $comunidadeSelecionada != null
                    ) { ?>

                        <!-- Cabeçalho do chat -->
                        <div class="cabecalho-chat">

                            <h3>

                                <?php
                                echo htmlspecialchars(
                                    $comunidadeSelecionada['nome']
                                );
                                ?>

                            </h3>

                            <p>

                                <?php
                                echo htmlspecialchars(
                                    $comunidadeSelecionada['descricao']
                                );
                                ?>

                            </p>

                            <p>

                                Criador:
                                <?php
                                echo htmlspecialchars(
                                    $comunidadeSelecionada['nomeCriador']
                                );
                                ?>

                            </p>

                            <p>

                                Participantes:
                                <?php
                                echo $comunidadeSelecionada['participantes'];
                                ?>

                            </p>

                            <!-- Botão de edição exclusivo do criador -->
                            <?php if ($ehCriador) { ?>

                                <a href="editarComunidade.php?id=<?php
                                echo $comunidadeSelecionada[
                                    'idComunidade'
                                ];
                                ?>"
                                   class="btn botao-secundario">

                                    Editar comunidade

                                </a>

                            <?php } ?>

                        </div>

                        <!-- Área das mensagens -->
                        <div class="area-mensagens"
                             id="areaMensagens">

                            <?php if (!empty($mensagens)) { ?>

                                <?php foreach (
                                    $mensagens as $msg
                                ) { ?>

                                    <div class="mensagem">

                                        <strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $msg['nome']
                                            );
                                            ?>

                                        </strong>

                                        <p>

                                            <?php
                                            echo nl2br(
                                                htmlspecialchars(
                                                    $msg['texto']
                                                )
                                            );
                                            ?>

                                        </p>

                                        <small>

                                            <?php
                                            echo htmlspecialchars(
                                                $msg['data']
                                            );
                                            ?>

                                        </small>

                                    </div>

                                <?php } ?>

                            <?php } else { ?>

                                <p class="mensagem-vazia">

                                    Ainda não existem mensagens.
                                    Seja a primeira pessoa a conversar!

                                </p>

                            <?php } ?>

                        </div>

                        <!-- Formulário de mensagens -->
                        <form method="POST"
                              action="comunidades.php?id=<?php
                              echo $comunidadeSelecionada[
                                  'idComunidade'
                              ];
                              ?>"
                              class="form-mensagem">

                            <input type="hidden"
                                   name="idComunidade"
                                   value="<?php
                                   echo $comunidadeSelecionada[
                                       'idComunidade'
                                   ];
                                   ?>">

                            <input type="text"
                                   name="mensagem"
                                   class="form-control"
                                   placeholder="Digite sua mensagem..."
                                   maxlength="1000"
                                   required>

                            <button type="submit"
                                    name="enviarMensagem"
                                    class="btn botao-principal">

                                Enviar

                            </button>

                        </form>

                    <?php } else { ?>

                        <!-- Tela inicial do chat -->
                        <div class="chat-inicial">

                            <h3>
                                Chat das comunidades
                            </h3>

                            <p>

                                Entre em uma comunidade ou selecione
                                uma da qual você já participa para
                                visualizar as mensagens.

                            </p>

                        </div>

                    <?php } ?>

                </div>

            </div>

        </div>

    </div>

    <!-- JavaScript para rolar até a última mensagem -->
    <script>

        // Recupera a área do chat
        const areaMensagens =
            document.getElementById("areaMensagens");

        // Verifica se a área existe
        if (areaMensagens) {

            // Rola até a última mensagem
            areaMensagens.scrollTop =
                areaMensagens.scrollHeight;
        }

    </script>

</body>
</html>

