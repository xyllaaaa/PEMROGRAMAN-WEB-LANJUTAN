<?php

include "Mahasiswa.php";

// objek pertama
$mahasiswaTI = new Mahasiswa();
$mahasiswaTI->setData("A11.2000.00001", "Fulan", "Teknik Informatika");

// objek kedua
$mahasiswaSI = new Mahasiswa();
$mahasiswaSI->setData("A12.2000.00001", "Junior", "Sistem Informasi");

// objek ketiga
$mahasiswaMI = new Mahasiswa();
$mahasiswaMI->setData("A13.2000.00001", "Sinta", "Manajemen Informatika");

echo "<h3>Data Mahasiswa:</h3>";

$mahasiswaTI->tampilData();
$mahasiswaSI->tampilData();
$mahasiswaMI->tampilData();