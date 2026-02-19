<?php
/* ================== PROTEKSI AKSES ================== */
if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header("Location: index.php");
    exit();
}

/* ================== KONEKSI ================== */
$conn = new mysqli("localhost","root","","vocabulary_test");
if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

/* ================== AMBIL DATA ================== */
$name   = $_POST['name']   ?? '';
$class  = $_POST['class']  ?? '';
$school = $_POST['school'] ?? '';
$answers = $_POST['answer'] ?? [];

$score = 0;
$total = 25;

/* ================== HITUNG SKOR ================== */
if(is_array($answers)){
    foreach($answers as $id => $answer){

        $id = (int)$id; // keamanan dasar

        $query = $conn->query("SELECT correct_answer FROM questions WHERE id=$id");
        if($query && $query->num_rows > 0){
            $data = $query->fetch_assoc();
            if($answer == $data['correct_answer']){
                $score++;
            }
        }
    }
}

$final_score = ($score / $total) * 100;

/* ================== GRADE ================== */
if($final_score >= 85){ $grade="A"; }
elseif($final_score >= 75){ $grade="B"; }
elseif($final_score >= 65){ $grade="C"; }
elseif($final_score >= 50){ $grade="D"; }
else{ $grade="E"; }

/* ================== SIMPAN KE DATABASE ================== */
$stmt = $conn->prepare("INSERT INTO results (name,class,school,score,final_score,grade) VALUES (?,?,?,?,?,?)");
$stmt->bind_param("sssids",$name,$class,$school,$score,$final_score,$grade);
$stmt->execute();
$stmt->close();

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow text-center">
<div class="card-body">
<h3>Hasil Ujian</h3>
<p><strong>Nama:</strong> <?= htmlspecialchars($name) ?></p>
<p><strong>Skor:</strong> <?= $score ?> / <?= $total ?></p>
<p><strong>Nilai Akhir:</strong> <?= number_format($final_score,2) ?></p>
<h2>Grade: <?= $grade ?></h2>

<a href="rekap.php" class="btn btn-primary mt-3">Lihat Rekap</a>
</div>
</div>
</div>

</body>
</html>
