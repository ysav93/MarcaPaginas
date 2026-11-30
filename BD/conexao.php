<?php
    $servidor   = "localhost";
    $usuario    = "root";
    $senha      = "";
    $bd         = "EntrePaginas";
    $porta     = 3307;

    $conexao = mysqli_connect($servidor, $usuario, $senha, $bd,$porta);

    if (!$conexao) {
        die("Conexão falhou: " . mysqli_connect_error());
    }
?>
