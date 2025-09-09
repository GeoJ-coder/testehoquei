<?php
include 'head.php';
?>
<!-- 
Dados para pedir:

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
include 'header.php';
?>
<div class="forms">
    <div class="card" style="width:400px">

        <h3>Cadastrar Jogador</h3>
        <form action="cadastro_jog.php" method="POST">
            <br>
            <label for="nome_jog">Nome Completo</label>
            <input type="text" name="nome_jog" id="nome_jog">
            <br>
            <label for="time_jog">Nome do Time</label>
            <input type="text" name="time_jog" id="time_jog">
            <br>
            <label for="caetgoria_jog">Categoria do time:</label>
                <select id="caetgoria_jog" name="caetgoria_jog" required>
                        <option value="">Selecione a categoria</option>
                        <option value="sub15">Sub 15</option>
                        <option value="sub18">Sub 18</option>
                        <option value="sub21">Sub 21</option>
                        <option value="adulta">Adulta</option>
                </select>
            <br>
            <label for="cpf_jog">CPF</label>
            <input type="text" name="cpf_jog" id="cpf_jog" required>
            <br>
            <label for="data_nasc">Data de Nascimento</label>
            <input type="date" name="data_nasc" id="data_nasc" required>
            <br>
            <label for="pais_original_jog">Posição</label>
                <select id="pais_original_jog" name="pais_original_jog" required>
                    <option value="">Selecione a posição</option>
                    <option value="goleiro">Goleiro </option>
                        <option value="defesa">Defesa </option>
                        <option value="atacante">Atacante </option>
                </select>
            <br>
            <label for="N_jog">Número da Camisa</label required>
            <input type="text" name="N_jog" id="N_jog" required>
            <br>
            <label for="altura_jog">Altura (em cm)</label>
            <input type="text" name="altura_jog" id="altura_jog" required>
            <br>
            <label for="peso_jog">Peso (em kg)</label>
            <input type="text" name="peso_jog" id="peso_jog" required>
            <br>
            <label for="posicao_jog">País de Origem</label >
            <input type="text" name="posicao_jog" id="posicao_jog" required>
            <br>
            <label for="email_jog">E-mail</label>
            <input type="email" name="email_jog" id="email_jog" required>
            <br>
            <label for="telefone_jog">Telefone</label>
            <input type="text" name="telefone_jog" id="telefone_jog" required>
            <br>
            <input type="submit" value="cadastrar jogador" class="btn btn-primary">

        </form>
        
    </div>
</div>
<?php
include 'footer.php';
?>