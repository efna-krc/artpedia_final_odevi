<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("db.baglanti.php"); 

// Veritabanındaki tüm akımları çekiyoruz
$sorgu = $conn->prepare("SELECT * FROM akimlar ORDER BY id DESC");
$sorgu->execute();
$akimlar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?> 
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sanat Akımları - Artpedia</title>
    <link rel="stylesheet" href="CSS/style.css?v=<?php echo time(); ?>">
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

    <main>
        

        <section id="movement-gallery">
            <div class="container">
                <div class="movement-grid">
                    <?php if($akimlar): ?>
                        <?php foreach($akimlar as $akim): ?>
                            <div class="movement-item">
                                <a href="akim_detay.php?id=<?php echo $akim['id']; ?>">
                                    <img src="images/eserler/<?php echo htmlspecialchars($akim['resim_yolu']); ?>" 
                                         alt="<?php echo htmlspecialchars($akim['akim_adi']); ?>">
                                    <div class="movement-info">
                                        <h4><?php echo htmlspecialchars($akim['akim_adi']); ?></h4>
                                        <p><?php echo htmlspecialchars($akim['donem']); ?></p>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="no-movements-alert">Henüz akım eklenmemiş.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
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