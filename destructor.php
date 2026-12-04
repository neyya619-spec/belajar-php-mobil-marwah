<?php

class kendaraan {
    // Properti non-statis (milik objek, diakses dengan $this)
    public $warna;
    public $bensin;
    public $kecepatan;
    
    //Properti statis (mimlik kelas/bersama, diakses dengan self ::)
    public static $jumlah_kendaraan = 0;

    public function __construct($warna, $bensin, $kecepatan) {
        // Menggunakan $this untuk mengisi data masing-masing objek
        $this->warna = $warna;
        $this->bensin = $bensin;
        $this->kecepatan = $kecepatan;
        
        // Menggunakan self:: untuk mengakses dan menambah nilai propreti statis kelas
        self::$jumlah_kendaraan++;
    }
    // Otomatis dipanggil saat objek di hapus atau script selesai
    public function __destruct () {
        echo "objek kendaraan <b>{$this->warna}</b> telah di hapus dari memori komputer.<br>"; 
    }
    // Method non-statis (milik objek)
    public function tancapgas () { 
        echo $this->warna . " (" . $this->bensin . ") berbunyi " . $this->kecepatan . "<br>";
    }
    // Method statis (milik kelas, di akses tanpa instansisi objek)
    public static function getJumlahKendaraan () {
        // Menggunakan self:: untuk mengakses poperti statis di dalam method statis 
        return self::$jumlah_kendaraan;
    }
} 

// Membuat objek (constructor dipanggil, self:: $jumlah_hewan bertambah)
$mobilmerah = new kendaraan("merah", 50, 0);
$mobilputih = new kendaraan("putih", 70, 10);
$mobilhitam = new kendaraan("hitam", 20, 5);
$mobilsilver = new kendaraan("silver", 50, 3);

echo "<br>";

// Memanggil method statis menggunakan nama kelas dan self:: (tanpa membuat objek baru)
echo "Total kendaraan yang berhasil dibuat: " . kendaraan::getJumlahKendaraan () . " ekor.
<br>";

unset($mobilmerah);
if (isset($mobilmerah)) {
    echo "status: Objek masih ada di memori. <br>";
    $mobilmerah->tancapgas () ;
}else{
    echo "sudah tidak ada di memori <br>";
}

?>