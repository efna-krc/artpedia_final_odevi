<?php
// Veritabanı bilgileri
$host = "localhost";
$port = "8889"; // Mamp portu
$db_name = "artpedia";
$username = "root"; 
$password = "root"; // mamp şifresi

try {
    $conn = new PDO("mysql:host=$host;port=$port;dbname=$db_name;charset=utf8", $username, $password); //Veritabanı bağlantısı oluşturma
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
} catch(PDOException $e) {
   
    die("Veritabanı bağlantı hatası: " . $e->getMessage()); //Bağlantı hatasını gösterir
}
?>