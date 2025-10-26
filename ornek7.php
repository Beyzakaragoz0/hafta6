<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP OOP (Sınıflar ve Nesneler)</title>
    <style>
        body { 
            font-family: sans-serif; 
            line-height: 1.6; 
            margin: 20px; 
        }
        h1 { 
            color: #333; 
            border-bottom: 2px solid #333; 
            padding-bottom: 10px; 
        }
        hr { 
            margin: 15px 0; 
            border: 0; 
            border-top: 1px dashed #ccc; 
        }
    </style>
</head>
<body>

    <h1>PHP OOP: Sınıflar (Class) ve Nesneler (Object)</h1>

    <?php
    // Bir "Araba" Sınıfı (Class) tanımlayalım.
    // Bu bir şablondur.
    class Araba {
        // Özellikler (Properties / Değişkenler)
        public $marka;
        public $renk;
        private $hiz = 0; // private: Sadece sınıf içinden erişilebilir
    
        // Kurucu Metot (Constructor)
        // Nesne 'new' anahtar kelimesiyle oluşturulduğunda otomatik çalışır.
        public function __construct($marka, $renk) {
            $this->marka = $marka; // $this, bu sınıfın kendisini temsil eder
            $this->renk = $renk;
            echo "<b>$this->marka ($this->renk) nesnesi oluşturuldu.</b><br>";
        }
    
        // Metotlar (Methods / Fonksiyonlar)
        public function hizlan($artis) {
            $this->hiz += $artis;
            echo "$this->marka hızlandı. Yeni hız: $this->hiz km/s <br>";
        }
    
        public function yavasla($azalis) {
            $this->hiz -= $azalis;
            if ($this->hiz < 0) {
                $this->hiz = 0;
            }
            echo "$this->marka yavaşladı. Yeni hız: $this->hiz km/s <br>";
        }
        
        // Private bir özelliğe dışarıdan erişmek için public bir metot
        public function mevcutHiz() {
            return $this->hiz;
        }
    }
    
    echo "<hr>";
    
    // Şimdi bu sınıftan (şablondan) nesneler (object) oluşturalım.
    $araba1 = new Araba("BMW", "Siyah");
    $araba2 = new Araba("Mercedes", "Beyaz");
    
    echo "<hr>";
    
    // Nesnelerin metotlarını kullanalım
    $araba1->hizlan(50);
    $araba1->hizlan(20);
    $araba1->yavasla(30);
    
    echo "<hr>";
    
    $araba2->hizlan(80);
    
    echo "<hr>";
    
    // Son hızları 'mevcutHiz()' metodu ile alalım
    echo "<b>BMW'nin son hızı: " . $araba1->mevcutHiz() . " km/s</b> <br>";
    echo "<b>Mercedes'in son hızı: " . $araba2->mevcutHiz() . " km/s</b> <br>";
    
    // 'hiz' private olduğu için dışarıdan erişilemez:
    // echo $araba1->hiz; // Bu satır HATA verir (Encapsulation - Kapsülleme kuralı)
    ?>

</body>
</html>