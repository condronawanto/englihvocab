<?php
session_start();
$conn = new mysqli("localhost","root","","vocabulary_test");

if(isset($_POST['login'])){
$username = $_POST['username'];
$password = md5($_POST['password']);

$query = $conn->query("SELECT * FROM users 
WHERE username='$username' AND password='$password'");

if($query->num_rows > 0){
$user = $query->fetch_assoc();
$_SESSION['user'] = $user;
header("Location: dashboard.php");
}else{
$error = "Login gagal!";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex justify-content-center align-items-center vh-100">

<div class="card p-4 shadow" style="width:350px;">
<h4 class="text-center">Login CBT</h4>

<form method="POST">
<input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<button class="btn btn-primary w-100" name="login">Login</button>
</form>

<?php if(isset($error)) echo "<p class='text-danger'>$error</p>"; ?>

</div>
</body>
</html>
