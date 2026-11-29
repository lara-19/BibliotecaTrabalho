<?php
session_start();
 require_once "conexao.php";

 $nome = $_POST['nome'];
 $cpf = $_POST['cpf'];
 $email = $_POST['email'];
 $senha = $_POST['senha'];


 $nova_senha = password_hash($senha, PASSWORD_DEFAULT);

 $nome_arquivo = $_FILES['foto']['name'];
 $caminho_temporario = $_FILES['foto']['tmp_name'];

 $extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

  $novo_nome = uniqid() .".". $extensao;

$caminho_destino = "fotos_user/".$novo_nome;

move_uploaded_file($caminho_temporario,$caminho_destino);

$sql = "INSERT INTO funcionario (nome,cpf,email,senha,foto) VALUES (?,?,?,?,?)";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "sssss", $nome, $cpf, $email, $nova_senha, $novo_nome);

mysqli_stmt_execute($comando);

$sql2 = "SELECT * FROM funcionario WHERE email = ?";

$comando2 = mysqli_prepare($conexao, $sql2);

mysqli_stmt_bind_param($comando2, "s", $email);

mysqli_stmt_execute($comando2);

$resultado = mysqli_stmt_get_result($comando2);

$l = mysqli_fetch_array($resultado);

$_SESSION['idfuncionario'] = $l['idfuncionario'];
$_SESSION['nome'] = $l['nome'];
$_SESSION['email'] = $l['email'];


header("location:tela_principal.php");

?>