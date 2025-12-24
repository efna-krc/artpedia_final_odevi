<?php
include 'db.baglanti.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") { //Formdan gelen verileri alıyoruz
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    if (empty($username) || empty($email) || empty($password)) {
        header("Location: uye_ol.php?error=bos_alan");
        exit();
    }

    // Şifre kontrolü
    if ($password !== $confirm_password) {
        header("Location: uye_ol.php?error=sifre_uyusmuyor");
        exit();
    }

    try {
        // Kullanıcı adı veya e-posta kontrolü
        $sorgu = $conn->prepare("SELECT id FROM kullanicilar WHERE eposta = ? OR kullanici_adi = ?");
        $sorgu->execute([$email, $username]);
        
        if ($sorgu->rowCount() > 0) {
            header("Location: uye_ol.php?error=kullanici_mevcut");
            exit();
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Veritabanına kayıt yapar 
        $ekle = $conn->prepare("INSERT INTO kullanicilar (kullanici_adi, eposta, sifre) VALUES (?, ?, ?)");
        
        if ($ekle->execute([$username, $email, $hashed_password])) {
            header("Location: giris_yap.php?status=kayit_basarili");
            exit();
        }

    } catch (PDOException $e) {
        $sistem_hatasi = "Kayıt sırasında teknik bir hata oluştu: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt İşlemi - Artpedia</title>
    <link rel="stylesheet" href="CSS/style.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="container">
            <h1 class="logo"><a href="index.php">Artpedia</a></h1>
        </div>
    </header>

    <main class="process-page-wrapper">
        <div class="auth-container process-box">
            <?php if(isset($sistem_hatasi)): ?>
                <h2 class="error-title">Hata Oluştu</h2>
                <p class="error-message"><?php echo $sistem_hatasi; ?></p>
                <a href="uye_ol.php" class="btn-primary">Tekrar Dene</a>
            <?php else: ?>
                <h2 class="process-title">İşleminiz Yapılıyor...</h2>
                <p>Lütfen bekleyiniz, yönlendiriliyorsunuz.</p>
                <div class="loader-dots"><span></span><span></span><span></span></div>
            <?php endif; ?>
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