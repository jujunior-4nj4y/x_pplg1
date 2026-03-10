<html>
    <head>
        <title>logika</title>
</head>
<body>
    <?php
    $umur= 19;
    // 17 tahun keatas (dapat ktp)
    // dibawah 17 tahun(ga dapat ktp)

    if ($umur >= 17){
        echo "umur anda sesuai,dapat ktp";
    }else if ($umur < 17){
        echo "umur anda kurang, gadapat ktp";
    }
    ?>
    </body>
    </html>
