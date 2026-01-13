<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "teacher") {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $teacher_id = $_SESSION["user_id"];

    $sql = "INSERT INTO exams (title, teacher_id)
            VALUES ('$title', $teacher_id)";

    if ($conn->query($sql)) {
        $success = "Tạo đề thi thành công!";
    } else {
        $error = "Lỗi khi tạo đề thi";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tạo đề thi</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">
    <?php include("sidebar.php"); ?>

    <div class="main">
        <div class="card">
            <h2>Tạo đề thi mới</h2>

            <?php if (!empty($success)) echo "<p style='color:green'>$success</p>"; ?>
            <?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>

            <form method="post">
                <input type="text" name="title" placeholder="Tên đề thi" required>
                <button type="submit">Tạo đề</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
