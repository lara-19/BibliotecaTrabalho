<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="salvar_leitor.php" method="post" enctype="multipart/form-data">

        <h1>CADASTRO DE LEITORES</h1>
        
        Nome: <br>
        <input type="text" name="nome"><br>

        E-mail: <br>
        <input type="text" name="email"><br>

        CPF: <br>
        <input type="text" name="cpf"><br>
        <br>

        Senha:<br>
        <input type="text" name="senha"> <br>
        <br>

        Foto: <br>
        <input type="file" name="foto"> <br><br>
        <br>

        
     <input type="submit" name="Cadastrar">

    </form>
    <br>
      <a href="principal.php"> Voltar </a>
</body>
</html>