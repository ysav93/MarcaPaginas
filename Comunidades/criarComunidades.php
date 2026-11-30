
<?php

// =========================================================
// INÍCIO DA SESSÃO
// =========================================================

// Inicia ou recupera a sessão do usuário.
// A sessão permite acessar informações armazenadas durante
// a navegação, como o ID do usuário que está logado.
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
// VERIFICAÇÃO DO ENVIO DO FORMULÁRIO
// =========================================================

// Verifica se o formulário foi enviado por meio
// do botão que possui o name="criar".
if (isset($_POST['criar'])) {


    // =====================================================
    // RECEBIMENTO DOS DADOS DO FORMULÁRIO
    // =====================================================

    // Recupera o nome da comunidade.

    // trim() remove espaços desnecessários do início e do final.
    // mysqli_real_escape_string() protege caracteres especiais
    // que poderiam interferir na consulta SQL.
    $nome = mysqli_real_escape_string(
        $conexao,
        trim($_POST['nome'])
    );


    // Recupera a descrição da comunidade,
    // removendo espaços desnecessários e tratando
    // caracteres especiais para a consulta SQL.
    $descricao = mysqli_real_escape_string(
        $conexao,
        trim($_POST['descricao'])
    );


    // Recupera o link da imagem informado pelo usuário.
    // Esse campo é opcional no formulário.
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

        // Exibe um alerta no navegador informando
        // que os campos obrigatórios precisam ser preenchidos.
        echo "<script>
                alert('Preencha o nome e a descrição da comunidade.');
              </script>";

    } else {


        // =================================================
        // CADASTRO DA COMUNIDADE
        // =================================================

        // Monta o comando SQL para inserir uma nova comunidade.
        //
        // Os campos utilizados são:
        // nome: nome da comunidade.
        // descricao: descrição da comunidade.
        // imagem: link da imagem.
        // conviteGeral: recebe 1, indicando que a comunidade
        // é pública, conforme a estrutura do projeto.
        // mensagens: começa com um array vazio em formato JSON.
        // Usuario_IdUsuario: ID do usuário que criou a comunidade.
        $sqlCriar = "INSERT INTO comunidades
        (nome, descricao, imagem, conviteGeral,
         mensagens, Usuario_IdUsuario)

        VALUES
        ('$nome', '$descricao', '$imagem',
         1, '[]', $idUsuario)";


        // Executa o comando SQL para cadastrar a comunidade.
        if (mysqli_query($conexao, $sqlCriar)) {


            // =============================================
            // RECUPERAÇÃO DO ID DA COMUNIDADE
            // =============================================

            // Recupera o ID gerado automaticamente pelo MySQL
            // para a comunidade que acabou de ser cadastrada.
            $idComunidade = mysqli_insert_id($conexao);


            // =============================================
            // ADICIONAR O CRIADOR COMO PARTICIPANTE
            // =============================================

            // Monta o comando SQL para adicionar o usuário
            // criador na tabela intermediária de participação.
            //
            // Isso permite que o criador também apareça
            // como participante da própria comunidade.
            $sqlParticipante = "INSERT INTO Usuario_Entra_Comunidade
            (Usuario_IdUsuario, comunidade_idComunidade)

            VALUES
            ($idUsuario, $idComunidade)";


            // Executa o cadastro do criador como participante.
            if (mysqli_query($conexao, $sqlParticipante)) {


                // =========================================
                // REDIRECIONAMENTO APÓS O CADASTRO
                // =========================================

                // Redireciona para a página de comunidades,
                // enviando o ID da comunidade criada pela URL.
                //
                // O parâmetro id permite identificar
                // a comunidade recém-criada.
                header("Location: comunidades.php?id=$idComunidade");

                // Interrompe a execução após o redirecionamento.
                exit;


            } else {


                // =========================================
                // ERRO AO CADASTRAR O PARTICIPANTE
                // =========================================

                // A comunidade foi criada, mas ocorreu um erro
                // ao adicionar o criador como participante.
                // Exibe uma mensagem em uma janela de alerta.
                echo "<script>
                        alert('A comunidade foi criada, mas não foi possível adicionar você como participante.');
                      </script>";

            }


        } else {


            // =============================================
            // ERRO AO CRIAR A COMUNIDADE
            // =============================================

            // Caso a consulta INSERT falhe,
            // exibe um alerta informando que o cadastro
            // da comunidade não foi realizado.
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

    <!-- Define o conjunto de caracteres utilizado pela página. -->
    <meta charset="UTF-8">


    <!-- Permite que a página se adapte a diferentes tamanhos de tela. -->
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">


    <!-- Define o título exibido na aba do navegador. -->
    <title>Criar Comunidade</title>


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
        <h1>Criar Comunidade</h1>


        <!-- Texto explicativo para o usuário. -->
        <p>
            Crie uma comunidade pública para reunir
            pessoas que gostam de ler e compartilhar opiniões.
        </p>


        <!-- =================================================
             FORMULÁRIO DE CRIAÇÃO
             ================================================= -->

        <!--
            method="POST":
            Envia os dados do formulário pelo método POST,
            evitando que os dados sejam exibidos na URL.

            action="criarComunidades.php":
            Indica que os dados serão enviados para
            o próprio arquivo responsável pelo cadastro.
        -->
        <form method="POST"
              action="criarComunidades.php">


            <!-- =============================================
                 CAMPO NOME
                 ============================================= -->

            <div class="mb-3">


                <!-- Label identifica o campo para o usuário.
                     O for="nome" está relacionado ao id="nome". -->
                <label for="nome"
                       class="form-label">

                    Nome da comunidade

                </label>


                <!--
                    type="text": permite digitar texto.

                    name="nome": nome utilizado pelo PHP
                    para recuperar o valor através de $_POST.

                    id="nome": identifica o campo na página.

                    maxlength="100": limita o nome a 100 caracteres.

                    required: impede o envio do formulário
                    caso o campo esteja vazio.
                -->
                <input type="text"
                       name="nome"
                       id="nome"
                       class="form-control"
                       maxlength="100"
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
                    identifica o campo para o PHP.

                    rows="4":
                    define a altura inicial do campo
                    em aproximadamente quatro linhas.

                    required:
                    torna o preenchimento obrigatório.
                -->
                <textarea name="descricao"
                          id="descricao"
                          class="form-control"
                          rows="4"
                          required></textarea>


            </div>


            <!-- =============================================
                 CAMPO IMAGEM
                 ============================================= -->

            <div class="mb-3">


                <!-- Identifica o campo de imagem. -->
                <label for="imagem"
                       class="form-label">

                    Link da imagem (opcional)

                </label>


                <!--
                    type="url":
                    permite inserir um endereço de internet.

                    name="imagem":
                    permite que o PHP recupere o link
                    utilizando $_POST['imagem'].

                    placeholder:
                    apresenta um exemplo dentro do campo.

                    O campo não possui required,
                    portanto seu preenchimento é opcional.
                -->
                <input type="url"
                       name="imagem"
                       id="imagem"
                       class="form-control"
                       placeholder="https://...">


            </div>


            <!-- =============================================
                 BOTÃO CRIAR COMUNIDADE
                 ============================================= -->

            <!--
                type="submit":
                envia os dados do formulário.

                name="criar":
                permite que o PHP identifique o envio
                através de isset($_POST['criar']).

                class:
                aplica os estilos definidos no Bootstrap
                e no CSS personalizado.
            -->
            <button type="submit"
                    name="criar"
                    class="btn botao-principal">

                Criar comunidade

            </button>


            <!-- =============================================
                 BOTÃO VOLTAR
                 ============================================= -->

            <!--
                O elemento a funciona como um link.

                href="comunidades.php":
                leva o usuário de volta à página
                de listagem das comunidades.

                Não envia os dados do formulário.
            -->
            <a href="comunidades.php"
               class="btn botao-secundario">

                Voltar

            </a>


        </form>


    </div>


</body>
</html>

 
