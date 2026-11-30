<?php
session_start();
if (!isset($_SESSION['idUsuario'])) {
    header("Location: ../usuarios/login.php");
    exit;
}


include("../BD/conexao.php");


$idUsuario = (int) $_SESSION['idUsuario'];


$mensagem = "";

//entrar em grupo pelo pin 
if(isset($_POST['entrar'])){
    $pin=(int)$_POST['pin'];

    $sqlBusca="SELECT id FROM grupo
    WHERE codigoDeAcesso=$pin";

    $resultadoBusca=mysqli_query($conexao,$sqlBusca);
if(mysqli_num_rows($resultadoBusca)>0){
    $grupoEncontrado=mysqli_fetch_assoc($resultadoBusca);

    $idGrupo=(int)$grupoEncontrado['id'];

    $sqlVerificarParticipacao="SELECT FROM Usuario_Entra_Grupo
     WHERE Usuario_IdUsuario=$idUsuario
     AND Grupo_idGrupo=$idGrupo";

     $resultadoParticipacao=mysqli_query(
        $conexao,$sqlVerificarParticipacao
     );
      if (mysqli_num_rows($resultadoParticipacao) == 0) {

            $sqlEntrar = "INSERT INTO Usuario_Entra_Grupo
            (Usuario_IdUsuario, Grupo_idGrupo)

            VALUES
            ($idUsuario, $idGrupo)";

            if (mysqli_query($conexao, $sqlEntrar)) {

                header("Location: grupos.php?id=$idGrupo");
                exit;

            } else {

              echo"<script>
    alert('Não foi possível entrar o grupo.');
    </script>";
            }

        } else {

            // Caso já participe, abre o grupo
            header("Location: grupos.php?id=$idGrupo");
            exit;
        }

    } else {

       echo"<script>
    alert('Nenhum grupo foi encontrado com esse PIN.');
    </script>";
    }
}
if(isset($_POST['sair'])){
    $idGrupo=(int)$_POST['idGrupo'];
    $sqlSair="DELETE FROM Usuario_Entra_Grupo
    WHERE Usuario_IdUsuario=$idUsuario
    AND Grupo_idGrupo=$idGrupo";
    mysqli_query($conexao,$sqlSair);

    header("Location:grupos.php");
    exit;
    
}

    }
?>