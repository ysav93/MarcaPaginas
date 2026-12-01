
<?php

include 'conexao.php';

// =========================================================
// CRIAÇÃO DA TABELA USUARIO
// =========================================================

$sqlUsuario = 'CREATE TABLE IF NOT EXISTS EntrePaginas.usuario (

    id INT NOT NULL AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    nomeDeUsuario VARCHAR(30) NOT NULL,
    senha TEXT NOT NULL,
    email TEXT NOT NULL,

    PRIMARY KEY (id),
    UNIQUE (nomeDeUsuario),
    UNIQUE (email)

) ENGINE = InnoDB';


// =========================================================
// CRIAÇÃO DA TABELA LIVRO
// =========================================================

$sqlLivro = 'CREATE TABLE IF NOT EXISTS EntrePaginas.livro (

    id INT NOT NULL AUTO_INCREMENT,
    nome TEXT NOT NULL,
    autor TEXT NOT NULL,
    editora VARCHAR(100) NOT NULL,
    capa TEXT NOT NULL,
    numeroDePaginas INT NOT NULL,
    statusLivro VARCHAR(10) NOT NULL,
    avaliacaoEstrelas TINYINT NULL,
    usuario_id INT NOT NULL,

    PRIMARY KEY (id, usuario_id),

    FOREIGN KEY (usuario_id)
    REFERENCES EntrePaginas.usuario (id)
    ON DELETE CASCADE
    ON UPDATE CASCADE

) ENGINE = InnoDB';


// =========================================================
// CRIAÇÃO DA TABELA GRUPO
// =========================================================

$sqlGrupo = 'CREATE TABLE IF NOT EXISTS EntrePaginas.grupo (

    id INT NOT NULL AUTO_INCREMENT,
    descricao TEXT NOT NULL,
    nome TEXT NOT NULL,
    imagemRepresentativa BLOB,
    codigoDeAcesso INT NOT NULL,
    usuario_id INT NOT NULL,
    mensagens LONGTEXT,

    PRIMARY KEY (id),
    UNIQUE (codigoDeAcesso),

    FOREIGN KEY (usuario_id)
    REFERENCES EntrePaginas.usuario (id)
    ON DELETE CASCADE
    ON UPDATE CASCADE

) ENGINE = InnoDB';


// =========================================================
// CRIAÇÃO DA TABELA COMUNIDADE
// =========================================================

$sqlComunidade = 'CREATE TABLE IF NOT EXISTS EntrePaginas.Comunidade (

    id INT NOT NULL AUTO_INCREMENT,
    nome TEXT NOT NULL,
    descricao TEXT NOT NULL,
    conviteGeral INT NOT NULL,
    imagemRepresentativa BLOB,
    usuario_id INT NOT NULL,
    mensagens LONGTEXT,

    PRIMARY KEY (id),

    FOREIGN KEY (usuario_id)
    REFERENCES EntrePaginas.usuario (id)
    ON DELETE CASCADE
    ON UPDATE CASCADE

) ENGINE = InnoDB';


// =========================================================
// CRIAÇÃO DA TABELA USUARIO_ENTRA_GRUPO
// =========================================================

$sqlUsuarioEntraGrupo = 'CREATE TABLE IF NOT EXISTS EntrePaginas.usuario_entra_grupo (

    usuario_id INT NOT NULL,
    grupo_id INT NOT NULL,

    PRIMARY KEY (usuario_id, grupo_id),

    FOREIGN KEY (usuario_id)
    REFERENCES EntrePaginas.usuario (id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

    FOREIGN KEY (grupo_id)
    REFERENCES EntrePaginas.grupo (id)
    ON DELETE CASCADE
    ON UPDATE CASCADE

) ENGINE = InnoDB';


// =========================================================
// CRIAÇÃO DA TABELA USUARIO_ENTRA_COMUNIDADE
// =========================================================

$sqlUsuarioEntraComunidade = 'CREATE TABLE IF NOT EXISTS EntrePaginas.usuario_entra_comunidade (

    comunidade_id INT NOT NULL,
    usuario_id INT NOT NULL,

    PRIMARY KEY (comunidade_id, usuario_id),

    FOREIGN KEY (comunidade_id)
    REFERENCES EntrePaginas.Comunidade (id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

    FOREIGN KEY (usuario_id)
    REFERENCES EntrePaginas.usuario (id)
    ON DELETE CASCADE
    ON UPDATE CASCADE

) ENGINE = InnoDB';


// =========================================================
// EXECUÇÃO E VERIFICAÇÃO DOS COMANDOS
// =========================================================

$tabelas = [
    "Usuario" => $sqlUsuario,
    "Livro" => $sqlLivro,
    "Grupo" => $sqlGrupo,
    "Comunidade" => $sqlComunidade,
    "Usuario entra grupo" => $sqlUsuarioEntraGrupo,
    "Usuario entra comunidade" => $sqlUsuarioEntraComunidade
];

foreach ($tabelas as $nome => $sql) {

    if (mysqli_query($conexao, $sql)) {
        echo "Tabela $nome criada ou já existente.<br>";
    } else {
        echo "Erro ao criar $nome: " . mysqli_error($conexao) . "<br>";
    }

}

?>

