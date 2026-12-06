<?php

class Mahasiswa {
    public $nama = "dila";

    public function tampilkan_nama() {
        echo "Nama :".$this->nama;
        echo "<br>";
    }

    public function tampilkan_Alamat() {
        echo "alamat : Cisauk";
    }
}

$mhs = new mahasiswa();
$mhs->tampilkan_nama();
$mhs->tampilkan_Alamat();
?>