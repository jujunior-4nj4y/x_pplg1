<?php

function hitungBayar($harga, $diskon) {
    $bayar = $harga - (($harga * $diskon) / 100);
    return $bayar;
}

$barang = 10000;
$dis = 10;

echo "Harga barang : " . $barang . "<br>";
echo "Diskon : " . $dis . "%<br>";
echo "Jumlah Bayar : " . hitungBayar($barang, $dis);

?>