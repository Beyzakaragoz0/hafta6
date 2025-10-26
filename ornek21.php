<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Dosya İşlemleri (Okuma/Yazma)</title>
    <style>
        body { font-family: sans-serif; margin: 20px; line-height: 1.6; }
        h1 { color: #333; }
        h3 { color: #005a9c; }
        .log-output {
            background-color: #f4f4f4;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
            font-family: monospace; /* Loglar için daha uygun */
        }
        .info {
            color: #555;
            font-size: 0.9em;
        }
    </style>
</head>
<body>

    <h1>PHP Dosya İşlemleri (file_get_contents / file_put_contents)</h1>

    <?php
    $dosya_adi = "gunluk.txt";
    $icerik = "Bugün " . date("d.m.Y H:i:s") . " tarihinde log kaydı tutuldu.\n";
    
    // 1. Dosyaya Yazma (veya Oluşturma)
    // file_put_contents: Dosya yoksa oluşturur, varsa üzerine yazar.
    // Bu kod, bu PHP dosyasıyla (örn: ornek20.php) aynı klasöre "gunluk.txt" adında bir dosya oluşturur/üzerine yazar.
    file_put_contents($dosya_adi, $icerik);
    
    // 2. Dosyaya Ekleme (Append)
    // Varolan içeriğin sonuna eklemek için FILE_APPEND bayrağı kullanılır.
    $yeni_icerik = "İkinci log kaydı.\n";
    file_put_contents($dosya_adi, $yeni_icerik, FILE_APPEND);
    
    echo "<p class='info'>'<b>$dosya_adi</b>' dosyası başarıyla yazıldı.</p>";
    
    // 3. Dosyadan Okuma
    if (file_exists($dosya_adi)) { // Dosya var mı?
        $okunan_veri = file_get_contents($dosya_adi);
        
        echo "<h3>Günlük Dosyası İçeriği</h3>";
        
        // nl2br() fonksiyonu: Satır sonlarını (\n) HTML <br> etiketine çevirir.
        echo "<div class='log-output'>";
        echo nl2br($okunan_veri);
        echo "</div>";
        
        echo "<p class='info'><i>Sayfayı yenilerseniz, ilk log'un zamanı güncellenecek ve 'İkinci log kaydı' tekrar eklenecektir.</i></p>";
        
    } else {
        echo "<p style='color:red;'>HATA: Dosya bulunamadı.</p>";
    }
    ?>

</body>
</html>