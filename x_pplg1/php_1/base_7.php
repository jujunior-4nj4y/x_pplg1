<?php

$a = $_GET['data'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>
        <?php
            //JIKA BELOM DIATUR data,maka "tidak adA DATA"
            //!= kebalikan
            //am i girl? !yes

            //isset=mengembalikan nilai benar atau salah (apakah sudah di set varabelnya atau tidak)
            if(!isset($a)){
                echo "isi dulu";
            }else{
                echo $a;
            }
        ?>
    </h1>
    <form action="" method="get">
        <labe >nama</label>
        <input type="text" name="data">
        <input type="submit" value="kirim">

</form>
    
</body>
</html>