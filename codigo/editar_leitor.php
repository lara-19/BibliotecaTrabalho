<?php
session_start();
require_once "conexao.php";

$id = $_SESSION['idleitor'];

$sql = "SELECT * FROM leitor WHERE idleitor = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $id);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$l = mysqli_fetch_array($resultado);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leitor</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="resultado_leitor.php" method="post" enctype="multipart/form-data">

        <h1>CADASTRO DE LEITORES</h1>
       
        <input type="text" name="idleitor"
         value="<?php echo $l['idleitor']; ?>">
        Nome: <br>
         <input type="text" name="nome"
         value="<?php echo $l['nome']; ?>">
        <br>
        E-mail: <br>
       <input type="text" name="email"
          value="<?php echo $l['email']; ?>"><br>

        CPF: <br>
        <input type="text" name="cpf"
        value="<?php echo $l['cpf']; ?>"><br>
        <br>

        Senha:<br>
         <input type="text" name="senha"
        value="<?php echo $l['senha']; ?>">
         <br><br>

        Foto atual: <?php echo $l['foto']; ?>
        <br><br>

        
     <input type="submit" name="Salvar Alterações">

    </form>
    <br>
      <a href="principal.php"> Voltar </a>
</body>
</html>