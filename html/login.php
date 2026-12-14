<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../estilos.css">
</head>
<body>
    <form action="action_page.php" method="post" id="formConta">
        <div class="container" id="divLogin">
            <label for="nome"><b>Nome</b></label>
            <input type="text" placeholder="Insira o nome" name="nome" required>

            <br>

            <label for="pass"><b>Password</b></label>
            <input type="password" placeholder="Insira a password" name="pass" required>

            <button type="submit" id="btnSubmit">Login</button>
            
        </div>
        <span>Esqueceu a <a href="#">password?</a></span>
        <span>Não tem conta ainda? Clique <a href="Registar.php">aqui</a> para registrar-se.</span>
        <a href="dashboard.html" class="btn" id="btnVoltar">Voltar</a>
    </form>
</body>
</html>