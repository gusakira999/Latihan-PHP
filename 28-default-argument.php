<?php

// membuat fungsi
function checkStatusKelulusan($grade = 0){
    if($grade > 75){
        echo"lulus";
    }else{
        echo"nice try";
    }
}

// memanggil fungsi
checkStatusKelulusan();