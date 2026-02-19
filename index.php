<?php
$conn = new mysqli("localhost","root","","vocabulary_test");
$result = $conn->query("SELECT * FROM questions");
?>

<!DOCTYPE html>
<html>
<head>
<title>Vocabulary CBT</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow">
<div class="card-header bg-primary text-white">
<h4>English Vocabulary Test</h4>
</div>

<div class="card-body">
<form method="post" action="result.php">

<div class="row mb-3">
<div class="col">
<input type="text" name="name" class="form-control" placeholder="Nama" required>
</div>
<div class="col">
<input type="text" name="class" class="form-control" placeholder="Kelas" required>
</div>
<div class="col">
<input type="text" name="school" class="form-control" placeholder="Sekolah" required>
</div>
</div>

<?php
while($row = $result->fetch_assoc()){
echo "<div class='mb-3'>";
echo "<p><b>".$row['id'].". ".$row['question']."</b></p>";

if($row['image']!=""){
echo "<img src='images/".$row['image']."' width='150' class='mb-2'><br>";
}

echo "<div class='form-check'>
<input class='form-check-input' type='radio' name='answer[".$row['id']."]' value='A' required>
<label>".$row['option_a']."</label>
</div>";

echo "<div class='form-check'>
<input class='form-check-input' type='radio' name='answer[".$row['id']."]' value='B'>
<label>".$row['option_b']."</label>
</div>";

echo "<div class='form-check'>
<input class='form-check-input' type='radio' name='answer[".$row['id']."]' value='C'>
<label>".$row['option_c']."</label>
</div>";

echo "<div class='form-check'>
<input class='form-check-input' type='radio' name='answer[".$row['id']."]' value='D'>
<label>".$row['option_d']."</label>
</div>";

echo "</div>";
}
?>

<button type="submit" class="btn btn-success">Submit</button>
</form>
</div>
</div>
</div>

</body>
</html>
