<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP PDO - Güncelleme (UPDATE)</title>
    <style>
        body { font-family: sans-serif; margin: 20px; line-height: 1.6; }
        h1 { color: #333; }
        .output {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
        }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .info { background-color: #eef; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>

    <h1>PHP PDO: Veri Güncelleme (UPDATE)</h1>

    <div class="output">
    <?php
    // --- 1. VERİTABANI BAĞLANTI BİLGİLERİ ---
    $sunucu = "localhost";
    $vt_