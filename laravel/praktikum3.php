<?php
echo "Kode Program PHP Luas Persegi";
echo "<hr>";

//SYNTAX 1
function luas1 ($panjang, $lebar) {
    return $panjang * $lebar;
    // Mengalikan panjang dan lebar untuk mendapatkan luas
}

//SYNTAX
function luas2($panjang, $lebar) {
    echo "Luas Persegi 2 = " . ($panjang * $lebar);
    // Mengalikan panjang dan lebar, lalu mencetak hasilnya
}

$hasil = luas1(10,5);
// Memanggil fungsi luasi dan menyimpan hasilnya

echo "Luas Persegi 1 = " . $hasil;
// Mencetak hasil dari luasi

echo "<br>";

luas2(19, 5);
// Memanggil fungsi luas untuk mencetak hasil luas
?>