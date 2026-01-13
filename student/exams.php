<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "student") {
    header("Location: ../auth/login.php");
    exit;
}

$exams = $conn->query("SELECT * FROM exams");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Danh sách đề</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">
<div class="main">
<div class="card">

<h2>Danh sách đề thi</h2>

<table border="1" cellpadding="10" width="100%">
<tr>
    <th>ID</th>
    <th>Tên đề</th>
    <th>Làm bài</th>
</tr>

<?php while ($e = $exams->fetch_assoc()) { ?>
<tr>
    <td><?= $e["id"] ?></td>
    <td><?= $e["title"] ?></td>
    <td>
        <a href="do_exam.php?exam_id=<?= $e["id"] ?>">Bắt đầu</a>
    </td>
</tr>
<?php } ?>

</table>

</div>
</div>
</div>

</body>
</html>
