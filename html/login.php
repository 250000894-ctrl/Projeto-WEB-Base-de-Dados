<?php
    session_start();
    require("../ligacao.php");
    $aviso = "";
    
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['btnSubmit'])) {
        $nome = trim($_POST['nome']);
        $password = $_POST['pass'];
        
        try {
            $sql = "SELECT user_password FROM users WHERE user_name = :nome";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':nome' => $nome]);

            $hashedPass = $stmt->fetchColumn();

            if($hashedPass && password_verify($password, $hashedPass)){
                $_SESSION['nome'] = $nome;
                $_SESSION['loggedin'] = true;
                header("Location: dashboard.php");
                exit;
            }
            else{
                $aviso = "Nome ou password incorretos";   
            }
        } catch(PDOException $e) {
            $aviso = "Ocorreu erro a iniciar sessão";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../estilos.css">
</head>
<body>
    <h1><?= $aviso ?></h1>
    <form action="login.php" method="post" id="formConta">
        <div class="container" id="divLogin">
            <label for="nome"><b>Nome</b></label>
            <input type="text" placeholder="Insira o nome" name="nome" required>

            <br>

            <label for="pass"><b>Password</b></label>
            <input type="password" placeholder="Insira a password" name="pass" required>

            <button type="submit" name="btnSubmit" id="btnSubmit">Login</button>
            
        </div>
        <span>Esqueceu a <a href="#">password?</a></span>
        <span>Não tem conta ainda? Clique <a href="Registar.php">aqui</a> para registrar-se.</span>
        <a href="dashboard.html" class="btn" id="btnVoltar">Voltar</a>
    </form>
</body>
</html>