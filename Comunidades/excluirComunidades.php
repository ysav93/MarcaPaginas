<?php

// Inicia a sessão e conecta ao banco de dados.
session_start();
include("../BD/conexao.php");

// Verifica se o usuário está logado.
if (!isset($_SESSION['idUsuario'])) {
    header("Location: ../usuarios/login.php");
    exit();
}

// Recupera o ID do usuário logado.
$idUsuario = (int) $_SESSION['idUsuario'];

// Verifica se o formulário foi enviado por POST.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Recupera o ID da comunidade que será excluída.
    $idComunidade = (int) $_POST['idComunidade'];

    // Verifica se a comunidade pertence ao usuário logado.
    $consulta = mysqli_query($conexao, "
        SELECT idComunidade
        FROM comunidades
        WHERE idComunidade = $idComunidade
        AND Usuario_IDUsuario = $idUsuario
    ");

    // Só permite excluir se o usuário for o criador.
    if ($consulta && mysqli_num_rows($consulta) > 0) {

        // Exclui a comunidade e suas participações relacionadas,
        // devido ao ON DELETE CASCADE.
        $excluir = mysqli_query($conexao, "
            DELETE FROM comunidades
            WHERE idComunidade = $idComunidade
            AND Usuario_IDUsuario = $idUsuario
        ");
    }
}

// Retorna para a página das comunidades.
header("Location: comunidades.php");
exit();

?>
