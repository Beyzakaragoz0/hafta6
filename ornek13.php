<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Break & Continue</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        h1 { color: #333; }
        h3 { color: #005a9c; border-top: 1px dashed #ccc; padding-top: 10px;}
        .container {
            display: flex; /* Çıktıları yanyana göstermek için */
            gap: 50px;
        }
    </style>
</head>
<body>

    <h1>PHP Döngü Kontrolü: 'break' ve 'continue'</h1>

    <div class="container">
        
        <div>
            <?php
            echo "<h3>Continue (Çift sayıları atla)</h3>";
            echo "<p>1'den 10'a kadar sayılar (Çiftler atlanacak):</p>";
            
            for ($i = 1; $