<?php

function hitungLuaspersegi($sisi) {
    return $sisi * $sisi;
}
//Fungsi untuk menghitung sisi miring segitiga
function hitungSisiMiring($a, $b) {
    return sqrt(($a * $a) + ($b * $b));
}

$sisi = 1; // sisi persegi
$a = 3; // panjang alas segitiga
$b = 4; // panjang tinggi segitiga

$sisiMiring = hitungSisiMiring($a, $b);
$luasPersegi = hitungLuasPersegi($sisi);

echo "Luas persegi dengan sisi $sisi adalah: $sisi<br>";
echo "Sisi miring segitiga dengan alas $a dan tinggi $b adalah: $sisiMiring\n";

?>