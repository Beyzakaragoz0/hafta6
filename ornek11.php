<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Ternary (Kısa If) Operatörü</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        h1 { color: #333; }
        .sonuc {
            font-size: 1.1em;
            line-height: 1.6;
        }
        .kisa {
            font-weight: bold;
            color: #005a9c;
        }
    </style>
</head>
<body>

    <h1>PHP Ternary Operatörü (Kısa If/Else)</h1>

    <?php
    // --- Test etmek için bu değeri değiştirebilirsiniz (örn: 5) ---
    $sicaklik = 15;
    
    echo "<p>Test edilen sıcaklık: <b>$sicaklik °C</b></p>";
    echo "<hr>";
    
    echo "<div class='sonuc'>";
    
    // --- 1. Geleneksel if-else ---
    if ($sicaklik > 10) {
        $durum = "Hava ılık.";
    } else {
        $durum = "Hava soğuk.";
    }
    echo "<b>Geleneksel Yöntem:</b> " . $durum . "<br>";
    
    
    // --- 2. Ternary Operatör ile ---
    // (koşul) ? (doğruysa_