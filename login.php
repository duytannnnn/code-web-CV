<?php
session_start();

$conn = new mysqli("localhost:8889", "root", "root", "webcuahangbanhoa");

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    // Tìm user theo username
    $sql = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows == 0) {
        $error = "Tên đăng nhập không tồn tại!";
    } else {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            // Lưu session khi đăng nhập thành công
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
        
            header("Location: index.php");
            exit;

        } else {
            $error = "Mật khẩu không đúng!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Nhập</title>
    <link rel="stylesheet" href="style.css">
    <style>
    body {
        margin: 0;
        font-family: Arial;
        background: #ffe6f2;
    }

    .auth-body {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .auth-container {
        background: white;
        width: 350px;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 0 15px rgba(0,0,0,0.2);
        text-align: center;
    }

    .auth-container h2 {
        margin-bottom: 20px;
    }

    .auth-container input {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border-radius: 10px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    .auth-container button {
        width: 100%;
        padding: 12px;
        background: #ff4da6;
        color: white;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-size: 16px;
        margin-top: 10px;
    }

    .auth-container button:hover {
        background: #ff1a8c;
    }

    .auth-container a {
        color: #ff1a8c;
        text-decoration: none;
        font-weight: bold;
    }

    .auth-container p {
        margin-top: 15px;
    }
</style>

</head>
<body class="auth-body">

    <div class="auth-container">
        <h2>Đăng Nhập</h2>
        <!-- Hiển thị lỗi -->
        <?php if ($error != ""): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form action="check_login.php" method="post">
            <input type="text" name="username" placeholder="Tên đăng nhập" required>
            <input type="password" name="password" placeholder="Mật khẩu" required>
            
            <button type="submit">Đăng Nhập</button>

            <p>Chưa có tài khoản?
                <a href="register.php">Đăng ký ngay</a>
            </p>
        </form>
    </div>

</body>
</html>
