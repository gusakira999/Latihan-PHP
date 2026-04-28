<?php

function menghitungLuasPersegi(int $sisi) {
    $hasil = $sisi * $sisi;
    return $hasil;
}

$hasildarifungsi = menghitungLuasPersegi(6);
echo $hasildarifungsi;  // Output: 36


