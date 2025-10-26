<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Veritabanı Bağlantısı (PDO)</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; margin: 20px; }
        h1 { color: #333; }
        h3 { color: #005a9c; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>

    <h1>PHP Veritabanı (PDO) Testi</h1>

    <?php
    $sunucu = "localhost"; // veya 127.0.0.1
    $vt_adi = "test_db"; // Oluşturduğunuz veritabanının adı
    $kullanici = "root"; // XAMPP varsayılan kullanıcı adı
    $sifre = ""; // XAMPP varsayılan şifresi (boş)
    
    try {
        // 1. Veritabanına Bağlanma (PDO Nesnesi)
        $db = new PDO("mysql:host=$sunucu;dbname=$vt_adi;charset=utf8", $kullanici, $sifre);
        
        // Hata modunu ayarla (Exception'ları yakalamak için)
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        echo "<p class='success'>Veritabanı bağlantısı başarılı!</p><hr>";
        
        // 2. Veri Ekleme (Hazırlıklı İfadeler - Prepared Statements)
        // SQL Injection saldırılarını önlemek için BU YÖNTEM KULLANILMALIDIR.
        $stmt = $db->prepare("INSERT INTO kullanicilar (ad, email) VALUES (:ad, :email)");
        
        // Parametreleri bağla
        $stmt->bindParam(':ad', $ad);
        $stmt->bindParam(':email', $email);
        
        // --- VERİ EKLEME BÖLÜMÜ ---
        // (Not: Sayfayı her yenilediğinizde bu kod tekrar çalışır ve aynı kişileri ekler)
        // (İlk çalıştırmadan sonra bu satırları tekrar // ile yoruma alabilirsiniz)
        
        /* -- YORUMU KALDIRIP ÇALIŞTIRABİLİRSİNİZ --
        $ad = "Ali Veli";
        $email = "ali@veli.com";
        $stmt->execute();
        echo "Ali Veli eklendi.<br>";
        
        $ad = "Ayşe Fatma";
        $email = "ayse@fatma.com";
        $stmt->execute();
        echo "Ayşe Fatma eklendi.<br><hr>";
        */

        // 3. Veri Çekme (SELECT)
        echo "<h3>Kullanıcı Listesi</h3>";
        
        $sorgu = $db->query("SELECT * FROM kullanicilar");
        
        $veriVar = false;
        
        // fetch metodu ile verileri tek tek al
        // FETCH_ASSOC: Sütun adlarıyla ilişkisel dizi döndürür
        while ($satir = $sorgu->fetch(PDO::FETCH_ASSOC)) {
            $veriVar = true; // En az bir satır bulundu
            echo "ID: " . $satir['id'] . " - Ad: " . $satir['ad'] . " - Email: " . $satir['email'] . "<br>";
        }
        
        if (!$veriVar) {
            echo "Kullanıcı tablosunda hiç veri bulunamadı.";
            echo "<br><i>(Eklemek için kodunuzdaki INSERT satırlarının yorumunu kaldırıp sayfayı yenileyin.)</i>";
        }
    
    } catch (PDOException $e) {
        // Bağlantı veya sorgu hatası olursa burası çalışır
        echo "<p class='error'>HATA: " . $e->getMessage() . "</p>";
    }
    
    // 4. Bağlantıyı Kapat
    $db = null;
    ?>

</body>
</html>