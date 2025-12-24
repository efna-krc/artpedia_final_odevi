<?php
session_start();
include 'db.baglanti.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($email) || empty($password)) {
        header("Location: giris_yap.php?error=bos_alan");
        exit();
    }

    try {
       
        $sorgu = $conn->prepare("SELECT * FROM kullanicilar WHERE eposta = ?");
        $sorgu->execute([$email]);
        $kullanici = $sorgu->fetch(PDO::FETCH_ASSOC);

        if ($kullanici && password_verify($password, $kullanici['sifre'])) { // doğru şifre ve kaydetme kontrolleri 
            $_SESSION['user_id'] = $kullanici['id'];
            $_SESSION['username'] = $kullanici['kullanici_adi'];
            $_SESSION['email'] = $kullanici['eposta'];

            header("Location: index.php?status=giris_basarili");
            exit();
        } else {
            header("Location: giris_yap.php?error=hatali_bilgi");
            exit();
        }

    } catch (PDOException $e) {
        $sistem_hatasi = "Sistemde bir teknik arıza oluştu: " . $e->getMessage(); //hata olursa çalışacak 
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İşlem Yapılıyor - Artpedia</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1 class="logo"><a href="index.php">Artpedia</a></h1>
        </div>
    </header>

    <main class="auth-page" style="min-height: 50vh; display: flex; align-items: center; justify-content: center; text-align: center;">
        <div class="auth-container">
            <?php if(isset($sistem_hatasi)): ?>
                <h2 style="color: #ff4d4d;">Hata Oluştu</h2>
                <p><?php echo $sistem_hatasi; ?></p>
                <a href="giris_yap.php" class="btn-primary">Tekrar Dene</a>
            <?php else: ?>
                <h2>Giriş Yapılıyor...</h2>
                <p>Lütfen bekleyiniz, yönlendiriliyorsunuz.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>