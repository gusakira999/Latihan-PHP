<?php

// membuat fungsi
function checkStatusKelulusan($grade){
    if($grade > 75){
        echo"lulus\n";
    }else{
        echo"nice try";
    }
}

// memanggil fungsi
checkStatusKelulusan(88);


// tugas : buat jika fungsi mengirim parameter A, B ,C ,D,F
function checkStatus($grade){
    if($grade == 'A' || $grade == 'B'){
        echo "lulus\n";
    }else{
        echo "nice try\n";
    }
}

// memanggil fungsi dengan parameter huruf
checkStatus('C');