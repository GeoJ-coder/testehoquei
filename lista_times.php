<?php
include 'head.php';
?>
<?php
include 'conexao.php' 
?>


<?php

// Criando string em SQL para realizar a consulta
$sql_listar = "SELECT * FROM sg_times";

// Realizando a conexao com o banco de dados, executa o comando SQL e armazena o resultado na variável
$dados_db = mysqli_query($conexao, $sql_listar);

?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

<div class="fundo">
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="lista_times.php">Times</a></li>
            <li><a href="lista_jog.php">Jogadores</a></li>
            <li><a href="calendario.php">Calendario</a></li>
        </ul>
    </nav>


    <h2> Lista dos times cadastrados</h2>
    <br>

    <table class="table table-dark table-striped">
        <!-- thead = cabeçalho,  -->
        <thead>
            <tr>
                <!-- th = são os índices das colunas -->
                <th>TIME</th>
                <th>Categoria</th>
                <th>Região</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($dados = mysqli_fetch_array($dados_db)) { ?>
                <tr>
                    <td><?php echo $dados['nome_time']; ?></td>
                    <td><?php echo $dados['categoria_time']; ?></td>
                    <td><?php echo $dados['estado_time']; ?></td>
                </tr>
            <?php } ?>
        </tbody>

    </table>
</div>
<?php
include 'footer.php';
?>