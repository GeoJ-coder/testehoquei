<?php
include 'head.php';
?>
<?php
   
$server_host = "localhost" ;
$server_user = "root";
$server_password ="";
$database_name = "sg_hoquei";

$conexao = mysqli_connect($server_host,$server_user ,$server_password,$database_name);
     
?>