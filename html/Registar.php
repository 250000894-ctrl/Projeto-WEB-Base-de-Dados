<?php
    require("../ligacao.php");
    $aviso = "";
    
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['btnSubmit'])) {
        if($_POST['pass']==$_POST['confPass']){
            $nome = trim($_POST['nome']);
            $email = trim($_POST['email']);

            $passHash = password_hash($_POST['pass'], PASSWORD_DEFAULT);
            try {
                $sql = "INSERT INTO users (user_name, user_email, user_password) VALUES (:nome, :email, :pass)";
                $stmt = $conn->prepare($sql);
                
                $stmt->execute([
                    ':nome' => $nome,
                    ':email' => $email,
                    ':pass' => $passHash
                ]);
                $aviso = "Registrado com sucesso";
                } catch(PDOException $e) {
                $aviso = $sql . "<br>" . $e->getMessage();
               }
        } else {
            $aviso = "Passwords não são iguais!";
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
    <form action="" method="post" id="formConta">
        <div class="container" id="divLogin">
            <label for="nome"><b>Nome</b></label>
            <input type="text" placeholder="Insira o nome" name="nome" required>

            <br>

            <label for="pass"><b>Password</b></label>
            <input type="password" placeholder="Insira a password" name="pass" required>

            <label for="confPass"><b>Confirmar password</b></label>
            <input type="password" placeholder="Insira a password novamente" name="confPass" required>

            <label for="email"><b>Email</b></label>
            <input type="email" placeholder="Insira o email" name="email" required>

            <button type="submit" name="btnSubmit" id="btnSubmit">Registrar</button>
            
        </div>
        <span>Ja tem Conta? Clique <a href="login.php">aqui</a> para dar login.</span>
        <a href="dashboard.html" class="btn" id="btnVoltar">Voltar</a>
        <h1 style="text-align: center;color: red;"><?php echo $aviso ?></h1>
    </form>
</body>
</html>