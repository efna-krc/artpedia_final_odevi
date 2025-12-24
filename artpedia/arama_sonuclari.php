<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Veritabanı bağlantısı
include("db.baglanti.php");

$sorgu_kelimesi = isset($_GET['query']) ? trim($_GET['query']) : ''; // Arama kelimesi alr

$eser_sonuclari = [];
$sanatci_sonuclari = [];
$akim_sonuclari = [];

if ($sorgu_kelimesi !== '') {
    $sorgu_eser = $conn->prepare("SELECT * FROM eserler WHERE eser_adi LIKE ?");  // Eserlerde arama
    $sorgu_eser->execute(["%$sorgu_kelimesi%"]);
    $eser_sonuclari = $sorgu_eser->fetchAll(PDO::FETCH_ASSOC);

    $sorgu_sanatci = $conn->prepare("SELECT * FROM sanatcilar WHERE ad LIKE ?"); // Sanatçılarda arama
    $sorgu_sanatci->execute(["%$sorgu_kelimesi%"]);
    $sanatci_sonuclari = $sorgu_sanatci->fetchAll(PDO::FETCH_ASSOC);

    $sorgu_akim = $conn->prepare("SELECT * FROM akimlar WHERE akim_adi LIKE ?"); //  Akımlarda arama
    $sorgu_akim->execute(["%$sorgu_kelimesi%"]);
    $akim_sonuclari = $sorgu_akim->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arama Sonuçları - Artpedia</title>
    <link rel="stylesheet" href="CSS/style.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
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

    <main class="container page-top-margin arama-sonuclari-bolumu">
        <h2 class="arama-ana-baslik">"<?php echo htmlspecialchars($sorgu_kelimesi); ?>" İçin Sonuçlar</h2>
       

        <?php if (empty($eser_sonuclari) && empty($sanatci_sonuclari) && empty($akim_sonuclari)): ?>
            <div class="sonuc-bulunamadi-kutusu">
                <p>Aradığınız isimle eşleşen bir eser, sanatçı veya akım bulunamadı.</p>
                <a href="index.php" class="yeni-arama-linki">🔍 Yeni Bir Arama Yap</a>
            </div>
        <?php else: ?>

            <?php if (!empty($eser_sonuclari)): ?>
            <div class="arama-sonuc-grup">
                <h3 class="arama-sonuc-basligi">Bulunan Eserler</h3>
                <div class="artist-works-flex">
                    <?php foreach ($eser_sonuclari as $eser): ?>
                        <div class="mini-work-card">
                            <a href="eser_detay.php?id=<?php echo $eser['id']; ?>">
                                <div class="mini-work-image-wrapper">
                                    <img src="images/eserler/<?php echo htmlspecialchars($eser['resim_yolu']); ?>" alt="Eser">
                                </div>
                                <div class="mini-work-info">
                                    <h4><?php echo htmlspecialchars($eser['eser_adi']); ?></h4>
                                    <p><?php echo htmlspecialchars($eser['sanatci_adi']); ?></p>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($sanatci_sonuclari)): ?>
            <div class="arama-sonuc-grup">
                <h3 class="arama-sonuc-basligi">Bulunan Sanatçılar</h3>
                <div class="artist-works-flex">
                    <?php foreach ($sanatci_sonuclari as $sanatci): ?>
                        <div class="mini-work-card">
                            <a href="sanatci_detay.php?id=<?php echo $sanatci['id']; ?>">
                                <div class="mini-work-image-wrapper">
                                    <img src="images/sanatcilar/<?php echo htmlspecialchars($sanatci['resim_yolu']); ?>" alt="Sanatçı">
                                </div>
                                <div class="mini-work-info">
                                    <h4><?php echo htmlspecialchars($sanatci['ad']); ?></h4>
                                    <p><?php echo htmlspecialchars($sanatci['akim']); ?></p>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($akim_sonuclari)): ?>
            <div class="arama-sonuc-grup">
                <h3 class="arama-sonuc-basligi">Bulunan Sanat Akımları</h3>
                <div class="artist-works-flex">
                    <?php foreach ($akim_sonuclari as $akim): ?>
                        <div class="mini-work-card">
                            <a href="akim_detay.php?id=<?php echo $akim['id']; ?>">
                                <div class="mini-work-image-wrapper">
                                    <img src="images/eserler/<?php echo htmlspecialchars($akim['resim_yolu']); ?>" alt="Akım">
                                </div>
                                <div class="mini-work-info">
                                    <h4><?php echo htmlspecialchars($akim['akim_adi']); ?></h4>
                                    <p><?php echo htmlspecialchars($akim['donem']); ?></p>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

        <?php endif; ?>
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