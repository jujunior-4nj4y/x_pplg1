<?php

function hitungJumlah($nilai1, $nilai2) {
    $total = $nilai1 + $nilai2;

    echo "Nilai 1 : " . $nilai1 . "<br>";
    echo "Nilai 2 : " . $nilai2 . "<br>";
    echo "Jumlah : " . $total . "<br>";
}

// Pemanggilan fungsi
hitungJumlah(30, 70);

?>