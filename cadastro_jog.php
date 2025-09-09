<?php
include 'head.php';
?>


<?php
include "conexao.php";

// 
// Dados para pedir:

// Nome Completo
// CPF
// Data de Nascimento
// Posição
// Número da Camisa
// Altura
// Peso
// País de Origem
// E-mail
// Telefone
//  

$nome_jog = $_POST['nome_jog'];
$time_jog = $_POST['time_jog'];
$caetgoria_jog = $_POST ['caetgoria_jog'];
$cpf_jog  = $_POST['cpf_jog'];
$data_nasc = $_POST['data_nasc'];
$pais_original_jog  = $_POST['pais_original_jog'];
$altura_jog = $_POST['altura_jog'];
$peso_jog  = $_POST['peso_jog'];
$N_jog  = $_POST['N_jog'];
$posicao_jog  = $_POST['posicao_jog'];
$email_jog  = $_POST['email_jog'];
$telefone_jog  = $_POST['telefone_jog'];




$sql = "INSERT INTO sg_jogadores (nome_jog, time_jog, caetgoria_jog, cpf_jog, data_nasc, pais_original_jog, N_jog, altura_jog, peso_jog, posicao_jog, email_jog, telefone_jog) 
VALUES ('$nome_jog', '$time_jog', '$caetgoria_jog', '$cpf_jog', '$data_nasc', '$pais_original_jog', '$N_jog', '$altura_jog', '$peso_jog', '$posicao_jog', '$email_jog', '$telefone_jog')";



if(mysqli_query($conexao, $sql)){
   header("Location: listar_jog.php");
   }
else{
    echo"Falha ao cadastrar";
}
