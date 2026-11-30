
<?php

// =========================================================
// INÍCIO DA SESSÃO
// =========================================================

// Inicia ou recupera a sessão do usuário.
// A sessão permite acessar informações armazenadas,
// como o ID do usuário que está logado.
session_start();


// =========================================================
// VERIFICAÇÃO DE LOGIN
// =========================================================

// Verifica se existe um ID de usuário armazenado na sessão.
// Caso não exista, significa que o usuário não está logado.
if (!isset($_SESSION['idUsuario'])) {

    // Redireciona o usuário para a página de login.
    header("Location: ../usuarios/login.php");

    // Interrompe a execução do código após o redirecionamento.
    exit;
}


// =========================================================
// CONEXÃO COM O BANCO DE DADOS
// =========================================================

// Inclui o arquivo responsável pela conexão com o MySQL.
include("../BD/conexao.php");


// =========================================================
// IDENTIFICAÇÃO DO USUÁRIO LOGADO
// =========================================================

// Recupera o ID do usuário armazenado na sessão.

// O (int) converte o valor para inteiro,
// evitando que ele seja tratado como texto.
$idUsuario = (int) $_SESSION['idUsuario'];


// =========================================================
// IDENTIFICAÇÃO DA COMUNIDADE
// =========================================================

// Inicializa a variável com o valor 0.
// Esse valor será substituído pelo ID da comunidade
// que o usuário deseja editar.
$idComunidade = 0;


// Verifica se o ID da comunidade foi enviado pela URL,
// utilizando o método GET.
if (isset($_GET['id'])) {

    // Converte o ID recebido para inteiro.
    $idComunidade = (int) $_GET['id'];


// Caso o ID não tenha sido enviado pela URL,
// verifica se ele foi enviado pelo formulário através do POST.
} elseif (isset($_POST['idComunidade'])) {

    // Recupera e converte o ID enviado pelo formulário.
    $idComunidade = (int) $_POST['idComunidade'];
}


// =========================================================
// VERIFICAÇÃO DA PERMISSÃO PARA EDITAR
// =========================================================

// Monta uma consulta SQL para buscar a comunidade desejada.
//
// A consulta verifica duas condições:
// 1. Se o ID corresponde à comunidade selecionada.
// 2. Se o ID do usuário corresponde ao criador da comunidade.
//
// Dessa forma, somente o criador poderá editar a comunidade.
$sqlComunidade = "SELECT *
FROM comunidades

WHERE idComunidade = $idComunidade
AND Usuario_IdUsuario = $idUsuario";


// Executa a consulta SQL no banco de dados.
$resultadoComunidade = mysqli_query($conexao, $sqlComunidade);


// Verifica se a consulta retornou algum registro.
// Se não retornar nenhuma comunidade, significa que:
// - A comunidade não existe;
// - Ou o usuário não é o criador dela.
if (mysqli_num_rows($resultadoComunidade) == 0) {

    // Exibe uma mensagem de alerta no navegador,
    // informando que o usuário não possui permissão.
    echo "<script>
            alert('Você não tem permissão para editar esta comunidade');
          </script>";

    // Interrompe a execução para impedir que
    // o usuário continue acessando a edição.
    exit;
}


// =========================================================
// RECUPERAÇÃO DOS DADOS DA COMUNIDADE
// =========================================================

// Recupera os dados da comunidade encontrada na consulta.

// mysqli_fetch_assoc() transforma o resultado em um array associativo,
// permitindo acessar os campos pelo nome.
//
// Exemplo:
// $comunidade['nome']
// $comunidade['descricao']
// $comunidade['imagem']
$comunidade = mysqli_fetch_assoc($resultadoComunidade);


// =========================================================
// VERIFICAÇÃO DO ENVIO DO FORMULÁRIO DE EDIÇÃO
// =========================================================

