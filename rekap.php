<?php
$conn = new mysqli("localhost","root","","vocabulary_test");

/* HAPUS DATA */
if(isset($_GET['delete'])){
$id = $_GET['delete'];
$conn->query("DELETE FROM results WHERE id=$id");
header("Location: rekap.php");
}

/* FILTER */
$where = "WHERE 1=1";
if(!empty($_GET['class'])){
$class = $_GET['class'];
$where .= " AND class='$class'";
}
if(!empty($_GET['school'])){
$school = $_GET['school'];
$where .= " AND school='$school'";
}

$result = $conn->query("SELECT * FROM results $where ORDER BY created_at DESC");

/* DATA UNTUK GRAFIK */
$chart = $conn->query("SELECT grade, COUNT(*) as total FROM results GROUP BY grade");
$grades = [];
$totals = [];
while($c = $chart->fetch_assoc()){
$grades[] = $c['grade'];
$totals[] = $c['total'];
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Rekap Nilai</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<div class="container mt-4">

<h3>Rekap Nilai Peserta</h3>

<form method="GET" class="row mb-3">
<div class="col">
<input type="text" name="class" class="form-control" placeholder="Filter Kelas">
</div>
<div class="col">
<input type="text" name="school" class="form-control" placeholder="Filter Sekolah">
</div>
<div class="col">
<button class="btn btn-primary">Filter</button>
<a href="rekap.php" class="btn btn-secondary">Reset</a>
</div>
</form>

<table class="table table-bordered table-striped">
<tr>
<th>No</th>
<th>Nama</th>
<th>Kelas</th>
<th>Sekolah</th>
<th>Nilai</th>
<th>Grade</th>
<th>Aksi</th>
</tr>

<?php $no=1; while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['class'] ?></td>
<td><?= $row['school'] ?></td>
<td><?= $row['final_score'] ?></td>
<td><?= $row['grade'] ?></td>
<td>
<a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="rekap.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus data?')">Hapus</a>
<a href="certificate.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Cetak</a>
</td>
</tr>
<?php } ?>
</table>

<hr>

<h4>📈 Grafik Statistik Nilai</h4>
<canvas id="chartNilai"></canvas>

<script>
var ctx = document.getElementById('chartNilai');
new Chart(ctx, {
type: 'bar',
data: {
labels: <?= json_encode($grades) ?>,
datasets: [{
label: 'Jumlah Peserta',
data: <?= json_encode($totals) ?>,
borderWidth: 1
}]
}
});
</script>

</div>
</body>
</html>
