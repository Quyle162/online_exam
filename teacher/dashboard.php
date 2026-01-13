<?php
session_start();

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "teacher") {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Giáo viên</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">

    <?php include("sidebar.php"); ?>

    <div class="main">
        <div class="card">
            <h2>Chào mừng giáo viên 👋</h2>
            <p>
                Đây là trang quản lý hệ thống thi trắc nghiệm.
                Bạn có thể tạo đề thi, quản lý câu hỏi và xem kết quả học sinh.
            </p>
        </div>

        <div class="card">
            <h2>Chức năng nhanh</h2>
            <ul>
                <li>Tạo đề thi mới</li>
                <li>Thêm câu hỏi trắc nghiệm</li>
                <li>Xem danh sách học sinh làm bài</li>
            </ul>
        </div>
    </div>

</div>

</body>
</html>
