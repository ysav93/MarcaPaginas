<?php
    // Inclui o arquivo responsável por buscar os dados do usuário e realizar a atualização do perfil.
    include ('atualizacaoUsuario.php');
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <!-- Define a codificação de caracteres e a adaptação da página para diferentes tamanhos de tela. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Atualizar perfil</title>

    <!-- Importa as fontes utilizadas no projeto. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Isometra&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Isometra&display=swap" rel="stylesheet">

    <!-- Importa o Bootstrap para utilizar seus recursos de estilização. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Inclui o arquivo CSS responsável pela aparência do formulário de atualização. -->
    <link rel="stylesheet" href="../Livros/styleAtualizar.css">
    
</head>

<body>

    <!-- Cabeçalho que identifica a página de atualização do perfil. -->
    <div id="cabecalhoCadastro">
        <h3 id="titulo">Atualizar Perfil</h3>
    </div>

    <!-- Formulário que permite alterar os dados do perfil; as informações são enviadas pelo método POST. -->
    <form id="formulario" method="post">

        <div class="mb-4">
            <label for="nome" class="form-label">
                Nome:
            </label>

            <!-- Campo preenchido com o nome atual do usuário, recuperado do banco de dados. -->
            <input type="text" class="form-control" id="nome" name="nome" 
                placeholder="Digite seu nome" value="<?php echo $usuario['nome']; ?>" required>
        </div>

        <div class="mb-4">
            <label for="usuario" class="form-label">
                Nome de usuário:
            </label>

            <!-- Campo preenchido com o nome de usuário atual. -->
            <input type="text" class="form-control" id="usuario" name="usuario" 
                placeholder="Digite seu nome de usuário" value="<?php echo $usuario['nomeDeUsuario']; ?>" required>
        </div>

        <div class="mb-4">
            <label for="email" class="form-label">
                E-mail:
            </label>

            <!-- Campo preenchido com o e-mail atual do usuário. -->
            <input type="text" class="form-control" id="email" name="email"
                placeholder="Digite seu e-mail" value="<?php echo $usuario['email']; ?>" required>
        </div>

        <div class="mb-3">
            <label for="senha" class="form-label">
                Senha (nova ou atual):
            </label>

            <!-- Campo destinado à senha que será enviada para o processamento da atualização. -->
            <input type="number" class="form-control" id="senha" name="senha" 
                placeholder="Digite o número de páginas" value="" min="1" required>
        </div>

        <!-- Botão responsável por enviar o formulário para atualizar os dados do perfil. -->
        <div id="atualizar">
            <button name="atualizar" type="submit" class="botoes">
                Atualizar
            </button>
        </div>

    </form>

    <!-- Importa o JavaScript do Bootstrap para habilitar seus componentes interativos. -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
        // Função destinada a retornar à página anterior do histórico de navegação.
        function atualizar() {
            window.history.back;
        }
    </script>

</body>

</html>
