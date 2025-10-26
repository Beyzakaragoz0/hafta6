<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP OOP - Statik Metotlar</title>
    <style>
        body { font-family: sans-serif; margin: 20px; line-height: 1.8; }
        h1 { color: #333; }
        .output {
            background-color: #f4f8f4;
            border: 1px solid #cce8cc;
            padding: 15px;
            border-radius: 5px;
            font-size: 1.1em;
            font-family: monospace; /* Kod benzeri çıktılar için daha uygun */
        }
        .info {
            font-size: 1em;
            font-family: sans-serif;
            color: #333;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <h1>PHP OOP: Statik (Static) Metotlar ve Özellikler</h1>
    <p>Statik metotlar, nesne oluşturmaya (<code>new</code>) gerek kalmadan doğrudan sınıf üzerinden çağrılır.</p>

    <div class="output">
    <?php
    class Matematik {
        // Statik özellik (değişken)
        // Sınıfa aittir, nesneye değil.
        public