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
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
<?php 
// incluir o arqv de conexao com bamco de dados 
include "conexao.php";

//criando string em sql para realizar a consulta
$sql_listar = " SELECT * FROM sg_jogadores";

//realzando a conexao com o banco de dados executa o comando sql armazena o resultado na varialvel
$dados_db = mysqli_query($conexao, $sql_listar);

?>

<nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="lista_times.php">Times</a></li>
        <li><a href="lista_jog.php">Jogadores</a></li>
        <li><a href="calendario.php">Calendario</a></li>
    </ul>
</nav>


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
            </tr>
        <?php } ?>
    </tbody>
    
</table>

<?php
include 'footer.php';
?>