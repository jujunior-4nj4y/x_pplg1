function cek_data($data){
    if(isset($_GET[$data]) == true){
        return $_GET[$data];
    }else{
        return "data da do";
    }
}

<html>
    <head>
        <title>calculator</title>
</head>
<body>
    <form action="" method="get">
        <label >angka pertama</label>