// Verifica se o formulário foi enviado através
// do botão que possui name="editar".
if (isset($_POST['editar'])) {


    // =====================================================
    // RECEBIMENTO DOS DADOS DO FORMULÁRIO
    // =====================================================

    // Recupera o novo nome da comunidade.

    // trim() remove espaços desnecessários do início e do final.
    // mysqli_real_escape_string() trata caracteres especiais
    // para evitar problemas na consulta SQL.
    $nome = mysqli_real_escape_string(
        $conexao,
        trim($_POST['nome'])
    );


    // Recupera a nova descrição da comunidade,
    // removendo espaços desnecessários e tratando
    // caracteres especiais para a consulta SQL.
    $descricao = mysqli_real_escape_string(
        $conexao,
        trim($_POST['descricao'])
    );


    // Recupera o novo link da imagem da comunidade.
    $imagem = mysqli_real_escape_string(
        $conexao,
        trim($_POST['imagem'])
    );


    // =====================================================
    // VERIFICAÇÃO DOS CAMPOS OBRIGATÓRIOS
    // =====================================================

    // Verifica se o nome ou a descrição estão vazios.
    // empty() retorna verdadeiro quando o campo está vazio.
    if (empty($nome) || empty($descricao)) {

        // Exibe um alerta informando que os campos
        // obrigatórios precisam ser preenchidos.
        echo "<script>
                alert('Preencha o nome e a descrição');
              </script>";


    } else {


        // =================================================
        // ATUALIZAÇÃO DOS DADOS DA COMUNIDADE
        // =================================================

        // Monta o comando SQL UPDATE para modificar
        // as informações da comunidade no banco de dados.
        //
        // SET indica quais campos receberão novos valores.
        //
        // nome: recebe o novo nome.
        // descricao: recebe a nova descrição.
        // imagem: recebe o novo link da imagem.
        //
        // WHERE identifica qual comunidade será alterada
        // e verifica novamente se pertence ao usuário logado.
        $sqlEditar = "UPDATE comunidades

        SET nome = '$nome',
            descricao = '$descricao',
            imagem = '$imagem'

        WHERE idComunidade = $idComunidade
        AND Usuario_IdUsuario = $idUsuario";


        // =================================================
        // EXECUÇÃO DA ATUALIZAÇÃO
        // =================================================

        // Executa o comando UPDATE no banco de dados.
        if (mysqli_query($conexao, $sqlEditar)) {


            // =============================================
            // REDIRECIONAMENTO APÓS A EDIÇÃO
            // =============================================

            // Caso a atualização seja realizada com sucesso,
            // redireciona para a página da comunidade editada.
            //
            // O ID é enviado pela URL para que a página
            // possa identificar qual comunidade deve exibir.
            header("Location: comunidades.php?id=$idComunidade");

            // Interrompe a execução após o redirecionamento.
            exit;


        } else {


            // =============================================
            // ERRO NA ATUALIZAÇÃO
            // =============================================

            // Caso o comando UPDATE falhe,
            // exibe um alerta informando que a edição
            // não pôde ser realizada.
            echo "<script>
                    alert('Não foi possível editar a comunidade');
                  </script>";

        }

    }

}

?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>


    <!-- Define o conjunto de caracteres utilizado pela página. -->
    <meta charset="UTF-8">


    <!-- Permite que a página se adapte a diferentes tamanhos de tela. -->
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">


    <!-- Define o título exibido na aba do navegador. -->
    <title>Editar Comunidade</title>


    <!-- Importa o CSS do Bootstrap para utilizar
         estilos e componentes prontos. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">


    <!-- Importa o arquivo CSS personalizado da página. -->
    <link rel="stylesheet" href="styleComunidades.css">


</head>


