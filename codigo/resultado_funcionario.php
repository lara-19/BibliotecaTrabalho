<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION['idfuncionario'])) {
    header("Location: index.php");
    exit;
}

$id = $_SESSION['idfuncionario'];

$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$email = $_POST['email'];
$senha = $_POST['senha'];

$sql2 = "SELECT * FROM funcionario WHERE idfuncionario = ?";

$comando2 = mysqli_prepare($conexao, $sql2);

mysqli_stmt_bind_param($comando2, "i", $id);

mysqli_stmt_execute($comando2);

$resultado = mysqli_stmt_get_result($comando2);

$l = mysqli_fetch_array($resultado);

if ($senha != "") {
    $senha = password_hash($senha, PASSWORD_DEFAULT);
} else {
    $senha = $l['senha'];
}

if ($_FILES['foto']['name'] != "") {

    $nome_arquivo = $_FILES['foto']['name'];

    $caminho_temporario = $_FILES['foto']['tmp_name'];

    $extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

    $novo_nome = uniqid() . "." . $extensao;

    $caminho_destino = "fotos_user/" . $novo_nome;

    move_uploaded_file($caminho_temporario, $caminho_destino);

    $foto = $novo_nome;

} else {
      $foto = $l['foto'];

}


$sql = "UPDATE funcionario SET nome = ?, cpf = ?, email = ?, senha = ?, foto = ? WHERE idfuncionario = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "sssssi", $nome, $cpf, $email, $senha, $foto, $id);

mysqli_stmt_execute($comando);

$_SESSION['nome'] = $nome;
$_SESSION['email'] = $email;


header("location: depoisdeform.php");

exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="style.css">

</head>
<body>
    
</body>
</html>
