<?php
 function angka(){
    echo 17;
 }
 function
function cek_data($target){
    if(isset($_GET[$target]) == true){}
    echo $_GET[$target];
}else{
    echo "data belum ada"
}
?>
<html>
<head>
    <title>function isset</title>
</head>
<body>
    <h1>isset</h1>
    <h3>isset = apakah sudah di set?</h3>
    <hr>
   <h1><?php cek_data('nama'); ?></h1>
   <h1><?php cek_data('umur'); ?></h1>
    <hr>
    <FORM ACTION="" method="get">
        <label>nama</label>
        <input type="text" name="nama">
        <label>umur</label>
        <input type="number" name="umur">
        <input type="submit" value="kirim">
</form> 
</body>
</html>