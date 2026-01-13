<?php
include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role = $_POST["role"];

    $sql = "INSERT INTO users (fullname, email, password, role)
            VALUES ('$fullname', '$email', '$password', '$role')";

    if ($conn->query($sql)) {
        header("Location: login.php");
    } else {
        $error = "Email đã tồn tại hoặc lỗi hệ thống";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Đăng ký</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="form-box">
    <h2>Đăng ký</h2>

    <?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>

    <form method="post">
        <input name="fullname" placeholder="Họ tên" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mật khẩu" required>

        <select name="role">
            <option value="student">Học sinh</option>
            <option value="teacher">Giáo viên</option>
        </select>

        <button type="submit">Đăng ký</button>
    </form>

    <p>
        Đã có tài khoản?
        <a href="login.php">Đăng nhập</a>
    </p>
</div>

</body>
</html>
