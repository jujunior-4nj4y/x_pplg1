<?php

$barang = 10000;  
$dis = 10;  

// berapa harga yang harus dibayar  
$bayar = $barang - (($barang * $dis) / 100);  

echo "Harga barang : " . $barang;  
echo "<br>";  
echo "Diskon : " . $dis . "%";  
echo "<br>";  
echo "Jumlah Bayar : " . $bayar;  

?>