<?php
require_once "conexao.php";

$sql = "SELECT * FROM emprestimo";

$emprestimo = mysqli_prepare($conexao, $sql);
mysqli_stmt_execute($emprestimo);
$emprestimos = mysqli_stmt_get_result($emprestimo);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Listar Emprestimo</title>
     <link rel="stylesheet" href="style.css">

</head>
<body>

<h2>Lista de Emprestimos
</h2>

<table border="1">
    <tr>
        <th>Data de Entrega</th>
        <th>Data de Devolução</th>
        <th>Leitor</th>
        <th>Livro</th>
        
    </tr>

    <?php
    while ($l = mysqli_fetch_array($emprestimos)) {
    

    echo "<tr>";
        echo "<td> {$l['data_entrega']} </td>";
        echo "<td>{$l['data_recebimento']} </td>";
        echo "<td>{$l['idleitor']} </td>";
        echo "<td>{$l['idlivro']} </td>";
        echo "<td><a href='editar_emprestimo.php?id={$l['idleitor']}'>Editar</a></td>";
    echo "</tr>";

    
    }
    ?>


</table>
    <br>
        <a href="tela_principal.php"> Voltar </a>
</body>
</html>
