<?php
session_start();

$_SESSION = array();

session_destroy();

header("Location: index.php?durum=cikis_yapildi");
exit();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Çıkış Yapılıyor - Artpedia</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="container">
            <h1 class="logo"><a href="index.php">Artpedia</a></h1>
        </div>
    </header>

    <main class="auth-page" style="min-height: 50vh; display: flex; align-items: center; justify-content: center; text-align: center;">
        <div class="auth-container">
            <h2>Güvenli Çıkış Yapılıyor...</h2>
            <p>Lütfen bekleyiniz, ana sayfaya yönlendiriliyorsunuz.</p>
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; <?php echo date("Y"); ?> Artpedia. Tüm Hakları Saklıdır.</p>
            </div>
        </div>
    </footer>
</body>
</html>