<?php 
include 'fungsi1.php'; 

// mengambil idnya
$id_buah = cek_data("id_buah");

// cari identitas 
$query ="SELECT * FROM keranjang WHERE id_buah = '$id_buah'";

//menyambungkan sel dengan PHP
$data = mysqli_query(db(), $query);

// mengambil nama 
$nama = mysqli_fetch_assoc($data);

?>

<html>
    <head>
        <title>Rubah</title>
    </head>
    <body>
        <h1>Update data</h1>
       <form action="" method="get">
        <label>Buah terbaru</label>
      <input type="text" name="buah_upt" placeholder="<?= $nama['nama']; ?>">
      <input type="submit" name="dor" value="rubah">

   </form> 
    </body>
    </html>