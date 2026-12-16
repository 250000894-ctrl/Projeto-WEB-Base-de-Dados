<?php
    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
        
    } else {
        header("Location: login.php");
        exit();
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projeto de WEB/Base de dados</title>
    <link rel="stylesheet" href="../estilos.css">
</head>
<body>
    <h1 id="tit">Projeto de WEB/Base de dados</h1>
    <div id="dashboard">
        <h2>Dashboard</h2>
        <ul>
            <li><a href="Tabelas/tabelaBranches.php" id="btnTabela">Tabela de Branches</a></li>
            <li><a href="Tabelas/tabelaCities.php" id="btnTabela">Tabela de Cities</a></li>
            <li><a href="Tabelas/tabelaConsumers.php" id="btnTabela">Tabela de Consumers</a></li>
            <li><a href="Tabelas/tabelaProducts.php" id="btnTabela">Tabela de Products</a></li>
        </ul>
    </div>
</body>
</html>