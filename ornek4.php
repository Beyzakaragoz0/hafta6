<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Diziler (Arrays) ve Foreach</title>
    <style>
        /* Önceki örnekteki gibi, okunaklılık için basit stiller */
        body { font-family: sans-serif; line-height: 1.6; margin: 20px; }
        h1 { color: #333; }
        h3 { color: #005a9c; border-bottom: 1px solid #ccc; padding-bottom: 5px;}
        ul { margin-left: 20px; }
        hr { margin: 20px 0; }
    </style>
</head>
<body>

    <h1>PHP Diziler ve Foreach Döngüsü</h1>

    <?php
    // 1. İndeksli Dizi (Numeric/Indexed Array)
    // İndeksler 0'dan başlar.
    $meyveler = ["Elma", "Armut", "Muz", "Çilek"];
    echo "İlk meyve: " . $meyveler[0] . "<br>"; // Çıktı: Elma
    echo "Üçüncü meyve: " . $meyveler[2] . "<br>"; // Çıktı: Muz
    
    // Diziye yeni eleman ekleme
    $meyveler[] = "Karpuz";
    
    echo "<hr>";
    
    // 2. İlişkisel Dizi (Associative Array)
    // Anahtar (key) -> Değer (value) çiftleri kullanılır.
    $kisi = [
        "ad" => "Ahmet",
        "soyad" => "Yılmaz",
        "yas" => 30,
        "meslek" => "Mühendis"
    ];
    echo $kisi["ad"] . " " . $kisi["soyad"] . ", " . $kisi["yas"] . " yaşında bir " . $kisi["meslek"] . "tir.";
    
    echo "<hr>";
    
    // --- Foreach Döngüsü ---
    // Diziler üzerinde gezinmek için en kolay yoldur.
    
    echo "<h3>Meyve Listesi (Foreach)</h3>";
    echo "<ul>";
    foreach ($meyveler as $meyve) {
        echo "<li>$meyve</li>";
    }
    echo "</ul>";
    
    // İlişkisel dizide gezinme
    echo "<h3>Kişi Bilgileri (Foreach)</h3>";
    foreach ($kisi as $anahtar => $deger) {
        echo "<b>$anahtar</b> : $deger <br>"; // Anahtarları kalın yaptık
    }
    ?>

</body>
</html>