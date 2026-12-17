<?php
    $servername = "localhost";
    $username = "u506280443_joaluc";
    $password = "Wez76jMx=2";
    $dbname = "u506280443_joalucbd";

   try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
<<<<<<< HEAD
=======

>>>>>>> bde00dcbdc78372c7d04f3fc7318e6196139a100
    } catch(PDOException $e) {

    }
?>