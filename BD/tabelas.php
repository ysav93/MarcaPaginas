// Inclui o arquivo responsável pela conexão com o banco de dados.
    // A variável $conexao será utilizada para executar os comandos SQL.
    include 'conexao.php';


    // =========================================================
    // CRIAÇÃO DA TABELA USUARIO
    // =========================================================

    // Cria a tabela usuario caso ela ainda não exista no banco.
    $sqlUsuario = 'CREATE TABLE IF NOT EXISTS EntrePaginas.usuario (

                    // Identificador único de cada usuário.
                    // AUTO_INCREMENT faz o número aumentar automaticamente.
                    id INT NOT NULL AUTO_INCREMENT,

                    // Armazena o nome completo do usuário.
                    nome VARCHAR(100) NOT NULL,

                    // Armazena o nome de usuário utilizado na plataforma.
                    nomeDeUsuario VARCHAR(30) NOT NULL,

                    // Armazena a senha do usuário.
                    senha TEXT NOT NULL,

                    // Armazena o email do usuário.
                    email TEXT NOT NULL,

                    // Define o campo id como chave primária.
                    PRIMARY KEY (id))

                    // Define o mecanismo de armazenamento como InnoDB,
                    // que permite utilizar chaves estrangeiras.
                    ENGINE = InnoDB';


    // =========================================================
    // CRIAÇÃO DA TABELA LIVRO
    // =========================================================

    // Cria a tabela livro para armazenar os livros cadastrados.
    $sqlLivro = 'CREATE TABLE IF NOT EXISTS EntrePaginas.livro (

                 // Identificador do livro, gerado automaticamente.
                 id INT NOT NULL AUTO_INCREMENT,

                 // Nome ou título do livro.
                 nome TEXT NOT NULL,

                 // Nome do autor do livro.
                 autor TEXT NOT NULL,

                 // Nome da editora responsável pela publicação.
                 editora VARCHAR(100) NOT NULL,

                 // Caminho ou endereço da imagem da capa do livro.
                 capa TEXT NOT NULL,

                 // Quantidade total de páginas do livro.
                 numeroDePaginas INT NOT NULL,

                 // Indica o estado de leitura do livro.
                 // Exemplo: Lido, Lendo ou Quero Ler.
                 statusLivro VARCHAR(10) NOT NULL,

                 // Armazena a avaliação do livro em estrelas.
                 // NULL permite que o livro ainda não tenha avaliação.
                 avaliacaoEstrelas TINYINT NULL,

                 // Armazena o identificador do usuário
                 // responsável pelo cadastro do livro.
                 usuario_id INT NOT NULL,

                 // Define uma chave primária composta por id e usuario_id.
                 PRIMARY KEY (id, usuario_id),

                 // Cria um índice para facilitar buscas e relacionamentos
                 // utilizando o campo usuario_id.
                 INDEX fk_Livro_Usuario1_idx (usuario_id ASC) VISIBLE,

                 // Cria a chave estrangeira que relaciona
                 // o livro à tabela de usuários.
                 CONSTRAINT fk_Livro_Usuario1
                 FOREIGN KEY (usuario_id)

                 // Indica que o campo usuario_id referencia
                 // o campo id da tabela usuario.
                 REFERENCES EntrePaginas.usuario (id)

                 // Impede a exclusão de um usuário que possui livros
                 // relacionados a ele.
                 ON DELETE NO ACTION

                 // Impede que o identificador do usuário relacionado
                 // seja alterado enquanto houver esse relacionamento.
                 ON UPDATE NO ACTION)

                 // Define o mecanismo de armazenamento.
                 ENGINE = InnoDB';


    // =========================================================
    // CRIAÇÃO DA TABELA COMUNIDADES
    // =========================================================

    // Cria a tabela comunidades, responsável por armazenar
    // as comunidades públicas da plataforma.
    $sqlcomunidades = 'CREATE TABLE IF NOT EXISTS EntrePaginas.comunidades(

                     // Identificador único da comunidade.
                     // AUTO_INCREMENT gera um novo número automaticamente.
                     id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,

                     // Nome da comunidade.
                     nome TEXT NOT NULL,

                     // Descrição e informações sobre a comunidade.
                     descricao TEXT NOT NULL,

                     // Campo que armazena o convite geral da comunidade.
                     conviteGeral INT NOT NULL,

                     // Caminho ou endereço da imagem da comunidade.
                     imagem TEXT NOT NULL,

                     // Identificador do usuário que criou a comunidade.
                     Usuario_IDUsuario INT NOT NULL,

                     // Armazena as mensagens da comunidade.
                     // LONGTEXT permite armazenar um grande volume de texto.
                     mensagens LONGTEXT,

                     // Cria uma chave estrangeira para relacionar
                     // a comunidade ao usuário criador.
                     FOREIGN KEY (Usuario_IdUsuario)

                     // Indica que o identificador do criador
                     // corresponde ao id da tabela usuario.
                     REFERENCES EntrePaginas.usuario(id)

                     // Impede a exclusão do usuário criador
                     // enquanto a comunidade existir.
                     ON DELETE NO ACTION

                     // Impede alterações no identificador do criador.
                     ON UPDATE NO ACTION)

                     // Define o mecanismo de armazenamento.
                     ENGINE=InnoDB';


    // =========================================================
    // CRIAÇÃO DA TABELA Usuario_Entra_Comunidade
    // =========================================================

    // Cria uma tabela intermediária que relaciona usuários
    // às comunidades das quais eles participam.
    // Essa tabela representa um relacionamento muitos para muitos.
    $sqlusuarioEntraComunidade = 'CREATE TABLE IF NOT EXISTS EntrePaginas.Usuario_Entra_Comunidade (

                                 // Identificador da comunidade na qual o usuário participa.
                                 comunidade_idComunidade INT NOT NULL,

                                 // Identificador do usuário participante.
                                 Usuario_IdUsuario INT NOT NULL,

                                 // Define uma chave primária composta pelos dois campos.
                                 // Isso impede que o mesmo usuário participe duas vezes
                                 // da mesma comunidade.
                                 PRIMARY KEY (comunidade_idComunidade, Usuario_IdUsuario),

                                 // Cria uma chave estrangeira que relaciona a participação
                                 // à comunidade correspondente.
                                 FOREIGN KEY (comunidade_idcomunidade)

                                 // Referencia o identificador da tabela comunidades.
                                 REFERENCES EntrePaginas.comunidades (id)

                                 // CASCADE permite que, ao excluir uma comunidade,
                                 // suas participações sejam excluídas automaticamente.
                                 ON DELETE CASCADE

                                 // CASCADE permite propagar alterações no identificador
                                 // da comunidade para os registros relacionados.
                                 ON UPDATE CASCADE,

                                 // Cria outra chave estrangeira, agora para o usuário.
                                 FOREIGN KEY (Usuario_IdUsuario)

                                 // Relaciona o participante à tabela usuario.
                                 REFERENCES EntrePaginas.usuario (id))

                                 // CASCADE indica que as participações relacionadas
                                 // serão excluídas automaticamente caso o usuário seja excluído.
                                 ON DELETE CASCADE

                                 // CASCADE permite propagar alterações no identificador
                                 // do usuário para os registros de participação.
                                 ON UPDATE CASCADE

                                 // Define o mecanismo de armazenamento.
                                 ENGINE = InnoDB';


    // =========================================================
    // CRIAÇÃO DA TABELA GRUPO
    // =========================================================

    // Cria a tabela grupo para armazenar os grupos privados
    // criados pelos usuários da plataforma.
    $sqlgrupo = 'CREATE TABLE IF NOT EXISTS EntrePaginas.grupo (

                 // Identificador único do grupo.
                 id INT NOT NULL AUTO_INCREMENT,

                 // Descrição e informações sobre o grupo.
                 descricao TEXT NOT NULL,

                 // Nome do grupo.
                 nome TEXT NOT NULL,

                 // Caminho ou endereço da imagem representativa.
                 // Não é obrigatório preencher esse campo.
                 imagemRepresentativa TEXT,

                 // Código numérico utilizado para acessar o grupo.
                 codigoDeAcesso INT NOT NULL,

                 // Armazena as mensagens do grupo.
                 mensagens LONGTEXT,

                 // Identificador do usuário que criou o grupo.
                 Usuario_IdUsuario INT NOT NULL,

                 // Define o id como chave primária.
                 PRIMARY KEY (id),

                 // Cria uma chave estrangeira para relacionar
                 // o grupo ao seu criador.
                 FOREIGN KEY (Usuario_IdUsuario)

                 // Referencia o id da tabela usuario.
                 REFERENCES EntrePaginas.usuario (id)

                 // Impede a exclusão do criador enquanto
                 // o grupo ainda existir.
                 ON DELETE NO ACTION

                 // Impede alterações no id do usuário criador.
                 ON UPDATE NO ACTION)

                 // Define o mecanismo de armazenamento.
                 ENGINE = InnoDB';


    // =========================================================
    // CRIAÇÃO DA TABELA Usuario_Entra_Grupo
    // =========================================================

    // Cria a tabela intermediária responsável por relacionar
    // os usuários aos grupos privados dos quais participam.
    $sqlusuarioEntraGrupo = 'CREATE TABLE IF NOT EXISTS EntrePaginas.Usuario_Entra_Grupo (

                             // Identificador do usuário participante.
                             Usuario_IdUsuario INT NOT NULL,

                             // Identificador do grupo do qual participa.
                             Grupo_idGrupo INT NOT NULL,

                             // Define os dois campos como chave primária.
                             // Impede duplicidade de participação
                             // do mesmo usuário no mesmo grupo.
                             PRIMARY KEY (Usuario_IdUsuario, Grupo_idGrupo),

                             // Cria uma chave estrangeira para relacionar
                             // o grupo à tabela grupo.
                            FOREIGN KEY (Grupo_idGrupo)

                            // Referencia o identificador da tabela grupo.
                            REFERENCES EntrePaginas.grupo (id)

                            // CASCADE exclui automaticamente as participações
                            // quando o grupo correspondente é excluído.
                            ON DELETE CASCADE,

                             // Cria outra chave estrangeira
                             // para relacionar o grupo à tabela grupo.
                             FOREIGN KEY (Grupo_idGrupo)

                             // Referencia novamente o id da tabela grupo.
                             REFERENCES EntrePaginas.grupo (id)

                             // CASCADE exclui automaticamente os registros
                             // relacionados quando o grupo é excluído.
                             ON DELETE CASCADE;

                             // Define o mecanismo de armazenamento.
                             )ENGINE = InnoDB';


    // =========================================================
    // EXECUÇÃO DOS COMANDOS SQL
    // =========================================================

    // Executa o comando de criação da tabela usuario.
    mysqli_query($conexao, $sqlUsuario);

    // Executa o comando de criação da tabela livro.
    mysqli_query($conexao, $sqlLivro);

    // Executa o comando de criação da tabela comunidades.
    mysqli_query($conexao, $sqlcomunidades);

    // Executa o comando de criação da tabela intermediária
    // que relaciona usuários às comunidades.
    mysqli_query($conexao, $sqlusuarioEntraComunidade);

    // Executa o comando de criação da tabela grupo.
    mysqli_query($conexao, $sqlgrupo);

    // Executa o comando de criação da tabela intermediária
    // que relaciona usuários aos grupos.
    mysqli_query($conexao, $sqlusuarioEntraGrupo);


?>
Exibindo tabelas.php…
