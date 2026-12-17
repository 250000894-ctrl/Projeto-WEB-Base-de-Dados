<?php
    require("../../ligacao.php");

    $opcoes = [
        'maisProdutos' => 'produtos DESC',
        'menosProdutos' => 'produtos ASC',
        'precoBaixo' => 'preco_medio ASC',
        'precoAlto' => 'preco_medio DESC',
        'porCidade' => 'supermaket_city ASC'
    ];

    $opcao = $_GET['opcao'] ?? 'maisProdutos';
    $escolhida = $opcoes[$opcao] ?? $opcoes['maisProdutos'];

    $sql = "SELECT branch_name, supermarket_city, COUNT(id_product) AS produtos, ROUND(AVG(product_price),2) AS preco_medio, MIN(product_price) AS mais_barato, MAX(product_price) AS mais_caro 
            FROM supermarket
            INNER JOIN supermarket_product ON (supermarket_id = id_supermarket)
            INNER JOIN product ON (id_product = product_id)
            GROUP BY id_supermarket, branch_name, supermarket_city
            ORDER BY $escolhida";
    $stmt = $conn->query($sql);

    $branches = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela Branches</title>
    <link rel="stylesheet" href="../estilos.css">
</head>
<body>
    <form action="../dashboard.php">
        <button>Voltar ao dashboard</button>
    </form>
    
    <form>
        <button name="opcao" value="maisProdutos">Com mais produtos</button>
        <button name="opcao" value="menosProdutos">Com menos produtos</button>
        <button name="opcao" value="precoBaixo">Preço médio mais baixo</button>
        <button name="opcao" value="precoAlto">Preço médio mais alto</button>
        <button name="opcao" value="porCidade">Por cidade</button>
    </form>

    <table border="1">
        <tr>
            <th>Nome</th>
            <th>Cidade</th>
            <th>Nº de produtos</th>
            <th>Preço médio</th>
            <th>Prod mais barato</th>
            <th>Prod mais caro</th>
        </tr>
        <?php
            foreach($branches as $b):
                echo '<tr>';
                echo '<td>' . htmlspecialchars($b['branch_name']) . '</td>';
                echo '<td>' . htmlspecialchars($b['supermarket_city']) . '</td>';
                echo '<td>' . $b['produtos'] . '</td>';
                echo '<td>' . $b['preco_medio'] . '</td>';
                echo '<td>' . $b['mais_barato'] . ' €</td>';
                echo '<td>' . $b['mais_caro'] . ' €</td>';
                echo '</tr>';
            endforeach;
        ?>
    </table>
</body>
</html>