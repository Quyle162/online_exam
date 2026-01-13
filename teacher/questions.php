<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "teacher") {
    header("Location: ../auth/login.php");
    exit;
}

$exam_id = $_GET["exam_id"];

$questions = $conn->query(
    "SELECT * FROM questions WHERE exam_id = $exam_id"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Câu hỏi</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">
<?php include("sidebar.php"); ?>

<div class="main">
<div class="card">

<h2>Danh sách câu hỏi</h2>

<?php if ($questions->num_rows == 0) { ?>
    <p>Chưa có câu hỏi nào.</p>
<?php } ?>

<?php while ($q = $questions->fetch_assoc()) { ?>
    <p><b><?= $q["content"] ?></b></p>
    <ul>
        <?php
        $answers = $conn->query(
            "SELECT * FROM answers WHERE question_id=".$q["id"]
        );
        while ($a = $answers->fetch_assoc()) {
            echo "<li>" .
                 ($a["is_correct"] ? "✅ " : "") .
                 $a["content"] .
                 "</li>";
        }
        ?>
    </ul>
<?php } ?>

</div>
</div>
</div>

</body>
</html>
