<?php
include 'head.php';
?>
<?php 
//incluir o arquivo de conexãocom o banco de dados 
include "conexao.php";

// segundo passo resgatar o id enviado pelo link da pagina cadastro
$id_time = $_GET['id_time'];

// criar a stirng de exclusão por id

$sql_excluir_id = "DELETE FROM sg_times WHERE id_time = '$id_time'";

if(mysqli_query($conexao, $sql_excluir_id)){
    header("Location: listar_time.php");
    }
 else{
     echo"Falha ao excluir aluno";
 }
 
 ?>
