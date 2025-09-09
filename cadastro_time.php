<?php
include 'head.php';
?>
<?php
include "conexao.php";

$nome_time = $_POST['nome_time'];
$categoria_time = $_POST['categoria_time'];
$estado_time = $_POST['estado_time'];


$sql = "INSERT INTO sg_times (nome_time, categoria_time, estado_time) 
VALUES ( '$nome_time', '$categoria_time', '$estado_time')";


if(mysqli_query($conexao, $sql)){
   header("Location: listar_time.php");
   }
else{
    echo"Falha ao cadastrar";
}

?>