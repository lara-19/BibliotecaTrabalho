<?php

session_start();
require_once "conexao.php";

$data_entrega = $_POST['data_entrega'];
$data_recebimento = $_POST['data_recebimento'];
$idleitor = $_POST['idleitor'];
$idfuncionario = $_SESSION['idfuncionario'];

if (isset($_POST['livros'])) {

    $idlivro = $_POST['livros'][0];

    $sql = "INSERT INTO emprestimo
    (data_entrega, data_recebimento, idleitor, idlivro, idfuncionario)
    VALUES (?, ?, ?, ?, ?)";

    $comando = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($comando, "ssiii",
    $data_entrega,
    $data_recebimento,
    $idleitor,
    $idlivro,
    $idfuncionario);

    mysqli_stmt_execute($comando);

    header("location:listar_emprestimo.php");
    exit;

} else {
    echo "Selecione um livro!";
}

?>