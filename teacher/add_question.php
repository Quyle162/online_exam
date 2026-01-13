<?php
session_start();
include("../config/db.php");

// KIỂM TRA QUYỀN GIÁO VIÊN
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "teacher") {
    header("Location: ../auth/login.php");
    exit;
}

// KIỂM TRA exam_id
if (!isset($_GET["exam_id"])) {
    echo "Thiếu exam_id";
    exit;
}

$exam_id = (int)$_GET["exam_id"];

// LẤY THÔNG TIN ĐỀ THI
$exam_result = $conn->query("SELECT * FROM exams WHERE id = $exam_id");
if ($exam_result->num_rows == 0) {
    echo "Đề thi không tồn tại";
    exit;
}
$exam = $exam_result->fetch_assoc();

// XỬ LÝ FORM
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $content = $_POST["content"];
    $answers = $_POST["answers"];
    $correct = $_POST["correct"];

    // 1️⃣ LƯU CÂU HỎI
    $conn->query("
        INSERT INTO questions (exam_id, content)
        VALUES ($exam_id, '$content')
    ");

    $question_id = $conn->insert_id;

    // 2️⃣ LƯU ĐÁP ÁN
    foreach ($answers as $index => $ans) {
        $is_correct = ($index == $correct) ? 1 : 0;

        $conn->query("
            INSERT INTO answers (question_id, content, is_correct)
            VALUES ($question_id, '$ans', $is_correct)
        ");
    }

    // 3️⃣ CHUYỂN SANG TRANG XEM CÂU HỎI
    header("Location: questions.php?exam_id=$exam_id");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Thêm câu hỏi</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">

    <?php include("sidebar.php"); ?>

    <div class="main">
        <div class="card">

            <h2>Thêm câu hỏi cho đề: <?= $exam["title"] ?></h2>

            <form method="post">

                <label>Nội dung câu hỏi</label><br>
                <textarea name="content" required></textarea><br><br>

                <?php for ($i = 0; $i < 4; $i++) { ?>
                    <label>
                        <input type="radio" name="correct" value="<?= $i ?>" required>
                        <input type="text" name="answers[]" placeholder="Đáp án <?= $i + 1 ?>" required>
                    </label><br><br>
                <?php } ?>

                <button type="submit">Lưu câu hỏi</button>

            </form>

        </div>
    </div>

</div>

</body>
</html>
