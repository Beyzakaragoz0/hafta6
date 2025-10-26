<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Hazır Dizi Fonksiyonları</title>
    <style>
        body { font-family: sans-serif; margin: 20px; line-height: 1.6; }
        h1 { color: #333; }
        pre {
            background-color: #f4f4f4;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
        }
    </style>
</head>
<body>

    <h1>PHP Hazır Dizi Fonksiyonları</h1>

    <?php
    $rakamlar = [3, 1, 4, 1, 5, 9, 2];
    
    // 1. Dizi eleman sayısı
    echo "<b>1. Eleman sayısı:</b> " . count($rakamlar) . "<br><hr>"; // 7
    
    // 2. Bir elemanın dizide olup olmadığını kontrol etme
    echo "<b>2. 'in_array' kullanımı:</b><br>";
    if (in_array(5, $rakamlar)) {
        echo "Dizide '5' rakamı var.<br>";
    } else {
        echo "Dizide '5' rakamı yok.<br>";
    }
    echo "<hr>";
    
    // 3. Diziyi sıralama (küçükten büyüğe)
    echo "<b>3. 'sort' (Küçükten büyüğe):</b><br>";
    sort($rakamlar);
    // Dizi içeriğini okunaklı basmak için <pre> etiketi kullanılır
    echo "<pre>";
    print_r($rakamlar);
    echo "</pre>";