<?php

class Kendaraan {
    public $warna; 
    public $bensin;
    public $kecepatan;

    public function __construct ($warna, $bensin, $kecepatan) {
        $this->warna = $warna;
        $this->bensin = $bensin;
        $this->kecepatan = $kecepatan;
    }
    public function tancapgas () {
        echo $this->warna . " tancapgas " . $this->kecepatan . "<br>";
    }
}

// Object 1
$mobilmerah = new kendaraan ("merah", 50, 0);

// Object 2
$mobilputih = new kendaraan ("putih", 70, 10);

// Object 3
$mobilhitam = new kendaraan ("hitam", 20, 5);

// Memanggil method 
$mobilmerah->tancapgas () ;
$mobilputih->tancapgas () ;
$mobilhitam->tancapgas () ;

?>
