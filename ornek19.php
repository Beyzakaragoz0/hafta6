<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Anonim Fonksiyonlar (Closures)</title>
    <style>
        body { font-family: sans-serif; margin: 20px; line-height: 1.6; }
        h1 { color: #333; }
        h3 { color: #005a9c; }
        pre {
            background-color: #f4f4f4;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 1.1em;
        }
    </style>
</head>
<body>

    <h1>PHP Anonim Fonksiyonlar (Closures)</h1>

    <?php
    $sayilar = [1, 2, 3, 4, 5];
    
    // --- 1. array_map içinde Anonim Fonksiyon ---
    echo "<h3>1. 'array_map' ile Kullanım</h3>";
    
    // 'array_map'e ikinci parametre olarak isimsiz bir fonksiyon veriyoruz
    $kareler = array_map(function($n) {
        return $n * $n;
    }, $sayilar);
    
    echo "<b>Kareler Dizisi:</b>";
    echo "<pre>";
    print_r($kareler);
    echo "</pre>";
    // Çıktı: Array (