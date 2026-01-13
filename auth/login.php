<?php
session_start();
include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            // LƯU SESSION QUAN TRỌNG
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["role"]    = $user["role"];
            $_SESSION["name"]    = $user["fullname"];

            // PHÂN HƯỚNG THEO VAI TRÒ
            if ($user["role"] == "teacher") {
                header("Location: ../teacher/dashboard.php");
            } else {
                header("Location: ../student/dashboard.php");
            }
            exit;

        } else {
            $error = "Sai mật khẩu";
        }
    } else {
        $error = "Email không tồn tại";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="form-box">
    <h2>Đăng nhập</h2>

    <?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>

    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mật khẩu" required>
        <button type="submit">Đăng nhập</button>
    </form>

    <p>
        Chưa có tài khoản?
        <a href="register.php">Đăng ký</a>
    </p>
</div>

</body>
</html>
