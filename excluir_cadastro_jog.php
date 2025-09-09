<?php
include 'head.php';
?>
<?php 
//incluir o arquivo de conexãocom o banco de dados 
include "conexao.php";

// segundo passo resgatar o id enviado pelo link da pagina cadastro
$id_jog = $_GET['id_jog'];

// criar a stirng de exclusão por id

$sql_excluir_id = "DELETE FROM sg_jogadores WHERE id_jog = '$id_jog'";

if(mysqli_query($conexao, $sql_excluir_id)){
    header("Location: listar_jog.php");
    }
 else{
     echo"Falha ao excluir joagador";
 }
 
 ?>
