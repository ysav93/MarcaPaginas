
<?php
session_start();

// Verifica se o usuário está logado.
if (!isset($_SESSION['idUsuario'])) {
    header("Location: ../Usuários/login.php");
    exit();
}

include("../BD/conexao.php");

$idUsuario = (int) $_SESSION['idUsuario'];
$idComunidade = (int) ($_POST['idComunidade'] ?? 0);

// Verifica se o ID é válido.
if ($idComunidade <= 0) {
    header("Location: comunidades.php");
    exit();
}

// Exclui somente se o usuário for o criador.
$sql = "DELETE FROM Comunidade
        WHERE id = ?
        AND usuario_id = ?";

$stmt = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $idComunidade,
    $idUsuario
);

mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);

// Volta para a página de comunidades.
header("Location: comunidades.php");
exit();
?>


