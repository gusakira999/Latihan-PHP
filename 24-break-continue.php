<?php

for ($i = 1; $i <= 10; $i++) {
    if ($i % 2 == 0) {
        continue; // Lewati angka genap
    }
    if ($i > 7) {
        break; // Hentikan loop jika > 7
    }
    echo "Angka: $i" . PHP_EOL;
}

