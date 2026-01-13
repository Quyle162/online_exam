<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "student") {
    header("Location: ../auth/login.php");
    exit;
}

$exam_id = $_GET["exam_id"];
$user_id = $_SESSION["user_id"];

// LẤY CÂU HỎI
$questions = $conn->query(
    "SELECT * FROM questions WHERE exam_id = $exam_id"
);

// NỘP BÀI
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $score = 0;

    foreach ($_POST["answers"] as $question_id => $answer_id) {

        $check = $conn->query(
            "SELECT * FROM answers 
             WHERE id = $answer_id AND is_correct = 1"
        );

        if ($check->num_rows > 0) {
            $score++;
        }
    }

    // LƯU KẾT QUẢ
    $conn->query(
        "INSERT INTO results (user_id, exam_id, score)
         VALUES ($user_id, $exam_id, $score)"
    );

    header("Location: result.php?score=$score");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Làm bài</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">
<div class="main">
<div class="card">

<h2>Làm bài thi</h2>

<form method="post">

<?php while ($q = $questions->fetch_assoc()) { ?>

    <p><b><?= $q["content"] ?></b></p>

    <?php
    $answers = $conn->query(
        "SELECT * FROM answers WHERE question_id=".$q["id"]
    );
    while ($a = $answers->fetch_assoc()) {
    ?>
        <label>
            <input type="radio"
                   name="answers[<?= $q["id"] ?>]"
                   value="<?= $a["id"] ?>" required>
            <?= $a["content"] ?>
        </label><br>
    <?php } ?>

    <hr>

<?php } ?>

<button type="submit">Nộp bài</button>

</form>

</div>
</div>
</div>

</body>
</html>
