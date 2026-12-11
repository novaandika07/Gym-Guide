<?php

    $host = "db";
    $username = "root";
    $password = "";
    $db = "kuliah_gym_guide";


    $koneksi = new mysqli($host,$username,$password,$db);
    if($koneksi->connect_error){
        echo "database error atau koneksi gagal" . $koneksi->connect_error;
    }
?>  