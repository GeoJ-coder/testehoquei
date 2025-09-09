<?php
include 'head.php';
?>

<?php
//incluir conexao com bd
include "conexao.php";
// resgata as informçaoes


$id_time = $_POST ['id_time'];    
$nome_time = $_POST['nome_time'];
$categoria_time = $_POST['categoria_time'];
$estado_time = $_POST['estado_time'];

// criando string em sql para atualizar as informaçoes
$sql_update = "UPDATE sg_times
 SET nome_time = '$nome_time' ,categoria_time = '$categoria_time' , estado_time = '$estado_time' 
WHERE sg_times.id_time = '$id_time'";



if(mysqli_query($conexao, $sql_update)){
   header("Location: listar_time.php");
   }
else{
    echo"Falha ao cadastrar";
}

?>