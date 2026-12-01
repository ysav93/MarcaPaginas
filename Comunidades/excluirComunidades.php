<?php
session_start();
include("../BD/conexao.php");

// Somente usuários logados podem excluir.
if (!isset($_SESSION['idUsuario'])) {
    header("Location: ../usuarios/login.php");
    exit;
}

$idUsuario = (int) $_SESSION['idUsuario'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $idComunidade = (int) $_POST['idComunidade'];

    // Verifica se a comunidade pertence ao usuário.
    $consulta = mysqli_query($conexao, "
        SELECT id
        FROM Comunidade
        WHERE id = $idComunidade
        AND usuario_id = $idUsuario
    ");

    // Exclui somente se o usuário for o criador.
    if ($consulta && mysqli_num_rows($consulta) > 0) {

        mysqli_query($conexao, "
            DELETE FROM Comunidade
            WHERE id = $idComunidade
            AND usuario_id = $idUsuario
        ");
    }
}

// Retorna para a listagem.
header("Location: comunidades.php");
exit;
?>
