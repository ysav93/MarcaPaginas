<?php
    // Inclui o arquivo responsável por buscar os dados do livro e realizar sua atualização no banco de dados.
    include ('atualizacaoLivro.php');
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <!-- Define a codificação de caracteres e a adaptação da página para diferentes tamanhos de tela. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Atualizar Livro</title>

    <!-- Importa as fontes utilizadas no projeto. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Isometra&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Isometra&display=swap" rel="stylesheet">

    <!-- Importa o Bootstrap e o arquivo CSS responsável pela aparência do formulário. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styleAtualizar.css">
    
</head>

<body>

    <!-- Cabeçalho que identifica a página de atualização do livro. -->
    <div id="cabecalhoCadastro">
        <h3 id="titulo">Atualizar Livro</h3>
    </div>

    <!-- Formulário responsável por permitir a alteração dos dados do livro; as informações são enviadas pelo método POST. -->
    <form id="formulario" method="post">

        <div class="mb-4">
            <label for="tituloLivro" class="form-label">
                Nome do livro:
            </label>

            <!-- Campo preenchido com o nome atual do livro, recuperado do banco de dados. -->
            <input type="text" class="form-control" id="tituloLivro" name="tituloLivro" 
                placeholder="Digite o nome do livro" value="<?php echo $livro['nome']; ?>" required>
        </div>

        <div class="mb-4">
            <label for="urlCapa" class="form-label">
                URL da capa do livro:
            </label>

            <!-- Campo preenchido com o endereço atual da imagem da capa. -->
            <input type="url" class="form-control" id="urlCapa" name="urlCapa" 
                placeholder="https://exemplo.com/capa.jpg" value="<?php echo $livro['capa']; ?>" required>
        </div>

        <div class="mb-4">
            <label for="autor" class="form-label">
                Autor(a) do livro:
            </label>

            <!-- Campo preenchido com o nome atual do autor. -->
            <input type="text" class="form-control" id="autor" name="autor" 
                placeholder="Digite o nome do autor" value="<?php echo $livro['autor']; ?>" required>
        </div>

        <div class="mb-4">
            <label for="editora" class="form-label">
                Editora do livro:
            </label>

            <!-- Campo preenchido com o nome atual da editora. -->
            <input type="text" class="form-control" id="editora" name="editora"
                placeholder="Digite o nome do autor" value="<?php echo $livro['editora']; ?>" required>
        </div>

        <div class="mb-3">
            <label for="paginas" class="form-label">
                Número de páginas:
            </label>

            <!-- Campo preenchido com a quantidade total de páginas do livro. -->
            <input type="number" class="form-control" id="paginas" name="paginas" 
                placeholder="Digite o número de páginas" value="<?php echo $livro['numeroDePaginas']; ?>" min="1" required>
        </div>
        
        <div class="mb-3">
            <label for="paginasLidas" class="form-label">
                Total de páginas lidas:
            </label>

            <!-- Campo para informar a quantidade de páginas já lidas pelo usuário. -->
            <input type="number" class="form-control" id="paginasLidas" name="paginasLidas" 
                placeholder="Digite o número de páginas" required>
        </div>

        <div class="mb-4">
            <label for="estadoLivro" class="form-label">
                Estado do livro:
            </label>

            <!-- Lista de opções para definir o status atual de leitura do livro. -->
            <select class="form-select" id="estadoLivro" name="estadoLivro" required>
                <option value="" selected disabled>Selecione o estado do livro</option>
                <option value="lido">Lido</option>
                <option value="lendo">Lendo</option>
                <option value="queroLer">Quero ler</option>
            </select>
        </div>

        <!-- Área destinada à avaliação do livro por meio de estrelas. -->
        <div id="avaliacao">
            <div class="estrelas">
                <!-- Cada opção representa uma quantidade de estrelas que o usuário pode selecionar. -->
                <input type="radio" id="estrela1" name="avaliacao" value="1">
                <label for="estrela1">&#9733;</label>

                <input type="radio" id="estrela2" name="avaliacao" value="2">
                <label for="estrela2">&#9733;</label>

                <input type="radio" id="estrela3" name="avaliacao" value="3">
                <label for="estrela3">&#9733;</label>

                <input type="radio" id="estrela4" name="avaliacao" value="4">
                <label for="estrela4">&#9733;</label>

                <input type="radio" id="estrela5" name="avaliacao" value="5">
                <label for="estrela5">&#9733;</label>
            </div>
        </div>

        <!-- Botão responsável por enviar o formulário para salvar as alterações do livro. -->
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
