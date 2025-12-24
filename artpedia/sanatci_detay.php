<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("db.baglanti.php");

$gelen_id = isset($_GET['id']) ? (int)$_GET['id'] : 0; 

$sorgu = $conn->prepare("SELECT * FROM sanatcilar WHERE id = ?");
$sorgu->execute([$gelen_id]);
$sanatci = $sorgu->fetch(PDO::FETCH_ASSOC);

if(!$sanatci) { die("Sanatçı bulunamadı!"); }

$yorum_sorgu = $conn->prepare("SELECT * FROM yorumlar WHERE icerik_id = ? AND kategori = 'sanatci' ORDER BY tarih DESC");
$yorum_sorgu->execute([$gelen_id]);
$yorumlar = $yorum_sorgu->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($sanatci['ad']); ?> - Artpedia</title>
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

    <main class="page-top-margin">
        <section id="artist-detail-header" class="container">
            <h1 class="artist-main-title"><?php echo htmlspecialchars($sanatci['ad']); ?></h1>
            <p class="artist-main-meta"><?php echo htmlspecialchars($sanatci['dogum_olum']); ?> | <?php echo htmlspecialchars($sanatci['akim']); ?></p>
        </section>

        <section class="container artist-detail-wrapper">
            <div class="artist-image-box">
                <img src="images/sanatcilar/<?php echo $sanatci['resim_yolu']; ?>" alt="Sanatçı">
            </div>
            <div class="artist-info-text">
                <h2>Sanatçı Hakkında</h2>
                <div class="bio-paragraph">
                    <?php echo nl2br(htmlspecialchars($sanatci['biyografi'])); ?>
                </div>
            </div>
        </section>

        <section class="container artist-works-grid-section">
    <h2 class="section-divider-title">Öne Çıkan Eserleri</h2>
    <div class="artist-works-flex">
        <?php
        $sanatci_adi = trim($sanatci['ad']);

        // Sanatçı adına göre eserleri getirir
        $eser_sorgu = $conn->prepare("SELECT * FROM eserler WHERE TRIM(sanatci_adi) = ? LIMIT 4");
        $eser_sorgu->execute([$sanatci_adi]);
        
        $eser_bulundu = false;
        while ($eser = $eser_sorgu->fetch(PDO::FETCH_ASSOC)) {
            $eser_bulundu = true;
        ?>
            <div class="mini-work-card">
                <a href="eser_detay.php?id=<?php echo $eser['id']; ?>">
                    <div class="mini-work-image-wrapper">
                        <img src="images/eserler/<?php echo trim($eser['resim_yolu']); ?>" alt="<?php echo htmlspecialchars($eser['eser_adi']); ?>">
                    </div>
                    <div class="mini-work-info">
                        <h4><?php echo htmlspecialchars($eser['eser_adi']); ?></h4>
                        <p><?php echo htmlspecialchars($eser['tarih']); ?></p>
                    </div>
                </a>
            </div>
        <?php } 
        
        if (!$eser_bulundu) {
            echo "<p class='no-comment-text'>Bu sanatçıya ait henüz bir eser eklenmemiş.</p>";
        }
        ?>
    </div>
</section>

        <section class="yorum-alani-konteyner">
            <h3 class="yorum-basligi-vurgu">Yorumlar (<?php echo count($yorumlar); ?>)</h3>
            <div class="yorum-listeleme-bolgesi">
                <?php if(count($yorumlar) > 0): ?>
                    <?php foreach($yorumlar as $y): ?>
                        <div class="yorum-karti-yeni">
                            <div class="yorum-ust-bilgi">
                                <strong>👤 <?php echo htmlspecialchars($y['kullanici_ad']); ?></strong>
                                <span>🗓️ <?php echo date("d.m.Y H:i", strtotime($y['tarih'])); ?></span>
                            </div>
                            <div class="yorum-metni-icerik"><?php echo nl2br(htmlspecialchars($y['yorum_metni'])); ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-comment-text">Henüz yorum yapılmamış. İlk yorumu siz yapın!</p>
                <?php endif; ?>
            </div>

            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="yorum-form-cercevesi">
                    <h4 class="yorum-form-baslik">Yorumunuzu Ekleyin</h4>
                    <form action="yorum_ekle.php" method="POST">
                        <input type="hidden" name="icerik_id" value="<?php echo $sanatci['id']; ?>">
                        <input type="hidden" name="kategori" value="sanatci">
                        <div class="form-input-grup">
                            <input type="text" class="input-salt-okunur" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" readonly>
                        </div>
                        <div class="form-input-grup">
                            <textarea name="yorum" rows="5" class="form-textarea-elemani" placeholder="Düşüncelerinizi paylaşın..." required></textarea>
                        </div>
                        <button type="submit" class="yorum-gonder-butonu-buyuk">Yorumu Gönder</button>
                    </form>
                </div>
            <?php endif; ?>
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