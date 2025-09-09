<?php
include 'head.php';
?>
<?php
//incluir conexao com bd
include "conexao.php";
// resgata as informçaoes


$id_jog = $_POST ['id_jog'];    
$nome_jog = $_POST['nome_jog'];
$time_jog = $_POST['time_jog'];
$caetgoria_jog = $_POST['caetgoria_jog'];
$posicao_jog = $_POST['posicao_jog'];

$cpf_jog  = $_POST['cpf_jog'];
$data_nasc = $_POST['data_nasc'];
$pais_original_jog  = $_POST['pais_original_jog'];
$altura_jog = $_POST['altura_jog'];
$peso_jog  = $_POST['peso_jog'];
$N_jog  = $_POST['N_jog'];
$email_jog  = $_POST['email_jog'];
$telefone_jog  = $_POST['telefone_jog'];

// criando string em sql para atualizar as informaçoes
$sql_update = "UPDATE sg_jogadores SET nome_jog = '$nome_jog', time_jog = '$time_jog', 
caetgoria_jog = '$caetgoria_jog', posicao_jog = '$posicao_jog', cpf_jog = '$cpf_jog', 
data_nasc = '$data_nasc', pais_original_jog = '$pais_original_jog', altura_jog = '$altura_jog',
 peso_jog = '$peso_jog', N_jog = '$N_jog', email_jog = '$email_jog', telefone_jog = '$telefone_jog'
  WHERE id_jog = '$id_jog'";







if(mysqli_query($conexao, $sql_update)){
   header("Location: listar_jog.php");
   }
else{
    echo"Falha ao cadastrar";
}

?>