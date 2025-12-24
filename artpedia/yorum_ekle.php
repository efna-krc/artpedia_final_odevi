<?php
session_start();
include("db.baglanti.php");

// oturum kontrolü yapan bölüm
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $icerik_id = (int)$_POST['icerik_id'];
    $kategori  = $_POST['kategori']; 
    $yorum     = htmlspecialchars($_POST['yorum']);
    
    $ad = $_SESSION['username']; // Oturumdaki kullanıcı adını alır

    if (!empty($ad) && !empty($yorum)) {
        try {
            $sorgu = $conn->prepare("INSERT INTO yorumlar (icerik_id, kategori, kullanici_ad, yorum_metni) VALUES (?, ?, ?, ?)");
            $sorgu->execute([$icerik_id, $kategori, $ad, $yorum]);
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        } catch (PDOException $e) {
            die("Hata oluştu: " . $e->getMessage());
        }
    }
}

header("Location: index.php");
exit();
?>