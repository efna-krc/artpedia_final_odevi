<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("db.baglanti.php"); // Veritabanı bağlantısı


$akim_id = isset($_GET['id']) ? (int)$_GET['id'] : 0; // akım ID alır

// Akım bilgilerini çeken kısım
$akim_sorgusu = $conn->prepare("SELECT * FROM akimlar WHERE id = ?");
$akim_sorgusu->execute([$akim_id]);
$akim_verisi = $akim_sorgusu->fetch(PDO::FETCH_ASSOC);

if(!$akim_verisi) { die("Hata: Akım bulunamadı."); }

// Yorumlar kısmı
//akıma yapılan yorumları tarihe göre sıralar
$yorum_listesi_sorgu = $conn->prepare("SELECT * FROM yorumlar WHERE icerik_id = ? AND kategori = 'akim' ORDER BY tarih DESC");
$yorum_listesi_sorgu->execute([$akim_id]);
$tum_yorumlar = $yorum_listesi_sorgu->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($akim_verisi['akim_adi']); ?> - Artpedia</title> 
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
                <?php if(isset($_SESSION['user_id'])): ?> <!-- giriş yapılıp yapılmadığını kontrol eden kısım -->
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
        <section class="container artist-detail-header"> 
            <h1 class="artist-main-title"><?php echo htmlspecialchars($akim_verisi['akim_adi']); ?></h1> 
            <p class="artist-main-meta"><?php echo htmlspecialchars($akim_verisi['donem']); ?> Dönemi</p>
        </section>

        <section class="container artist-detail-wrapper">
            <div class="artist-image-box">
                <img src="images/eserler/<?php echo $akim_verisi['resim_yolu']; ?>" alt="Akım Görseli">
            </div>
            
            <div class="artist-info-text">
                <h2>Akım Hakkında</h2>
                <div class="bio-paragraph">
                    <?php echo nl2br(htmlspecialchars($akim_verisi['aciklama'])); ?>
                </div>
            </div>
        </section>

        <section class="container artist-works-grid-section">
            <h2 class="section-divider-title">Bu Akıma Ait Eserler</h2>
            <div class="artist-works-flex">
                <?php
                $temiz_isim = trim($akim_verisi['akim_adi']);
                $eser_getir = $conn->prepare("SELECT * FROM eserler WHERE akim_adi = ? LIMIT 4");
                $eser_getir->execute([$temiz_isim]);
                while ($eser = $eser_getir->fetch(PDO::FETCH_ASSOC)) {
                ?>
                    <div class="mini-work-card">
                        <a href="eser_detay.php?id=<?php echo $eser['id']; ?>">
                            <div class="mini-work-image-wrapper">
                                <img src="images/eserler/<?php echo htmlspecialchars(trim($eser['resim_yolu'])); ?>" alt="Eser">
                            </div>
                            <div class="mini-work-info">
                                <h4><?php echo htmlspecialchars($eser['eser_adi']); ?></h4>
                                <p><?php echo htmlspecialchars($eser['sanatci_adi']); ?></p>
                            </div>
                        </a>
                    </div>
                <?php } ?>
            </div>
        </section>

        <section class="yorum-alani-konteyner">
            <h3 class="yorum-basligi-vurgu">Yorumlar (<?php echo count($tum_yorumlar); ?>)</h3>
            <div class="yorum-listeleme-bolgesi">
                <?php if(count($tum_yorumlar) > 0): ?>
                    <?php foreach($tum_yorumlar as $y): ?>
                        <div class="yorum-karti-yeni">
                            <div class="yorum-ust-bilgi"> <!-- Yorumun üst bilgileri kısmı -->
                                <strong>👤 <?php echo htmlspecialchars($y['kullanici_ad']); ?></strong> 
                                <span>🗓️ <?php echo date("d.m.Y H:i", strtotime($y['tarih'])); ?></span>
                            </div>
                            <div class="yorum-metni-icerik"><?php echo nl2br(htmlspecialchars($y['yorum_metni'])); ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-comment-text">Henüz yorum yapılmamış.</p>
                <?php endif; ?>
            </div>

            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="yorum-form-cercevesi">
                    <h4 class="yorum-form-baslik">Yorumunuzu Ekleyin</h4>
                    <form action="yorum_ekle.php" method="POST">
                        <input type="hidden" name="icerik_id" value="<?php echo $akim_verisi['id']; ?>">
                        <input type="hidden" name="kategori" value="akim">
                        <div class="form-input-grup">
                            <input type="text" class="input-salt-okunur" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" readonly>
                        </div>
                        <div class="form-input-grup">
                            <textarea name="yorum" rows="5" class="form-textarea-elemani" placeholder="Düşüncelerinizi paylaşın..." required></textarea>
                        </div>
                        <button type="submit" class="yorum-gonder-butonu-buyuk">Gönder</button>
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