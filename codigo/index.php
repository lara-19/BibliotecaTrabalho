<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
 
<body>
    
<h2>Seja Bem Vindo! Digite seu email e senha para acessar!</h2>

    <form action="verificar_login.php" method="post">
        E-mail: <br>
        <input type="text" name="email"> <br>
        Senha: <br>
        <input type="text" name="senha"> <br>

        <input type="submit" value="Logar">
    </form>

    <a href="principal.php">Não tenho cadastro.</a>

     
    <br>

</body>
</html>