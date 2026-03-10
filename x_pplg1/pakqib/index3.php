<?php

function cek_data($data){
    if(isset($_GET[$data]) == true){
        return $_GET[$data];
    }else{
        return "data da do";
    }
}

?>
<html>
    <head>
        <title>USK Pass Test</title>
        <style>
            .bapak{
                display: flex;
                flex-direction: column;
                gap: 5px; 
            }
            .nama, .nilai, .lulus{
                display: flex;
                gap: 5px;
                padding: 5px;
            }
        </style>
    </head>
    <body>
        <!--siapkan 2 inut -->
        <!--1. Input Nama -->
        <!--2. Inut Nilai -->
        <!--KKTP = 80 atau lebih -->
        <!--gunakan function, parameter, isset, dan return -->
        <h1><?php echo cek_data('nama'); ?></h1>
        <h1><?php 
            if (cek_data('nilai') == "data da do")
            echo "data da do";
            else if (cek_data('nilai') >= 80){
            if (cek_data('nilai') >= 100){
                echo "ANEH!! nilai anda adalah";
                echo cek_data('nilai');
            }else{
        echo "nilai anda adalah";
        echo cek_data('nilai'); 
            }
        }else{
            echo "TIDAK LULUS! nilai anda adalah";
            echo cek_data('nilai');
        }
        cek_data('nilai');
        ?></h1>
        <hr>
    <form action="" method="get">
        <div class="bapak">
            <div class="nama">
        <label>Nama Lengkap</label>
        <input type="text" name="nama">
        </div>
        <div class="nilai">
        <label>Nilai</label>
        <input type="number" name="nilai">
        </div>
        <div class="lulus">
        <input type="submit" value="Cek Lulus">
        </div>
        </div>
    </form>
    </body>
</html>