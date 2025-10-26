<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP OOP - Miras Alma (Inheritance)</title>
    <style>
        body { font-family: sans-serif; margin: 20px; line-height: 1.6; }
        h1 { color: #333; }
        .output {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
            font-size: 1.1em;
        }
    </style>
</head>
<body>

    <h1>PHP OOP: Miras Alma (Inheritance)</h1>

    <div class="output">
    <?php
    // Üst Sınıf (Parent Class)
    class Hayvan {
        public $isim;
        protected $ses; // protected: Sadece bu sınıf ve onu miras alanlar erişebilir
        
        public function __construct($isim, $ses) {
            $this->isim = $isim;
            $this->ses = $ses;
        }
        
        public function sesCikar() {
            echo "$this->isim '$this->ses' diye ses çıkarır.<br>";
        }
    }
    
    // Alt Sınıf (Child Class) - 'Hayvan' sınıfını miras alır
    class Kedi extends Hayvan {
        
        // Kedi sınıfının kendi kurucusu (constructor)
        public function __construct($isim) {
            // 'parent::' üst sınıfı temsil eder
            // Üst sınıfın kurucusunu "Miyav" sesiyle çağırıyoruz
            parent::__construct($isim, "Miyav");
        }
        
        // Kedi sınıfına özel bir metot
        public function mirlar() {
            echo "$this->isim mırıldıyor...<br>";
        }
    }
    
    echo "<b>'Kedi' sınıfından nesne oluşturuluyor...</b><br>";
    $tekir = new Kedi("Tekir");
    
    echo "<hr>";
    
    // $tekir nesnesi, 'Hayvan' sınıfından miras aldığı metodu kullanıyor:
    $tekir->sesCikar(); 
    
    // $tekir nesnesi, kendi sınıfına ait metodu kullanıyor:
    $tekir->mirlar();
    
    ?>
    </div>

</body>
</html>