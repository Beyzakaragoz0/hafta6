<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Switch Case Yapısı</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        h1 { color: #333; }
        .sonuc {
            font-size: 1.2em;
            font-weight: bold;
            color: #005a9c;
            margin-top: 15px;
        }
    </style>
</head>
<body>

    <h1>PHP Switch Case Örneği</h1>

    <?php
    // --- Test etmek için bu değeri değiştirebilirsiniz ---
    // (Örn: "Pzt", "Pzr", "Xyz")
    $gun_kodu = "Car"; 
    
    echo "<p>Test edilen gün kodu: <b>$gun_kodu</b></p>";
    
    echo "<div class='sonuc'>";
    
    switch ($gun_kodu) {
        case "Pzt":
            echo "Bugün Pazartesi.";
            break; // break: Koşul sağlanırsa switch'ten çık
            
        case "Sal":
            echo "Bugün Salı.";
            break;
            
        case "Car":
            echo "Bugün Çarşamba.";
            break;
            
        case "Per":
            echo "Bugün Perşembe.";
            break;
            
        case "Cum":
            echo "Bugün Cuma.";
            break;
            
        case "Cmt":
        case "Pzr": // Birden fazla 'case' aynı sonucu verebilir
            echo "Hafta sonu!";
            break;
            
        default: // Hiçbiri eşleşmezse
            echo "Geçersiz gün kodu.";
            break;
    }
    
    echo "</div>";
    ?>

</body>
</html>