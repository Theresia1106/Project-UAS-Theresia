<?php
require_once 'config/koneksi.php';

$data = mysqli_query(
$conn,
"SELECT * FROM opsi"
);

$total = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT SUM(jumlah_suara) total
FROM opsi"
)
);

$totalSuara = $total['total'];
?>

<!DOCTYPE html>
<html>
<head>

<title>Hasil Polling</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body>

<h2 align="center">
Hasil Polling
</h2>

<canvas id="grafik"></canvas>

<?php
$label=[];
$nilai=[];

mysqli_data_seek($data,0);

while($d=mysqli_fetch_assoc($data)){
$label[]=$d['nama_opsi'];
$nilai[]=$d['jumlah_suara'];
}
?>

<script>

new Chart(
document.getElementById("grafik"),
{
type:'bar',

data:{
labels:
<?= json_encode($label) ?>,

datasets:[{
label:'Jumlah Suara',

data:
<?= json_encode($nilai) ?>
}]
}
}
);

</script>

</body>
</html>