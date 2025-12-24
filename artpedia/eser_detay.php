<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("db.baglanti.php");

$gelen_id = isset($_GET['id']) ? (int)$_GET['id'] : 0; 

$sorgu = $conn->prepare("SELECT * FROM eserler WHERE id = ?");
$sorgu->execute([$gelen_id]);
$eser = $sorgu->fetch(PDO::FETCH_ASSOC);

if(!$eser) {
    die("Hata: Aradığınız sanat eseri sistemde bulunamadı."); 
}

$yorum_sorgu = $conn->prepare("SELECT * FROM yorumlar WHERE icerik_id = ? AND kategori = 'eser' ORDER BY tarih DESC");
$yorum_sorgu->execute([$gelen_id]);
$yorumlar = $yorum_sorgu->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($eser['eser_adi']); ?> - Artpedia</title>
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
        <section id="eser-detay-hero">
            <div class="container">
                <h1 class="artwork-title"><?php echo htmlspecialchars($eser['eser_adi']); ?></h1>
                <p class="artwork-meta">
                    <?php echo htmlspecialchars($eser['sanatci_adi']); ?> | <?php echo htmlspecialchars($eser['tarih']); ?>
                </p>
            </div>
        </section>

        <section id="artwork-content" class="container">
            <div class="artwork-main-image">
                <img src="images/eserler/<?php echo $eser['resim_yolu']; ?>" alt="<?php echo htmlspecialchars($eser['eser_adi']); ?>">
            </div>
            <div class="artwork-description">
                <h2>Eser Hakkında</h2>
                <div class="description-text"><?php echo nl2br(htmlspecialchars($eser['eser_aciklama'])); ?></div>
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
                            <div class="yorum-metni-icerik">
                                <?php echo nl2br(htmlspecialchars($y['yorum_metni'])); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align:center; color:#888;">Henüz yorum yapılmamış. İlk yorumu siz yapın!</p>
                <?php endif; ?>
            </div>

            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="yorum-form-cercevesi">
                    <h4 class="yorum-form-baslik">Yorumunuzu Ekleyin</h4>
                    <form action="yorum_ekle.php" method="POST">
                        <input type="hidden" name="icerik_id" value="<?php echo $eser['id']; ?>">
                        <input type="hidden" name="kategori" value="eser">
                        <div class="form-input-grup">
                            <input type="text" class="input-salt-okunur" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" readonly>
                        </div>
                        <div class="form-input-grup">
                            <textarea name="yorum" rows="5" class="form-textarea-elemani" placeholder="Düşüncelerinizi paylaşın..." required></textarea>
                        </div>
                        <button type="submit" class="yorum-gonder-butonu-buyuk">Yorumu Gönder</button>
                    </form>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 20px; background: #f8d7da; border-radius: 8px; margin-top:30px;">
                    <p>Yorum yapabilmek için lütfen <a href="giris_yap.php" style="color: #721c24; font-weight:bold;">giriş yapın</a>.</p>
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