<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "student") {
    header("Location: ../auth/login.php");
    exit;
}

$score = $_GET["score"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kết quả</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">
<div class="main">
<div class="card">

<h2>Kết quả bài thi</h2>
<p>Điểm của bạn: <b><?= $score ?></b></p>

<a href="exams.php">Làm đề khác</a>

</div>
</div>
</div>

</body>
</html>
