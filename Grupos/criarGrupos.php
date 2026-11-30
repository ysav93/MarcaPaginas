<?php
session_start();

if(!isset($_SESSION['idUsuario'])){
    header("Location:../usuarios/login.php");
    exit;
}
include("../BD/conexão.php");

$idUsuario=(int)$_SESSION['idUsuario'];
$mensagem="";

if(isset($_POST['criar'])){
$nome=mysqli_real_escape_string($conexao,trim($_POST['nome']));
$descricao=mysqli_real_escape_string($conexao,trim($_POST['descricao']));
$imagem=mysqli_real_escape_string($conexao,trim($_POST['imagem']));

if(empty($nome) || empty($descricao)){
    echo"<script>
    alert('Preencha o nome e a descrição do grupo.');
    </script>";
}
else{
    $pin=random_int(1000,9999);
    $sqlVerificar="SELECT id FROM grupo
    WHERE codigoDeAcesso=$pin";

    $sqlresultadoVerificar=mysqli_query($conexao,$sqlVerificar);

    while(mysqli_num_rows($sqlresultadoVerificar) > 0){
        $pin=random_int(1000,9999);
        $sqlVerificar="SELECT id FROM grupo
        WHERE codigoDeAcesso=$pin";

        $sqlresultadoVerificar=mysqli_query($conexao,$sqlVerificar);

    }
  $sqlCriar="INSERT INTO grupo
  (nome,descricao,imagemRepresentativa,codigoDeAcesso,mensagens,Usuario_IdUsuario)
  VALUES
  ('$nome','$descricao','$imagem','$pin','[]',$idUsuario)";
  
  if(mysqli_query($conexao,$sqlCriar)){
    $idGrupo=mysqli_insert_id($conexao);
    $sqlParticipante="INSERT INTO Usuario_Entra_Grupo
    (UsaurioIdUsuario,Grupo_idGrupo)
    VALUES 
    ($idUsuario,$idGrupo)";

    if(mysqli_query($conexao,$sqlParticipante)){
        $_SESSION['pinCriado']=$pin;
        header("Location:grupos.php?id=$idGrupo");
        exit;

    }else{
        echo"<script>
    alert('O grupo foi criado,mas não foi possível adicionar voce.');
    </script>";
      
    } 
    }else{
        echo"<script>
    alert('Não foi possível criar o grupo.');
    </script>";
    }
    
  }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Grupo</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    
    <link rel="stylesheet" href="styleGrupos.css">
</head>
<body>
     <div class="container formulario-grupo">

        <h1>Criar Grupo Privado</h1>

        <p>
            Crie um grupo para compartilhar suas leituras
            com pessoas escolhidas por você.
        </p>

        <!-- Apresenta mensagem de erro, caso exista -->
        <?php if (!empty($mensagem)) { ?>

            <div class="alert alert-danger">
                <?php echo htmlspecialchars($mensagem); ?>
            </div>

        <?php } ?>

        <!-- Formulário para criar o grupo -->
        <form method="POST" action="criarGrupos.php">

            <div class="mb-3">

                <label for="nome" class="form-label">
                    Nome do grupo
                </label>

                <input type="text"
                       name="nome"
                       id="nome"
                       class="form-control"
                       maxlength="100"
                       required>

            </div>

            <div class="mb-3">

                <label for="descricao" class="form-label">
                    Descrição
                </label>

                <textarea name="descricao"
                          id="descricao"
                          class="form-control"
                          rows="4"
                          required></textarea>

            </div>

            <div class="mb-3">

                <label for="imagem" class="form-label">
                    Link da imagem representativa (opcional)
                </label>

                <input type="url"
                       name="imagem"
                       id="imagem"
                       class="form-control"
                       placeholder="https://...">

            </div>

            <button type="submit"
                    name="criar"
                    class="btn botao-principal">

                Criar grupo

            </button>

            <a href="grupos.php"
               class="btn botao-secundario">

                Voltar

            </a>

        </form>

    </div>
</body>
</html>