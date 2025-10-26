<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Çok Boyutlu Diziler</title>
    <style>
        body { font-family: sans-serif; margin: 20px; line-height: 1.6; }
        h1 { color: #333; }
        h3 { color: #005a9c; border-top: 1px solid #ccc; padding-top: 15px; }
        .vurgu {
            font-size: 1.1em;
            color: #D9534F;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h1>PHP Çok Boyutlu (İç İçe) Diziler</h1>

    <?php
    // Ana dizi (ilişkisel ve indeksli dizilerin birleşimi)
    $ogrenciler = [
        [
            "ad" => "Ali",
            "puanlar" => [80, 90, 85] // İç dizi (indeksli)
        ],
        [
            "ad" => "Veli",
            "puanlar" => [75,