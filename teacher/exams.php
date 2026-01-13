<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "teacher") {
    header("Location: ../auth/login.php");
    exit;
}

$teacher_id = $_SESSION["user_id"];
$result = $conn->query("SELECT * FROM exams WHERE teacher_id = $teacher_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Danh sách đề thi</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">
    <?php include("sidebar.php"); ?>

    <div class="main">
        <div class="card">
            <h2>Danh sách đề thi</h2>

            <table border="1" cellpadding="10" width="100%">
                <tr>
                    <th>ID</th>
                    <th>Tên đề</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>

                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row["id"] ?></td>
                        <td><?= $row["title"] ?></td>
                        <td><?= $row["created_at"] ?></td>
                        <td>
                            <a href="add_question.php?exam_id=<?= $row["id"] ?>">➕ Thêm câu hỏi</a>
                            |
                            <a href="questions.php?exam_id=<?= $row["id"] ?>">📋 Xem câu hỏi</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>

        </div>
    </div>
</div>

</body>
</html>
