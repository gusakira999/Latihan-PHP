<?php

$names = ["yat", "s1mple", "radit", "ignas", "abi"];
$role = array("awper", "IGL", "lurker", "support");

#mengubah dengan index
$names[1] ="zuhi";
#menambahkan data baru
$role[] = "entry fragger";

echo "kenalin ini $names[1], dia suka bermain cs 2 dan role dia biasanya adalah $role[3]\njumlah orang di tim saya " . count($names);
echo "\njumlah role di tim saya : " . count($role);