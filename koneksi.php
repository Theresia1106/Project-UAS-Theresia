<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "polling"
);

if(!$conn){
    die("Koneksi gagal");
}
?>