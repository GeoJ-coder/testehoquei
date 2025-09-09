
<?php
include 'head.php';
?>

<?php
// incluir o arquivo de conexão com banco de dados 
include "conexao.php";
include "header.php";

// Criando string SQL para realizar a consulta
$sql_listar = "SELECT * FROM sg_times";

// Realizando a conexão com o banco de dados, executa o comando SQL e armazena o resultado na variável
$dados_db = mysqli_query($conexao, $sql_listar);

?>

    <h2>Lista dos times cadastrados</h2>

    <table class="table table-dark table-striped">
        <!-- thead = cabeçalho,  -->
        <thead>
            <tr>
                <!-- th = são os índices das colunas -->
                <th>TIME</th>
                <th>Categoria</th>
                <th>Região</th>
                <th>Atualizar</th>
                <th>Excluir</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($dados = mysqli_fetch_array($dados_db)) { ?>
                <tr>
                    <td><?php echo $dados['nome_time']; ?></td>
                    <td><?php echo $dados['categoria_time']; ?></td>
                    <td><?php echo $dados['estado_time']; ?></td>
                    <td><a href="form_atualizar_cadastro_time.php?id_time=<?php echo $dados['id_time']?>">Atualizar</a></td>
                    <td><a href="excluir_cadastro_time.php?id_time=<?php echo $dados['id_time']?>">Excluir</a></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<a href="listar_jog.php">Ver Jogadores</a>

<?php include "footer.php" ?>