<?php
    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "akademi_latihan";

    try{
        // pdo connection
        $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $password);
        
    }catch(Exception $e){
        echo "Koneksi Gagal: " . $e->getMessage();
    }
?>