<?php
include 'head.php';
?>
<?php
include 'header.php';
?>
<div class="forms">
    <div class="card" style="width:400px">
        <h1>Cadastro do time</h1>

        <form action="cadastro_time.php" method="POST">

                <label for="nome_time">Nome do time</label>
                <input type="text" name="nome_time" id="nome_time" placeholder="digite aqui" required>
            <br>
            <label for="categoria_time">Categoria do time:</label>
            <select id="categoria_time" name="categoria_time" required>
                    <option value="sub15">Sub 15</option>
                    <option value="sub18">Sub 18</option>
                    <option value="sub21">Sub 21</option>
                    <option value="adulta">Adulta</option>
            </select>
            <br>
            <label for="estado_time">Região do time:</label>
            <select id="estado_time" name="estado_time" required>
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
            <br>
            <input type="submit" value="Cadastrar Time" class="btn btn-primary">
        </form>
    </div>
</div>
<?php
include 'footer.php';
?>
