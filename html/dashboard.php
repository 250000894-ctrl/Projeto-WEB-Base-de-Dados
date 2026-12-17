<?php
    session_start();
     
    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
        
    } else {
        header("Location: login.php");
        exit();
    }

?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projeto de WEB/Base de dados</title>
    <link rel="stylesheet" href="../estilos.css">
</head>
<body class="bodyTabelas">
    <div class="divTabelas">
        <h1 class="divTexto">Bem vindo , <?php echo $_SESSION['username']; ?>! escolha qualquer uma das tabelas para visualizar!</h1>
        <ul class="gridTabelas">
            <li><a class="btnTabela" href="Tabelas/tabelaBranches.php">Tabela de Branches</a></li>
            <li><a class="btnTabela" href="Tabelas/tabelaCities.php">Tabela de Cities</a></li>
            <li><a class="btnTabela" href="Tabelas/tabelaConsumers.php">Tabela de Consumers</a></li>
            <li><a class="btnTabela" href="Tabelas/tabelaProducts.php">Tabela de Products</a></li>
        </ul>
    </div>
</body>
</html>