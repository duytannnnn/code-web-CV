<?php
include('../db/connect.php');
session_start();
include('./common/checkLogin.php');

if (!isset($_SESSION['login_admin_id'])) {
    echo "<script>alert('Bạn vẫn chưa đăng nhập, vui lòng đăng nhập lại'); window.location.href='index.php';</script>";
    exit();
}

$tendangnhap = $_SESSION['login_email'] ?? '';
$errors = '';
$thongBao = '';

if (isset($_POST['doimatkhau'])) {
    $matkhaucu = trim($_POST['matkhaucu'] ?? '');
    $matkhaumoi_1 = trim($_POST['matkhaumoi_1'] ?? '');
    $matkhaumoi_2 = trim($_POST['matkhaumoi_2'] ?? '');

    // Lấy mật khẩu hiện tại từ bảng quanly_taikhoan
    $sql = "SELECT user_password FROM quanly_taikhoan WHERE user_email = ? LIMIT 1";
    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        $errors .= "Lỗi hệ thống (prepare): " . $mysqli->error . "<br>";
    } else {
        $stmt->bind_param("s", $tendangnhap);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $matkhau_hientai_db = $row['user_password'];
            $stmt->close();

            // So sánh mật khẩu cũ (MD5)
            if (md5($matkhaucu) !== $matkhau_hientai_db) {
                $errors .= "Mật khẩu cũ không đúng <br>";
            }

            // Kiểm tra mật khẩu mới
            if ($matkhaucu === $matkhaumoi_1) {
                $errors .= "Mật khẩu mới không được giống mật khẩu cũ <br>";
            }

            if (strlen($matkhaumoi_1) < 4) {
                $errors .= "Mật khẩu mới phải có ít nhất 4 ký tự <br>";
            }

            if ($matkhaumoi_1 !== $matkhaumoi_2) {
                $errors .= "Nhập lại mật khẩu không khớp <br>";
            }

            // Cập nhật mật khẩu mới bằng MD5
            if ($errors === '') {
                $hashed_password = md5($matkhaumoi_1);
                $sql_update = "UPDATE quanly_taikhoan SET user_password = ? WHERE user_email = ?";
                $stmt_update = $mysqli->prepare($sql_update);
                if (!$stmt_update) {
                    $errors .= "Lỗi hệ thống (prepare update): " . $mysqli->error . "<br>";
                } else {
                    $stmt_update->bind_param("ss", $hashed_password, $tendangnhap);
                    if ($stmt_update->execute()) {
                        $thongBao = "Thay đổi mật khẩu thành công. Vui lòng đăng nhập lại.";
                    } else {
                        $errors .= "Lỗi khi cập nhật mật khẩu: " . $stmt_update->error . "<br>";
                    }
                    $stmt_update->close();
                }
            }
        } else {
            $stmt->close();
            $errors .= "Không tìm thấy tài khoản <br>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<?php include('./common/head.php'); ?>

<body id="page-top">
<div id="wrapper">
    <?php include('./common/sidebar.php'); ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include('./common/topbar.php'); ?>

            <div class="container-fluid">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <a href="index.php">Dashboard</a>
                            <span class="text-dark"> / </span>
                            <a href="thongtinadmin.php">Hồ sơ</a>
                            <span class="text-dark"> / Đổi mật khẩu</span>
                        </h6>
                    </div>
                </div>

                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-6 col-lg-6 col-md-8">
                            <div class="card o-hidden border-0 shadow-lg mb-5">
                                <div class="card-body p-0">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="p-5">
                                                <div class="text-center">
                                                    <h1 class="h4 mb-2">Đổi mật khẩu</h1>
                                                </div>

                                                <p class="h6 text-dark mb-4 text-center">Vui lòng nhập đầy đủ thông tin cần thay đổi</p>
                                                <?php
                                                if ($errors != '') {
                                                    echo '<div class="alert alert-danger p-2">' . $errors . '</div>';
                                                } elseif ($thongBao != '') {
                                                    echo '<div class="alert alert-success p-2">' . $thongBao . '</div>';
                                                }
                                                ?>

                                                <form action="" method="post">
                                                    <div class="form-group">
                                                        <label>Email</label>
                                                        <input type="email" value="<?php echo htmlspecialchars($tendangnhap); ?>" disabled class="form-control">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Mật khẩu cũ</label>
                                                        <input type="password" name="matkhaucu" class="form-control" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Mật khẩu mới</label>
                                                        <input type="password" name="matkhaumoi_1" class="form-control" required minlength="4">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Nhập lại mật khẩu mới</label>
                                                        <input type="password" name="matkhaumoi_2" class="form-control" required minlength="4">
                                                    </div>

                                                    <?php
                                                    if ($thongBao != '') {
                                                        echo '<a href="logout.php" class="btn btn-primary btn-block">Đăng nhập lại</a>';
                                                    } else {
                                                        echo '<input type="submit" name="doimatkhau" class="btn btn-primary btn-block" value="Đổi mật khẩu">';
                                                    }
                                                    ?>
                                                </form>

                                                <div class="text-center mt-3">
                                                    <a href="index.php">Trở lại</a>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div> 
        </div>

        <?php include('./common/footer.php'); ?>
    </div>
</div>

<a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>
<?php include('./common/modal.php'); ?>
</body>
</html>
