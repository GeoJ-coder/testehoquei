<?php
include 'head.php';
?>


<?php 
//incluir o arquivo de conexãocom o banco de dados 
include "conexao.php";
include "header.php";
// segundo passo resgatar o id enviado pelo link da pagina cadastro
$id_time = $_GET['id_time'];

// criar a stirng de seleçao por id

$sql_por_id = "SELECT * FROM sg_times WHERE id_time = '$id_time'";

//executar a conexão com o bd  executar o comando em sql
$dados_bd_id = mysqli_query($conexao, $sql_por_id);

// coneverter o dados obitdos em um array associativo
$dados_id = mysqli_fetch_array($dados_bd_id);

?>




<div class="forms">
    <h3>ATUALIZAÇÃO DOS DADOS CADASTRAIS</h3>
    <p>OBS : NÃO DEIXAR CAMPOS EM BRANCO...</p><br>
    <form action="atualizar_cadastro_time.php" method="POST">

    <!-- input do tip hidden para ocultar do usuaro o id -->
        <input type="hidden" name="id_time" value="<?php echo $dados_id['id_time'];?>">


        <label for="nome_time">Nome do time</label>
                <input type="text" name="nome_time" id="nome_time" placeholder="digite aqui" value="<?php echo $dados_id['nome_time'];?>" required>

                <label for="categoria_time">Categoria do time:</label>
            <select id="categoria_time" name="categoria_time" value="<?php echo $dados_id['categoria_time'];?>" required>>
                    <option value="sub15">Sub 15</option>
                    <option value="sub18">Sub 18</option>
                    <option value="sub21">Sub 21</option>
                    <option value="adulta">Adulta</option>
            </select> 

            <label for="estado_time">Região do time:</label>
            <select id="estado_time" name="estado_time" value="<?php echo $dados_id['estado_time'];?>"  required> 
                <option value="Acre(AC)">Acre (AC)</option>
                <option value="Alagoas (AL)">Alagoas (AL)</option>
                <option value="Amapá (AP)">Amapá (AP)</option>
                <option value="Amazonas (AM)">Amazonas (AM)</option>
                <option value="Bahia (BA)">Bahia (BA)</option>
                <option value="Distrito Federal (DF)">Distrito Federal (DF)</option>
                <option value="Espírito Santo (ES)">Espírito Santo (ES)</option>
                <option value="Goiás (GO)">Goiás (GO)</option>
                <option value="Ceará (CE)">Ceará (CE)</option>
                <option value="Maranhão (MA)">Maranhão (MA)</option>
                <option value="Mato Grosso (MT)">Mato Grosso (MT)</option>
                <option value="Mato Grosso do Sul (MS)">Mato Grosso do Sul (MS)</option>
                <option value="Minas Gerais (MG)">Minas Gerais (MG)</option>
                <option value="Pará (PA)">Pará (PA)</option>
                <option value="Paraíba (PB)">Paraíba (PB)</option>
                <option value="Paraná (PR)">Paraná (PR)</option>
                <option value="Pernambuco (PE)">Pernambuco (PE)</option>
                <option value="Piauí (PI)">Piauí (PI) </option>
                <option value="Rio de Janeiro (RJ)">Rio de Janeiro (RJ) </option>
                <option value="Rio Grande do Norte (RN)">Rio Grande do Norte (RN)</option>
                <option value="Rio Grande do Sul (RS)"> Rio Grande do Sul (RS)</option>
                <option value="Rondônia (RO)">Rondônia (RO) </option>
                <option value="Roraima (RR)">Roraima (RR) </option>
                <option value="Santa Catarina (SC)">Santa Catarina (SC)</option>
                <option value="São Paulo (SP)"> São Paulo (SP)</option>
                <option value="Sergipe (SE)"> Sergipe (SE)</option>
                <option value="Tocantins (TO)">Tocantins (TO) </option>
            </select> 

        <input type="submit" value="Atualizar Cadastro do Time" >
    </form>
</div>
<?php include "footer.php" ?>