<?php

$user = $_POST['USER'] ;
$user = $_POST['POST'] ;

if ($user == "qibar"){
    if ($pass == "ganteng"){
        header(header: "location:user.php");
    }else{ header(header: "location:index.php");
    }
}else{
     header(header: "location:index.php");
}


?>