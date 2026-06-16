<?php

require_once '../config/koneksi.php';

if(isset($_POST['simpan'])){

$nama=$_POST['nama'];

mysqli_query(
$conn,
"INSERT INTO opsi(nama_opsi)
VALUES('$nama')"
);

header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Opsi Polling</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    background:#f4f6f9;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.card{
    width:400px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.card h2{
    text-align:center;
    margin-bottom:20px;
    color:#333;
}

.form-group{
    margin-bottom:15px;
}

input[type=text]{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
    transition:.3s;
}

input[type=text]:focus{
    border-color:#007bff;
}

.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
    font-weight:bold;
    color:white;
    background:#28a745;
}

.btn:hover{
    background:#218838;
}

.kembali{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
    color:#007bff;
}

.kembali:hover{
    text-decoration:underline;
}

</style>

</head>
<body>

<div class="card">

    <h2>Tambah Opsi Polling</h2>

    <form method="POST">

        <div class="form-group">
            <input
            type="text"
            name="nama"
            placeholder="Masukkan nama opsi"
            required>
        </div>

        <button
        type="submit"
        name="simpan"
        class="btn">
            Simpan
        </button>

    </form>

    <a href="dashboard.php" class="kembali">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>