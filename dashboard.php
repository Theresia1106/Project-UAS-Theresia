<?php

session_start();

if(!isset($_SESSION['login'])){
header("Location: login.php");
}

require_once '../config/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM opsi")
or die(mysqli_error($conn));
?>

<!DOCTYPE html>
<html>
<head>
<title>Polling Online</title>
<style>
body{
    <style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    background:#f4f6f9;
    padding:30px;
}

.container{
    max-width:1000px;
    margin:auto;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.header h2{
    color:#333;
}

.btn{
    text-decoration:none;
    padding:10px 15px;
    border-radius:5px;
    color:white;
    font-weight:bold;
}

.btn-tambah{
    background:#28a745;
}

.btn-logout{
    background:#dc3545;
}

.card{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#007bff;
    color:white;
    padding:12px;
}

table td{
    padding:12px;
    border-bottom:1px solid #ddd;
}

table tr:hover{
    background:#f5f5f5;
}

.btn-hapus{
    background:#dc3545;
    color:white;
    padding:8px 12px;
    border-radius:5px;
    text-decoration:none;
}

.btn-hapus:hover{
    background:#c82333;
}
}</style> 
<div class="container">

    <div class="header">
        <h2>Dashboard Admin</h2>

        <div>
            <a href="tambah.php" class="btn btn-tambah">
                + Tambah Opsi
            </a>

            <a href="logout.php" class="btn btn-logout">
                Logout
            </a>
        </div>
    </div>

    <div class="card">

        <table>

            <tr>
                <th>No</th>
                <th>Opsi Polling</th>
                <th>Jumlah Suara</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no=1;

            while($d=mysqli_fetch_assoc($data)){
            ?>

            <tr>

                <td><?= $no++ ?></td>

                <td><?= $d['nama_opsi'] ?></td>

                <td><?= $d['jumlah_suara'] ?></td>

                <td>
                    <a
                    href="hapus.php?id=<?= $d['id'] ?>"
                    class="btn-hapus"
                    onclick="return confirm('Yakin ingin menghapus?')">
                    Hapus
                    </a>
                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>