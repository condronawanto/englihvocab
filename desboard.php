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
