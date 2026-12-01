<?php
require_once "conexao.php";

$id = $_POST['idleitor'];
$nome = $_POST['nome'];
$email = $_POST['cpf'];
$cpf = $_POST['email'];
$senha = $_POST['senha'];

if ($_FILES['foto']['name'] != "") {

    $nome_arquivo = $_FILES['foto']['name'];

    $caminho_temporario = $_FILES['foto']['tmp_name'];

    $extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

    $novo_nome = uniqid() . "." . $extensao;

    $caminho_destino = "fotos_user/" . $novo_nome;

    move_uploaded_file($caminho_temporario, $caminho_destino);

    $foto = $novo_nome;

} else {

    $sql2 = "SELECT foto FROM leitor WHERE idleitor = ?";

    $comando2 = mysqli_prepare($conexao, $sql2);

    mysqli_stmt_bind_param($comando2, "i", $id);

    mysqli_stmt_execute($comando2);

    $resultado = mysqli_stmt_get_result($comando2);

    $l = mysqli_fetch_array($resultado);

    $foto = $l['foto'];

}

$sql = "UPDATE leitor SET nome = ?, email = ?, cpf = ?, senha = ?, foto = ? WHERE idfuncionario = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "sssssi", $nome, $email, $cpf, $senha, $foto, $id);

mysqli_stmt_execute($comando);

header("location: listar_leitor.php");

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