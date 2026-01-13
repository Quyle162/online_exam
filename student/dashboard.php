<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "student") {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Học sinh</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">
<div class="main">
<div class="card">

<h2>Xin chào <?= $_SESSION["name"] ?></h2>

<a href="exams.php">📝 Danh sách đề thi</a>

</div>
</div>
</div>

</body>
</html>
