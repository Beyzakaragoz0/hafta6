<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Fonksiyonlarda Varsayılan Değerler</title>
    <style>
        body { font-family: sans-serif; margin: 20px; line-height: 1.6; }
        h1 { color: #333; }
        .sonuc {
            font-size: 1.2em;
            border: 1px solid #ddd;
            padding: 15px;
            margin-top: 15px;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

    <h1>PHP Fonksiyonlarda Varsayılan (Default) Parametre</h1>
    <p>Fonksiyonu çağırırken bazı parametreleri göndermezsek, tanımlanmış varsayılan değerleri kullanır.</p>

    <div class="sonuc">
    <?php
    // $mesaj parametresi opsiyoneldir, varsayılan değeri "Hoş geldin"
    function selamla($isim, $mesaj = "Hoş geldin") {
        echo "$mesaj, $isim! <br>";
    }
    
    // 1. Varsayılan mesajı kullanır ("Hoş geldin")
    echo "<b>1. Çağrı (Varsayılan):</b> ";
    selamla("Ahmet"); 
    
    // 2. Kendi