<?php

require_once 'config/koneksi.php';

$id = $_POST['opsi'];

mysqli_query(
$conn,
"UPDATE opsi
SET jumlah_suara=jumlah_suara+1
WHERE id='$id'"
);

header("Location: hasil.php");