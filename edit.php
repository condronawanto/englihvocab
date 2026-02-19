<?php
$conn = new mysqli("localhost","root","","vocabulary_test");

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM results WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){
$name = $_POST['name'];
$class = $_POST['class'];
$school = $_POST['school'];

$conn->query("UPDATE results SET 
name='$name',
class='$class',
school='$school'
WHERE id=$id");

header("Location: rekap.php");
}
?>

<form method="POST">
<input type="text" name="name" value="<?= $data['name'] ?>"><br>
<input type="text" name="class" value="<?= $data['class'] ?>"><br>
<input type="text" name="school" value="<?= $data['school'] ?>"><br>
<button name="update">Update</button>
</form>
