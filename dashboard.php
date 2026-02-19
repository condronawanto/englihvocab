<?php
session_start();
if($_SESSION['user']['role'] != 'admin'){
header("Location: login.php");
}

$conn = new mysqli("localhost","root","","vocabulary_test");

/* Statistik */
$avg = $conn->query("SELECT AVG(final_score) as avg FROM results")->fetch_assoc()['avg'];
$max = $conn->query("SELECT MAX(final_score) as max FROM results")->fetch_assoc()['max'];
$min = $conn->query("SELECT MIN(final_score) as min FROM results")->fetch_assoc()['min'];

/* Ranking */
$ranking = $conn->query("SELECT * FROM results ORDER BY final_score DESC");

/* Pie Chart */
$pie = $conn->query("SELECT grade, COUNT(*) as total FROM results GROUP BY grade");
$labels=[]; $data=[];
while($p=$pie->fetch_assoc()){
$labels[]=$p['grade'];
$data[]=$p['total'];
}

/* Line Chart (nilai per tanggal) */
$line = $conn->query("SELECT DATE(created_at) as tgl, AVG(final_score) as avg FROM results GROUP BY tgl");
$lineLabel=[]; $lineData=[];
while($l=$line->fetch_assoc()){
$lineLabel[]=$l['tgl'];
$lineData[]=$l['avg'];
}
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<h3>Dashboard Admin</h3>

<div class="row">
<div class="col-md-4 bg-light p-3">Rata-rata: <?= number_format($avg,2) ?></div>
<div class="col-md-4 bg-light p-3">Tertinggi: <?= $max ?></div>
<div class="col-md-4 bg-light p-3">Terendah: <?= $min ?></div>
</div>

<hr>

<canvas id="pieChart"></canvas>
<canvas id="lineChart" class="mt-4"></canvas>

<script>
new Chart(document.getElementById("pieChart"), {
type: "pie",
data: {
labels: <?= json_encode($labels) ?>,
datasets: [{ data: <?= json_encode($data) ?> }]
}
});

new Chart(document.getElementById("lineChart"), {
type: "line",
data: {
labels: <?= json_encode($lineLabel) ?>,
datasets: [{
label: "Rata-rata Nilai per Hari",
data: <?= json_encode($lineData) ?>
}]
}
});
</script>
<h4>🏅 Ranking</h4>
<table border="1">
<tr><th>Rank</th><th>Nama</th><th>Nilai</th></tr>
<?php 
$rank=1;
while($r=$ranking->fetch_assoc()){
echo "<tr>
<td>$rank</td>
<td>".$r['name']."</td>
<td>".$r['final_score']."</td>
</tr>";
$rank++;
}
?>
</table>
