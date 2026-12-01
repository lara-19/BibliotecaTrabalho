<?php
require_once "conexao.php";

$sql = "SELECT * FROM leitor";

$leitor = mysqli_prepare($conexao, $sql);
mysqli_stmt_execute($leitor);
$leitores = mysqli_stmt_get_result($leitor);

?>

<!DOCTYPE html>
<html>
<head>
     <link rel="stylesheet" href="style.css">

    <title>Listar Funcionario</title>
</head>
<body>

<h2>Lista de Leitores
</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>nome</th>
        <th>cpf</th>
        <th>email</th>
        <th>senha</th>
        <th>Foto</th>
        <th>Ação</th>
    </tr>

    <?php
    while ($l = mysqli_fetch_array($leitores)) {
    

    echo "<tr>";
        echo "<td> {$l['idleitor']} </td>";
        echo "<td>{$l['nome']} </td>";
        echo "<td>{$l['email']} </td>";
        echo "<td>{$l['cpf']} </td>";
        echo "<td>{$l['senha']} </td>";
        echo "<td>{$l['foto']} </td>";
        echo "<td><a href='editar_leitor.php?id={$l['idleitor']}'>Editar</a></td>";
    echo "</tr>";

    
    }
    ?>


</table>
    <br>
        <a href="tela_principal.php"> Voltar </a>
</body>
</html>
