<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("db.baglanti.php");

// Veritabanından öne çıkan içerikleri alma
$eser_sorgu = $conn->query("SELECT * FROM eserler WHERE id = 1 OR id = 15 LIMIT 2");
$one_cikan_eserler = $eser_sorgu->fetchAll(PDO::FETCH_ASSOC);

$sanatci_sorgu = $conn->query("SELECT * FROM sanatcilar WHERE id = 2 LIMIT 1");
$one_cikan_sanatci = $sanatci_sorgu->fetch(PDO::FETCH_ASSOC);

$akim_sorgu = $conn->query("SELECT * FROM akimlar LIMIT 1");
$one_cikan_akim = $akim_sorgu->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artpedia - Dijital Sanat Galeriniz</title>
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
        <section id="hero-showcase">
            <div class="hero-content">
                <?php if(isset($_SESSION['username'])): ?>
                    <p class="welcome-text">Hoş geldin, <?php echo htmlspecialchars($_SESSION['username']); ?></p>
                <?php else: ?>
                    <p class="welcome-text">Sanatın Sınırlarını Keşfedin</p>
                <?php endif; ?>
                <h2 class="hero-heading">Artpedia ile Sanata Bir Adım Daha Yaklaşın</h2>
                <a href="eserler.php" class="btn-discover">Koleksiyonu Keşfet</a>
            </div>
            <div class="hero-bg" style="background-image: url('images/eserler/ana_sayfa_resmi.jpg');"></div>
        </section>

        <section id="featured-collections">
            <div class="container">
                <h3 class="section-title">Öne Çıkan Koleksiyonlar</h3>
                <p class="section-subtitle">Eserler, Sanatçılar ve Sanat Akımları</p>
                
                <div class="collection-grid">
                    
                    <?php if(isset($one_cikan_eserler[0])): ?>
                    <div class="collection-item">
                        <a href="eser_detay.php?id=<?php echo $one_cikan_eserler[0]['id']; ?>">
                            <img src="images/eserler/<?php echo $one_cikan_eserler[0]['resim_yolu']; ?>" alt="Eser">
                            <div class="item-overlay">
                                <h4><?php echo htmlspecialchars($one_cikan_eserler[0]['eser_adi']); ?></h4>
                                <p><?php echo htmlspecialchars($one_cikan_eserler[0]['sanatci_adi']); ?></p>
                            </div>
                        </a>
                    </div>
                    <?php endif; ?>

                    <?php if(isset($one_cikan_eserler[1])): ?>
                    <div class="collection-item">
                        <a href="eser_detay.php?id=<?php echo $one_cikan_eserler[1]['id']; ?>">
                            <img src="images/eserler/<?php echo $one_cikan_eserler[1]['resim_yolu']; ?>" alt="Eser">
                            <div class="item-overlay">
                                <h4><?php echo htmlspecialchars($one_cikan_eserler[1]['eser_adi']); ?></h4>
                                <p><?php echo htmlspecialchars($one_cikan_eserler[1]['sanatci_adi']); ?></p>
                            </div>
                        </a>
                    </div>
                    <?php endif; ?>

                    <?php if($one_cikan_sanatci): ?>
                    <div class="collection-item">
                        <a href="sanatci_detay.php?id=<?php echo $one_cikan_sanatci['id']; ?>">
                            <img src="images/sanatcilar/<?php echo $one_cikan_sanatci['resim_yolu']; ?>" alt="Sanatçı">
                            <div class="item-overlay">
                                <h4><?php echo htmlspecialchars($one_cikan_sanatci['ad']); ?></h4>
                                <p><?php echo htmlspecialchars($one_cikan_sanatci['akim']); ?></p>
                            </div>
                        </a>
                    </div>
                    <?php endif; ?>

                    <?php if($one_cikan_akim): ?>
                    <div class="collection-item">
                        <a href="akim_detay.php?id=<?php echo $one_cikan_akim['id']; ?>">
                            <img src="images/eserler/<?php echo $one_cikan_akim['resim_yolu']; ?>" alt="Akım">
                            <div class="item-overlay">
                                <h4><?php echo htmlspecialchars($one_cikan_akim['akim_adi']); ?></h4>
                                <p><?php echo htmlspecialchars($one_cikan_akim['donem']); ?></p>
                            </div>
                        </a>
                    </div>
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
                        <li><a href="sanat_akimlari.php">Akımlar</a></li>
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