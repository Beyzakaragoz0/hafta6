<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Koşul Yapıları (If-Else)</title>
</head>
<body>

    <h1>Ehliyet Durumu Sorgulama</h1>

    <?php
    $yas = 19; // <-- SONUCU GÖRMEK İÇİN BU SAYIYI DEĞİŞTİRİN (örn: 17 veya 15 yapın)
    
    echo "<p>Test edilen yaş: $yas</p>";
    
    if ($yas >= 18) {
        echo "<strong>Sonuç:</strong> Ehliyet alabilirsiniz.";
    } elseif ($yas >= 16) {
        echo "<strong>Sonuç:</strong> Ehliyet alamazsınız ama stajyer ehliyet için başvurabilirsiniz.";
    } else {
        echo "<strong>Sonuç:</strong> Ehliyet alamazsınız.";
    }
    
    echo "<hr>"; // HTML'de yatay bir çizgi çizer
    ?>

</body>
</html>