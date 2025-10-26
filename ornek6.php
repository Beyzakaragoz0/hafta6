<?php
// --- FORM İŞLEME BÖLÜMÜ ---
// Bu bölüm, sayfa POST metodu ile gönderildiğinde çalışır
$mesaj = ""; // Kullanıcıya gösterilecek mesaj için boş bir değişken

// Sunucuya bir form gönderilip gönderilmediğini kontrol et
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Form gönderilmiş demektir.
    // "kullanici_adi" isimli input'tan gelen veriyi al.
    
    // Güvenlik: htmlspecialchars() kullanıcıdan gelen özel karakterleri (<, >)
    // HTML koduna dönüştürür (&lt; &gt;).
    // Bu, XSS (Cross-Site Scripting) saldırılarını önlemeye yardımcı olur.
    $ad = htmlspecialchars($_POST["kullanici_adi"]);
    
    // Gelen veri boş mu diye kontrol et
    if (empty($ad)) {
        $mesaj = "<p style='color: red;'>Lütfen adınızı giriniz.</p>";
    } else {
        $mesaj = "<p style='color: green;'>Hoş geldin, $ad!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Form İşleme (POST)</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        form { border: 1px solid #ccc; padding: 20px; border-radius: 8px; }
        input[type="text"] { padding: 8px; font-size: 1em; margin-left: 10px; }
        button { padding: 8px 15px; font-size: 1em; margin-left: 10px; }
    </style>
</head>
<body>

    <h1>Kullanıcı Karşılama Formu</h1>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        
        <label for="k_adi">Adınız:</label>
        
        <input type="text" id="k_adi" name="kullanici_adi">
        
        <button type="submit">Gönder</button>
    </form>

    <hr>

    <?php echo $mesaj; ?>

</body>
</html>