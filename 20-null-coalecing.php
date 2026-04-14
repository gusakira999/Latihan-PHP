<?php

$var1 = [
    "name" => "John",
    "age" => 47,
    "college" => "Hamzanwadi University",
    ];

$var2 = $var1["name"] ?? "Unknown";
echo $var2;