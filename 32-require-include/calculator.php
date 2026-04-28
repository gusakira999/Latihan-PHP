<?php

include "rumus.php";
include "format_name.php";
    $nama = namaLengkap("Ezio", "Auditore");
    echo "Nama Lengkap: $nama" . PHP_EOL;
$luaspersegi = hitungLuasPersegi(5);
$luaspersegipanjang = hitungLuasPersegiPanjang(10, 5);
echo $luaspersegi . PHP_EOL;
echo $luaspersegipanjang;