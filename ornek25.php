<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Tarih ve Zaman (Date / Strtotime)</title>
    <style>
        body { font-family: sans-serif; margin: 20px; line-height: 1.8; }
        h1 { color: #333; }
        .date-box {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
            font-size: 1.1em;
        }
        .vurgu {
            color: #005a9c;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h1>PHP Tarih ve Zaman Fonksiyonları</h1>

    <div class="date-box">
    <?php
    // Sunucunun saat dilimini Türkiye olarak ayarlayalım.
    // Bu, 'date()' fonksiyonunun her zaman doğru saati göstermesini sağlar.