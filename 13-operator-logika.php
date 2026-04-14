<?php

// and digunakan jika 2 kondisi bernilai true
$victory = true;
$lose = true;

#and atau && digunakan jika 2 kondisi bernilai true
var_dump($victory && $lose);
#or atau || digunakan jika salah satu kondisi bernilai true
var_dump($victory || $lose);
#not digunakan untuk membalikkan nilai boolean
var_dump(!$victory);
#xor digunakan jika salah satu kondisi bernilai true tetapi tidak keduanya
var_dump($victory xor $lose);