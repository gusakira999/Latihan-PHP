<?php

$nilai1 = 100;
$nilai2 = "100";
$nilai3 = 20;

var_dump($nilai1 == $nilai2); // membandingkan nilai saja
var_dump($nilai1 === $nilai2); // membandingkan nilai dan tipe data
var_dump($nilai1 != $nilai3); // apakah nilai nilai1 tidak sama dengan nilai3 /true
var_dump($nilai1 < $nilai3); // apakah nilai nilai1 lebih kecil dari nilai3 /true