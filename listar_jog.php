
<?php
include 'head.php';
?>
<!-- 
Nome Completo
CPF
Data de Nascimento
Posição
Número da Camisa
Altura
Peso
País de Origem
E-mail
Telefone 
-->

<?php 
// incluir o arqv de conexao com bamco de dados 
include "conexao.php";
include "header.php" ;

//ciando string em sql para realizar a consulta
$sql_listar = " SELECT * FROM sg_jogadores";

//realzando a conexao com o banco de dados executa o comando sql armazena o resultado na varialvel
$dados_db = mysqli_query($conexao, $sql_listar);

?>



<h2>Lista dos jogadores cadastrados</h2>

<table class="table table-dark table-striped">
    <!-- thead = cabeçalho,  -->
    <thead>
        <tr> 
            <!-- th = são os indeces das colunas -->
            <th> Nome </th>
            <th> TIME</th>
            <th>País</th>
            <th>Categoria</th>
            <th> Atualizar </th>
            <th> Excluir </th>
        </tr>
    </thead>
<!-- corpo da tabela -->
    <tbody>
        <?php while($dados = mysqli_fetch_array($dados_db)){ ?>
            <tr>
                <td><?php echo $dados['nome_jog']; ?></td>
                <td><?php echo $dados['time_jog']; ?></td>
                <td><?php echo $dados['posicao_jog']; ?></td>
                <td><?php echo $dados['caetgoria_jog']; ?></td>
                <td><a href="form_atualizar_jog.php?id_jog=<?php echo $dados['id_jog']?>">Atualizar</a></td>
                <td><a href="excluir_cadastro_jog.php?id_jog=<?php echo $dados['id_jog']?>">Excluir</a></td>
            </tr>
        <?php } ?>
    </tbody>
    
</table>
<a href="form_cadastro_jog.php">cadastrar jogadores</a>

<?php
include 'footer.php';
?>