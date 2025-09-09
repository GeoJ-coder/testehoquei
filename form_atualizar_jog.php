<?php
include 'head.php';
?>

<?php 
//incluir o arquivo de conexãocom o banco de dados 
include "conexao.php";
include "header.php";
// segundo passo resgatar o id enviado pelo link da pagina cadastro
$id_jog = $_GET['id_jog'];

// criar a stirng de seleçao por id

$sql_por_id = "SELECT * FROM sg_jogadores WHERE id_jog = '$id_jog'";





//executar a conexão com o bd  executar o comando em sql
$dados_bd_id = mysqli_query($conexao, $sql_por_id);

// coneverter o dados obitdos em um array associativo
$dados_id = mysqli_fetch_array($dados_bd_id);

?>

<h3>ATUALIZAÇÃO DOS DADOS CADASTRAIS</h3>
<p>OBS : NÃO DEIXAR CAMPOS EM BRANCO...</p><br>



<div class="forms">
    <div class="card">
        <form action="atualizar_cadastro_jog.php" method="POST">

        <!-- input do tip hidden para ocultar do usuaro o id -->
            <input type="hidden" name="id_jog" value="<?php echo $dados_id['id_jog'];?>">

            <form action="cadastro_jog.php" method="POST">
            <br>
            <label for="nome_jog">Nome Completo</label>
            <input type="text" name="nome_jog" id="nome_jog" value="<?php echo $dados_id['nome_jog'];?>" required>
            <br>
            <label for="time_jog">Nome do Time</label>
            <input type="text" name="time_jog" id="time_jog" value="<?php echo $dados_id['time_jog'];?>" required>
            <br>
            <label for="caetgoria_jog">Categoria do time:</label>
                <select id="caetgoria_jog" name="caetgoria_jog" value="<?php echo $dados_id['caetgoria_time'];?>" required>
                        <option value="sub15">Sub 15</option>
                        <option value="sub18">Sub 18</option>
                        <option value="sub21">Sub 21</option>
                        <option value="adulta">Adulta</option>
                </select>
            <br>
            <label for="cpf_jog">CPF</label>
            <input type="text" name="cpf_jog" id="cpf_jog"  value="<?php echo $dados_id['cpf_jog'];?>"  required>
            <br>
            <label for="data_nasc">Data de Nascimento</label>
            <input type="date" name="data_nasc" id="data_nasc" value="<?php echo $dados_id['data_nasc'];?>"  required>
            <br>
            <label for="pais_original_jog">Posição</label>
                <select id="pais_original_jog" name="pais_original_jog"  value="<?php echo $dados_id['pais_original_jog'];?>" required>
                        <option value="goleiro">Goleiro </option>
                        <option value="defesa">Defesa </option>
                        <option value="atacante">Atacante </option>
                </select>
            <br>
            <label for="N_jog">Número da Camisa</label >
            <input type="text" name="N_jog" id="N_jog" value="<?php echo $dados_id['N_jog'];?>" required>
            <br>
            <label for="altura_jog">Altura (em cm)</label>
            <input type="text" name="altura_jog" id="altura_jog" value="<?php echo $dados_id['altura_jog'];?>" required>
            <br>
            <label for="peso_jog">Peso (em kg)</label>
            <input type="text" name="peso_jog" id="peso_jog"  value="<?php echo $dados_id['peso_jog'];?>" required>
            <br>
            <label for="posicao_jog">País de Origem</label >
            <input type="text" name="posicao_jog" id="posicao_jog" value="<?php echo $dados_id['posicao_jog'];?>" required>
            <br>
            <label for="email_jog">E-mail</label>
            <input type="email" name="email_jog" id="email_jog" value="<?php echo $dados_id['email_jog'];?>" required>
            <br>
            <label for="telefone_jog">Telefone</label>
            <input type="text" name="telefone_jog" id="telefone_jog" value="<?php echo $dados_id['telefone_jog'];?>" required>
            <br>



            
            

            <input type="submit" value="Atualizar Cadastro do jogador" >
        </form>
    </div>
</div>
<?php include "footer.php" ?>