<?php
    $servername = "localhost";
    $username = "u506280443_joaluc";
    $password = "Wez76jMx=2";
    $dbname = "u506280443_joalucbd";

   try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "Connected successfully";
    } catch(PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
?>