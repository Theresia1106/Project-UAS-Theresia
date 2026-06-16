<?php
require_once 'config/koneksi.php';

$data = mysqli_query($conn,"SELECT * FROM opsi");
?>

<!DOCTYPE html>
<html>
<head>
<title>Polling Online</title>
<style>
body{
font-family:Arial;
background:#f5f5f5;
}

.container{
width:500px;
margin:50px auto;
background:white;
padding:20px;
border-radius:10px;
}

button{
width:100%;
padding:10px;
background:#2196F3;
color:white;
border:none;
}
</style>
</head>
<body>

<div class="container">

<h2>Polling Online</h2>

<form action="vote.php" method="POST">

<?php while($d=mysqli_fetch_assoc($data)){ ?>

<p>
<input type="radio"
name="opsi"
value="<?= $d['id'] ?>"
required>

<?= $d['nama_opsi'] ?>
</p>

<?php } ?>

<button type="submit">
Kirim Suara
</button>

</form>

<br>

<a href="hasil.php">
Lihat Hasil
</a>

</div>

</body>
</html>