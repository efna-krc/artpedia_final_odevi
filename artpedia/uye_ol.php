<?php 
session_start(); 
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Üye Ol - Artpedia</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

    <header>
        <div class="container">
            <h1 class="logo"><a href="index.php">Artpedia</a></h1>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php">Ana Sayfa</a></li>
                    <li><a href="eserler.php">Eserler</a></li>
                    <li><a href="sanatcilar.php">Sanatçılar</a></li>
                    <li><a href="sanat_akimlari.php">Akımlar</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <div class="arama-kutusu">
                    <form action="arama_sonuclari.php" method="GET">
                      <input type="text" name="query" placeholder="Ara...">
                      <button type="submit">🔍</button>
                    </form>
                </div>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="kullanici-menusu">
                        <span class="kullanici-karsilama">👤 <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <a href="cikis_yap.php" class="kucuk-cikis-butonu">Çıkış Yap</a>
                    </div>
                <?php else: ?>
                    <a href="giris_yap.php" class="btn-outline">Giriş Yap</a>
                    <a href="uye_ol.php" class="btn-primary">Üye Ol</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="auth-page">
        <div class="auth-container">
            <h2 class="auth-title">Üye Ol</h2>

            <?php 
            if(isset($_GET['error'])) {
                echo '<div class="alert alert-error">';
                switch($_GET['error']) {
                    case "sifre_uyusmuyor": echo "Girdiğiniz şifreler birbiriyle eşleşmiyor!"; break;
                    case "kullanici_mevcut": echo "Bu kullanıcı adı veya e-posta zaten kullanımda!"; break;
                    case "bos_alan": echo "Lütfen tüm alanları eksiksiz doldurun!"; break;
                    case "sistem_hatasi": echo "Bir hata oluştu, lütfen teknik ekiple iletişime geçin."; break;
                    default: echo "Bir hata oluştu."; break;
                }
                echo '</div>';
            }
            ?>

            <form action="kayit_islem.php" method="POST" class="auth-form">
                <div class="form-group">
                    <label for="username">Kullanıcı Adı</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="email">E-posta Adresi</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Şifre</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Şifre Tekrar</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn-primary auth-btn">Üye Ol</button>
                <p class="auth-link-text">Zaten bir hesabın var mı? <a href="giris_yap.php">Giriş Yap</a></p>
            </form>
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section about-us">
                    <h4>Artpedia</h4>
                    <p>Sanatın dijital dünyadaki kalbi.</p>
                </div>
                <div class="footer-section quick-links">
                    <h4>Hızlı Bağlantılar</h4>
                    <ul>
                        <li><a href="eserler.php">Eserler</a></li>
                        <li><a href="sanatcilar.php">Sanatçılar</a></li>
                        <li><a href="sanat_akimlari.php">Sanat Akımları</a></li>
                    </ul>
                </div>
                <div class="footer-section contact-info">
                    <h4>Bize Ulaşın</h4>
                    <p>E-posta: info@artpedia.com</p>
                    <p>Telefon: +90 546 261 81 25</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date("Y"); ?> Artpedia. Tüm Hakları Saklıdır.</p>
            </div>
        </div>
    </footer>

</body>
</html>








