<?php
$conn = new mysqli("localhost","root","","vocabulary_test");
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM results WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<style>
body{
text-align:center;
font-family:Arial;
}
.certificate{
border:10px solid gold;
padding:40px;
margin-top:50px;
}
</style>
</head>
<body onload="window.print()">

<div class="certificate">
<h1>CERTIFICATE OF ACHIEVEMENT</h1>
<h3>This certificate is awarded to</h3>

<h2><?= strtoupper($data['name']) ?></h2>

<p>For successfully completing</p>
<h4>English Vocabulary Test</h4>

<p>Score: <?= $data['final_score'] ?></p>
<p>Grade: <?= $data['grade'] ?></p>

<br><br>
<p>Date: <?= date("d F Y") ?></p>
</div>

</body>
</html>
