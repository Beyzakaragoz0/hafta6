<?php
// Bu satır, PHP'nin tipleri zorlamasını sağlar (Strict Typing).
// Dosyanın EN BAŞINDA olmalıdır, HTML'den bile önce.
declare(strict_types=1); 
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP 7+ Katı Tip Denetimi (Strict Types)</title>
    <style>
        body { font-family: sans-serif; margin: 20px; line-height: 1.6; }
        h1 { color: #333; }
        .sonuc {
            font-size: 1.2em;
            font-weight: bold;
            color: #005a9c;
        }
        .info {
            background-color: #fff8e1;
            border: 1px solid #ffecb3;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <h1>PHP 7+ Katı Tip Denetimi (Strict Types)</h1>
    <p class="info">
        En üstteki <code>declare(strict_types=1);</code> sayesinde, PHP fonksiyonlara
        yanlış türde veri gönderildiğinde (örn: <code>int</code> yerine <code>string</code>)
        hata vermeye zorlanır.
    </p>

    <div class="sonuc">
    <?php
    // Sadece int (tamsayı) kabul edip, sadece int döndüreceğini garanti eder.
    function topla(int $a, int $b): int {
        return $a + $b;
    }
    
    // 1. Doğru Kullanım (İkisi de tamsayı):
    echo "<b>Doğru:</b> topla(5, 10) = " . topla(5, 10); // Çıktı: 15
    
    echo "<br><hr>";
    
    // 2. Hatalı Kullanım (Yoruma alındı):
    echo "<b>Hatalı (Yoruma Alındı):</b><br>";
    
    // echo topla(5, "10 elma"); // Bu satır 'strict_types=1' modunda Ölümcül Hata (Fatal error) verir.
    // echo topla(5, "10"); // Bu satır bile hata verir, çünkü "10" (string) int 10 değildir.
    
    echo "<i>Hata almamak için hatalı kod satırları yoruma alındı.</i>";
    echo "<br><i>Yorumu kaldırırsanız, 'strict_types' nedeniyle sayfa hata verecektir.</i>";
    
    ?>
    </div>

</body>
</html>