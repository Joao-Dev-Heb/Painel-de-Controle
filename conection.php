<?php
    $host = "localhost";
    $user = "root";
    $pass = '';
    $db = "alunos";

    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);

    try {
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
    } catch (PDOException $e) {
        echo "conexção falhou: " , $e->getMessage();
    }
    ?>