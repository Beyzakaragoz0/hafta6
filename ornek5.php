<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale-1.0">
    <title>PHP Fonksiyonlar (Functions)</title>
    <style>
        body { 
            font-family: sans-serif; 
            line-height: 1.6; 
            margin: 20px; 
            font-size: 1.1em;
        }
        h1 { color: #333; }
    </style>
</head>
<body>

    <h1>PHP Fonksiyon Örnekleri</h1>

    <?php
    // --- 1. Basit, parametre almayan fonksiyon ---
    function selamVer() {
        echo "Merhaba! <br>";
    }
    
    // Fonksiyonu çağırma
    selamVer();
    
    
    // --- 2. Parametre alan fonksiyon ---
    function selamIsimle($isim) {
        echo "Merhaba, $isim! <br>";
    }
    
    // Fonksiyonu farklı parametrelerle çağırma
    selamIsimle("Ayşe");
    selamIsimle("Mehmet");
    
    echo "<hr>"; // Araya çizgi ekleyelim
    
    // --- 3. Değer döndüren (return) fonksiyon ---
    function topla($sayi1, $sayi2) {
        $sonuc = $sayi1 + $sayi2;
        return $sonuc; // Hesaplanan değeri geri döndürür
    }
    
    // Fonksiyonu çağırıp, dönen değeri bir değişkene atama
    $toplam = topla(10, 15);
    
    // Sonucu ekrana yazdırma
    echo "10 + 15 = $toplam";
    ?>

</body>
</html>