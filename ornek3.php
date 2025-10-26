<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Döngüleri (For & While)</title>
    <style>
        /* Kodun çıktısı daha okunaklı olsun diye biraz stil ekleyelim */
        body { font-family: sans-serif; line-height: 1.6; }
        h1 { color: #333; }
        h3 { color: #005a9c; border-bottom: 1px solid #ccc; padding-bottom: 5px;}
        ul { margin-left: 20px; }
    </style>
</head>
<body>

    <h1>PHP Döngü Örnekleri</h1>

    <?php
    // --- For Döngüsü ---
    // Genellikle belirli bir sayıda tekrar için kullanılır.
    echo "<h3>For Döngüsü (1-5 arası)</h3>";
    echo "<ul>";
    for ($i = 1; $i <= 5; $i++) {
        echo "<li>Sayı: $i</li>";
    }
    echo "</ul>";
    
    // --- While Döngüsü ---
    // Koşul doğru (true) olduğu sürece çalışır.
    echo "<h3>While Döngüsü (1-3 arası)</h3>";
    $sayac = 1;
    while ($sayac <= 3) {
        echo "Sayaç değeri: $sayac <br>";
        $sayac++; // Sayacı 1 artır ( $sayac = $sayac + 1; ile aynıdır)
    }
    ?>

</body>
</html>