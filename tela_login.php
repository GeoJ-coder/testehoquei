
<?php
include 'head.php';
?>
<?php
// Inicializa a sessão
session_start();

// Verifica se o formulário foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $senha = $_POST["senha"];

    // Verifica a senha (neste exemplo, a senha é "000")
    if ($senha === "000" ){
        // Sessão de login bem-sucedida para usuário com senha correta

        header("Location: site.php");
        exit();
    } else {
        $erro = "Senha incorreta. Tente novamente.";
    }
}
?>


    <?php
    // Exibe mensagem de erro, se houver
    if (isset($erro)) {
        echo "<p style='color: red;'>$erro</p>";
    }
    ?>
    <div class="forms_login">
        <div class="card">
            <h1>Login</h1>
            <h5>Para acessar o login use a senha "000" </h5>
            <form method="POST" >
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required><br>
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required><br>
                <button type="submit" class="btn btn-primary" >Entrar</button>
                <a href="lista_times.php">Não tenho senha</a>
            </form>
            
        </div>
    </div>
    
    <br>
    <br>
  

    
    <img src="img/fihw1.jpg" alt="fih feminino"width="30%" height="30%">
    <img src="img/fihm.jpg" alt="fih masculino" width="30%" height="30%">
    <img src="img/fihw2.jpg" alt="fih feminino"width="30%" height="30%">


<?php
include 'footer.php'
?>