<body>


    <!-- =====================================================
         CONTAINER PRINCIPAL
         ===================================================== -->

    <!-- container organiza o conteúdo e limita sua largura
         de acordo com o tamanho da tela. -->
    <div class="container formulario-comunidade">


        <!-- Título da página. -->
        <h1>Editar Comunidade</h1>


        <!-- Texto explicativo para o usuário. -->
        <p>
            Modifique as informações da sua comunidade.
        </p>


        <!-- =================================================
             FORMULÁRIO DE EDIÇÃO
             ================================================= -->

        <!--
            method="POST":
            Envia os dados pelo método POST.

            action="editarComunidade.php":
            Envia os dados para o próprio arquivo,
            que será responsável por processar a edição.
        -->
        <form method="POST"
              action="editarComunidade.php">


            <!-- =============================================
                 CAMPO OCULTO COM O ID DA COMUNIDADE
                 ============================================= -->

            <!--
                type="hidden":
                Cria um campo que não aparece visualmente
                na página, mas envia seu valor pelo formulário.

                name="idComunidade":
                Nome utilizado pelo PHP para recuperar o ID.

                value:
                Recebe o ID da comunidade que está sendo editada.

                Esse campo permite que o PHP saiba
                qual comunidade deverá ser atualizada.
            -->
            <input type="hidden"
                   name="idComunidade"
                   value="<?php
                   echo $idComunidade;
                   ?>">


            <!-- =============================================
                 CAMPO NOME DA COMUNIDADE
                 ============================================= -->

            <div class="mb-3">


                <!-- Identifica o campo de nome. -->
                <label for="nome"
                       class="form-label">

                    Nome da comunidade

                </label>


                <!--
                    type="text":
                    Permite digitar texto.

                    name="nome":
                    Identifica o campo para o PHP.

                    id="nome":
                    Identifica o campo no HTML.

                    maxlength="100":
                    Limita o nome a 100 caracteres.

                    value:
                    Preenche o campo com o nome atual da comunidade.

                    htmlspecialchars():
                    Converte caracteres especiais em entidades HTML,
                    ajudando a evitar que códigos HTML ou JavaScript
                    armazenados no banco sejam executados na página.

                    required:
                    Torna o preenchimento obrigatório.
                -->
                <input type="text"
                       name="nome"
                       id="nome"
                       class="form-control"
                       maxlength="100"
                       value="<?php
                       echo htmlspecialchars(
                           $comunidade['nome']
                       );
                       ?>"
                       required>


            </div>


            <!-- =============================================
                 CAMPO DESCRIÇÃO
                 ============================================= -->

            <div class="mb-3">


                <!-- Identifica o campo de descrição. -->
                <label for="descricao"
                       class="form-label">

                    Descrição

                </label>


                <!--
                    textarea permite digitar textos maiores.

                    name="descricao":
                    Identifica o campo para o PHP.

                    rows="4":
                    Define a altura inicial em quatro linhas.

                    O conteúdo entre a abertura e o fechamento
                    do textarea representa o valor inicial.

                    htmlspecialchars() protege a exibição
                    dos dados recuperados do banco de dados.

                    required:
                    Torna o preenchimento obrigatório.
                -->
                <textarea name="descricao"
                          id="descricao"
                          class="form-control"
                          rows="4"
                          required><?php
                          echo htmlspecialchars(
                              $comunidade['descricao']
                          );
                          ?></textarea>


            </div>


            <!-- =============================================
                 CAMPO LINK DA IMAGEM
                 ============================================= -->

            <div class="mb-3">


                <!-- Identifica o campo de imagem. -->
                <label for="imagem"
                       class="form-label">

                    Link da imagem

                </label>


                <!--
                    type="url":
                    Permite inserir um endereço de internet.

                    name="imagem":
                    Identifica o campo para o PHP.

                    value:
                    Preenche o campo com o link atual da imagem.

                    htmlspecialchars():
                    Protege a exibição do link no HTML.

                    O campo não possui required,
                    portanto pode ser deixado vazio.
                -->
                <input type="url"
                       name="imagem"
                       id="imagem"
                       class="form-control"
                       value="<?php
                       echo htmlspecialchars(
                           $comunidade['imagem']
                       );
                       ?>">


            </div>


            <!-- =============================================
                 BOTÃO SALVAR ALTERAÇÕES
                 ============================================= -->

            <!--
                type="submit":
                Envia o formulário.

                name="editar":
                Permite que o PHP identifique o envio
                através de isset($_POST['editar']).

                class:
                Aplica os estilos definidos no Bootstrap
                e no CSS personalizado.
            -->
            <button type="submit"
                    name="editar"
                    class="btn botao-principal">

                Salvar alterações

            </button>


            <!-- =============================================
                 BOTÃO CANCELAR
                 ============================================= -->

            <!--
                O elemento a funciona como um link.

                href:
                Retorna para a página da comunidade atual.

                O ID é enviado pela URL para identificar
                qual comunidade deverá ser exibida.

                Como é um link, não envia os dados
                de edição do formulário.
            -->
            <a href="comunidades.php?id=<?php
            echo $idComunidade;
            ?>"
               class="btn botao-secundario">

                Cancelar

            </a>


        </form>


    </div>


</body>
</html>
