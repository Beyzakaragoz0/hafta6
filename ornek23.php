<?php
// --- 1. COOKIE ATAMA BÖLÜMÜ ---
// Ekrana hiçbir çıktı verilmeden önce (HTML'den bile önce) burada olmalı.

// setcookie("isim", "değer", "geçerlilik_süresi");
// time() + (60 * 60 * 24) -> Şu anki zamandan 1 GÜN (86400 saniye) sonrasına kadar geçerli
$gecerlilik_suresi = time() + (60 * 60 * 24); 

// "tercih_renk" adında, "mavi" değerli bir cookie ayarla
setcookie("tercih_renk", "mavi", $gecerlilik_suresi);


// Cookie Silme Testi (Bu satırın yorumunu kaldırırsanız, cookie'yi siler)
// Geçerlilik süresini geçmiş bir zaman yaparak (örn: 1 saat önce) silinir.
// setcookie("tercih_renk", "", time() - 3600);

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Cookie (Çerez) İşlemleri</title>
    <style>
        body { font-family: sans-serif; margin: 20px; line-height: 1.6; }
        h1 { color: #333; }
        .info {
            background-color: #fff8e1;
            border: 1px solid #ffecb3;
            padding: 15px;
            border-radius: 5px;
            font-weight: bold;
        }
        .sonuc {
            font-size: 1.2em;
            margin-top: 15px;
        }
        .success { color: green; }
        .fail { color: red; }
    </style>
</head>
<body>

    <h1>PHP Cookie (Çerez) İşlemleri</h1>

    <div class="info">
        ÖNEMLİ NOT: Cookie'ler bir sonraki sayfa yüklemesinde okunabilir.
        <br>
        Bu sayfayı ilk açtığınızda, 'setcookie()' çalışır ama aşağıdaki okuma bölümü "kayıtlı değil" der.
        <br>
        <b>Sayfayı YENİLEDİĞİNİZDE (F5)</b> tarayıcınız cookie'yi geri göndereceği için "mavi" sonucunu göreceksiniz.
    </div>

    <?php
    // --- 2. COOKIE OKUMA BÖLÜMÜ ---
    
    // Cookie'ler $_COOKIE süper-global değişkeni ile okunur
    
    echo "<div class='sonuc'>";
    if (isset($_COOKIE["tercih_renk"])) {
        // Güvenlik için htmlspecialchars kullanmak her zaman iyidir
        $renk = htmlspecialchars($_COOKIE["tercih_renk"]);
        echo "<p class='success'>Kaydedilen tercihiniz: <b>$renk</b></p>";
    } else {
        echo "<p class='fail'>Renk tercihiniz kayıtlı değil. (Okumak için sayfayı yenileyin)</p>";