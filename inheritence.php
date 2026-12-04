<?php

// CLASS INDUK (PARENT CLASS)

class Kendaraan {

    // 1. PUBLIC: Bisa diakses dari mana saja
    public $warna;

    // 2. PROTECTED: Bisa di akses class induk dan turunannya 
    protected $bensin;

    // 3. PRIVATE: Hanya bisa diakses di dalam class Kendaraan
    private $kecepatan;

    // Properti static milik class 
    public static $jumlah_kendaraan = 0;

    // CONSTRUCTOR
    public function __construct($warna, $bensin, $kecepatan) {

        $this->warna = $warna;
        $this->bensin = $bensin; 
        $this->kecepatan = $kecepatan;

        self::$jumlah_kendaraan++;

        echo "kendaraan {$this->warna} berhasil dibuat.<br>";
    }

    // DESTRUCTUR 
    public function __destruct () {

        echo "Objek kendaraan {$this->warna} telah di hapus.<br>";
    }

    // METHOD TANCAP GAS
    public function tancapgas() {

         echo "kendaraan {$this->warna} sedang melaju.<br>";
         echo "kecepatan: " . $this->kecepatan . "<br>";
    }

    // Method PUBLIC untuk menampilkan data
    public function tampilkanData() {

        echo "Warna: " . $this->warna . "<br>";
        echo "Bensin: " . $this->bensin . "<br>";
        echo "Kecepatan " . $this->kecepatan . "<br>";
    }

    // Method STATIC 
    public static function getJumlahKendaraan () {

        return self::$jumlah_kendaraan; 
    }
}

// CLASS TURUNAN (CHILD CLASS)

class mobilmerah extends kendaraan {

    // Method PUBLIC milik class Mobilmerah
    public function tampilkanInfoMobilmerah () {

       echo "<b>Informasi Mobilmerah</b><br>";

       // PUBLIC: Bisa diakses
       echo "warna: " . $this ->warna . "<br>";

       // PROTECTED: Bisa di aksas oleh class turunan 
       echo "bensin: " . $this->bensin . "<br>";

       // PRIVATE: Tidak bisa di akses langsung dari class turunan
       // echo $this->kecepatan; // Akan menghasilkan error

       // Memanggil method public milik class induk
       $this->tancapgas () ;
    }
}

// MEMBUAT OBJEK 

// Objek dari class turunan 
$mobilmerah = new mobilmerah ("merah", 50, 0);

// Objek dari class induk 
$mobilputih = new kendaraan ("putih",70, 10);
$mobilhitam = new kendaraan ("hitam",20, 5);
$mobilsilver = new kendaraan ("silver", 50, 3);

echo "<hr>";

// MENGAKSES OBJEK 

// Memanggil method class turunan 
$mobilmerah->tampilkanInfoMobilmerah () ;

echo "<hr>" ;

// Memanggil method class induk
$mobilputih->tancapgas () ;
$mobilhitam->tancapgas () ;
$mobilsilver->tancapgas () ;

echo "<hr>" ;

// MENGAKSES PROPRTI PUBLIC

echo "warna mobilmerah: " . $mobilmerah->warna . "<br>";

// Protected dan private tidak bisa di akses langsung dari luar class
// echo $mobilmerah->bensin; // ERROR
// echo $mobilmerah->kecepatan // ERROR

echo "<hr>";

// MENGAKSES PROPERTI STATIC 

echo "Total kendaraan yang berhasil di buat: "
    . kendaraan::getJumlahKendaraan() . " kendaraan.<br>";

echo "<hr>";

// MENGHAPUS OBJEK 

unset($mobilmerah) ;

if (isset($mobilmerah)) {

    echo "Objek masih ada di memori.<br>";

} else {

    echo "Objek kendaraan sudah tidak ada di memori.<br>";
}

?>