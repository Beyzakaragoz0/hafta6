<?php
// session_start() her zaman sayfanın EN BAŞINDA olmalıdır!
// Bu fonksiyon, sunucuda varolan oturumu başlatır veya yeni bir oturum oluşturur.
session_start(); 
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Oturum (Session) Yönetimi</title>
    <style>
        body { font-family: sans-serif; margin: 20px; line-height: 1.6; }
        h1 { color: #333; }
        .session-box {
            background-color: #e6f7ff;
            border: 1px solid #b3e0ff;
            padding: 15px;
            border-radius: 5px;
        }
        .info {
            font-size: 0.9em;
            color: #555;
            margin-top: 15px;
        }
    </style>
</head>
<body>

    <h1>PHP Oturum (Session) Yönetimi</h1>

    <div class="session-box">
    <?php
    // 1. Session Değişkeni Atama (Örn: Kullanıcı giriş