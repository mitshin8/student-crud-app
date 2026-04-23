<?php
$host   = "127.0.0.1";
$user   = "root";
$pass   = "";
$dbname = "student_db";
$port   = 3306;
$conn = new mysqli($host, $user, $pass, $dbname);

$id = $_GET['id'];
$conn->query("DELETE FROM students WHERE id=$id");

header("Location: list.php");
exit();

$conn->close();
?>