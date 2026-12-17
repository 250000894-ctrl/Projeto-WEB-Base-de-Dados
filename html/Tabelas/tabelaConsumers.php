<?php
    require("../../ligacao.php");

    $opcoes = [
        'maisCompras' => 'compras DESC',
        'menosCompras' => 'compras ASC',
        'porGenero' => 'customer_gender ASC',
        'porTipo' => 'customer_type ASC'
    ];

    $opcao = $_GET['opcao'] ?? 'maisCompras';

    if($opcao == 'porGenero' || $opcao == 'porTipo'){
        $coluna = ($opcao == 'porGenero') ? 'customer_gender' : 'customer_type';

        $sql = "SELECT $coluna AS grupo, COUNT(id_transactions) AS compras, SUM(product_sales) AS gastos FROM customer
            INNER JOIN transactions ON (customer_id = id_customer)
            GROUP BY $coluna";
    } else{
        $ordem = ($opcao == 'menosCompras') ? 'ASC' : 'DESC';

        $sql = "SELECT id_customer, customer_type, customer_gender, COUNT(id_transactions) AS compras, SUM(product_sales) AS gastos FROM customer
            INNER JOIN transactions ON (customer_id = id_customer)
            GROUP BY id_customer, customer_type, customer_gender
            ORDER BY compras $ordem";
    }
    $stmt = $conn->query($sql);

    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela Consumidores</title>
    <link rel="stylesheet" href="../estilos.css">
</head>
<body>
    <form action="../dashboard.php">
        <button>Voltar ao dashboard</button>
    </form>
    
    <form>
        <button name="opcao" value="maisCompras">Do que comprou mais</button>
        <button name="opcao" value="menosCompras">Do que comprou menos</button>
        <button name="opcao" value="porGenero">Dados por género</button>
        <button name="opcao" value="porTipo">Dados por tipo de cliente</button>
    </form>

    <table border="1">
        <?php
            if($opcao == 'porGenero' || $opcao == 'porTipo'){
                echo '<tr>';
                echo '<th>Grupo</th>';
                echo '<th>Compras</th>';
                echo '<th>Total gastos</th>';
                echo '</tr>';

                foreach($clientes as $c):
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($c['grupo']) . '</td>';
                    echo '<td>' . $c['compras'] . '</td>';
                    echo '<td>' . $c['gastos'] . ' €</td>';
                    echo '</tr>';
                endforeach;
            } else{
                echo '<tr>';
                echo '<th>Grupo</th>';
                echo '<th>Genero</th>';
                echo '<th>Tipo</th>';
                echo '<th>Compras</th>';
                echo '<th>Total gastos</th>';
                echo '</tr>';
                foreach($clientes as $c):
                    echo '<tr>';
                    echo '<td>' . $c['id_customer'] . '</td>';
                    echo '<td>' . htmlspecialchars($c['customer_gender']) . '</td>';
                    echo '<td>' . htmlspecialchars($c['customer_type']) . '</td>';
                    echo '<td>' . $c['compras'] . '</td>';
                    echo '<td>' . $c['gastos'] . ' €</td>';
                    echo '</tr>';
                endforeach;
            }
            
        ?>
    </table>
</body>
</html>