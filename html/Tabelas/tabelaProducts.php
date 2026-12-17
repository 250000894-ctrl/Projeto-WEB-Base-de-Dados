<?php
    require("../../ligacao.php");

    $opcoes = [
        'maisBarato' => 'product_price ASC',
        'maisCaro' => 'product_price DESC',
        'maisVendido' => 'sold DESC',
        'menosVendido' => 'sold ASC'
    ];

    $opcao = $_GET['opcao'] ?? 'maisBarato';
    $escolhida = $opcoes[$opcao] ?? $opcoes['maisBarato'];

    $sql = "SELECT id_product, product_line, product_price, SUM(t.product_quantity) AS sold FROM product
            INNER JOIN transactions t ON (product_id = id_product)
            GROUP BY id_product, product_line, product_price
            ORDER BY $escolhida";
    $stmt = $conn->query($sql);

    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela Produtos</title>
    <link rel="stylesheet" href="../estilos.css">
</head>
<body>
    <form action="../dashboard.php">
        <button>Voltar ao dashboard</button>
    </form>
    
    <form>
        <button name="opcao" value="maisBarato">Do mais barato</button>
        <button name="opcao" value="maisCaro">Do mais caro</button>
        <button name="opcao" value="maisVendido">Do mais comprado</button>
        <button name="opcao" value="menosVendido">Do menos comprado</button>
    </form>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Produto</th>
            <th>Preço</th>
            <th>Vendas</th>
        </tr>
        <?php
            foreach($produtos as $p):
                echo '<tr>';
                echo '<td>' . $p['id_product'] . '</td>';
                echo '<td>' . htmlspecialchars($p['product_line']) . '</td>';
                echo '<td>' . $p['product_price'] . '</td>';
                echo '<td>' . $p['sold'] . '</td>';
                echo '</tr>';
            endforeach;
        ?>
    </table>
</body>
</html>