<?php
// Fungsi untuk menghitung sisi miring segitiga
function hitungSisiMiring($a, $b) {
    return sqrt(($a * $a) + ($b * $b)); 
}

// Fungsi untuk menghitung luas segitiga
function hitungLuasSegitiga ($a, $b) {
   return 0.5 * $a * $b;
}

// Fungsi untuk menghitung keliling segitiga
function hituungKelilingSegitiga($a, $b, $c,) {
    return $a + $b + $c;
}

// Contoh penggunaan fungsi
$a = 3; // panjang alas segitiga
$b = 4; // panjang tinggi segitiga
$c = 2;

$sisiMiring = hitungSisiMiring($a, $b);
$luas = hitungLuasSegitiga($a, $b);
$keliling = hituungKelilingSegitiga($a, $b, $c);

echo "sisi miring adalah: $sisiMiring <br> ";
echo "luas segitiga adalah: $luas <br> ";
echo "keliling segitiga adalah: $keliling <br> ";

?>