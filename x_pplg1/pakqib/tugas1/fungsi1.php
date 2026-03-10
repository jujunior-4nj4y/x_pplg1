<?php

$hasil = 0;

function cek_data($data){
if(isset($_GET[$data]) == true){
    if($_GET[$data] == NULL){
        return 0;
    }else{
        return $_GET[$data];
    };
}else{
    return 0;
}
}

function db(){
    $koneksi = mysqli_connect(
        "localhost",
        "root",
        "root",
        "buah"
    );
if($koneksi->connect_errno == 1){
    return $koneksi->connect_error;
 }else{
    return $koneksi;
 }
}

function tampil(){
$query = "SELECT * FROM keranjang";
// koneksinya , perintahnya
$data = mysqli_query(db(), $query);
return $data; 
}

function tambah($data){
    $query = "INSERT INTO keranjang VALUES(NULL,'$data')";
    mysqli_query(db(),$query);
    ?>
    <script>
        alert("Data Telah Ditambahkan");
        </script>
    <?php 
}

if(cek_data("dor") == "Kirim"){
    tambah(cek_data("buah"));
}



?>