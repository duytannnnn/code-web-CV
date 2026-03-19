<?php
ob_start(); // BẮT ĐẦU BUFFER - NGĂN OUTPUT SỚM
include('../db/connect.php');
session_start();
include('./common/checkLogin.php');

// ==================== XỬ LÝ AJAX CẬP NHẬT ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_update'])) {
    ob_clean(); // XÓA OUTPUT TRƯỚC
    header('Content-Type: application/json');
    $response = ['status' => 'error', 'message' => ''];

    if (!isset($_SESSION['login_admin_id'])) {
        $response['message'] = 'Bạn chưa đăng nhập.';
        echo json_encode($response);
        exit;
    }

    $user_id = (int)$_POST['user_id'];
    $user_name    = trim(mysqli_real_escape_string($mysqli, $_POST['user_name']));
    $user_email   = trim(mysqli_real_escape_string($mysqli, $_POST['user_email']));
    $user_phone   = trim(mysqli_real_escape_string($mysqli, $_POST['user_phone']));
    $user_address = trim(mysqli_real_escape_string($mysqli, $_POST['user_address']));
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';

    // === KIỂM TRA EMAIL ===
    if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Email không hợp lệ.';
        echo json_encode($response);
        exit;
    }

    // === KIỂM TRA SỐ ĐIỆN THOẠI ===
    if (!preg_match('/^\d{10,11}$/', $user_phone)) {
        $response['message'] = 'Số điện thoại phải có 10-11 chữ số.';
        echo json_encode($response);
        exit;
    }

    // === KIỂM TRA MẬT KHẨU CŨ/NHẬP MỚI ===
    $update_with_password = false;
    if (!empty($old_password) && !empty($new_password)) {
        $check_sql = "SELECT user_password FROM quanly_taikhoan WHERE user_id = ? LIMIT 1";
        $stmt = mysqli_prepare($mysqli, $check_sql);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 0) {
            $response['message'] = 'Không tìm thấy tài khoản.';
            echo json_encode($response);
            mysqli_stmt_close($stmt);
            exit;
        }

        $user_row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if (md5($old_password) !== $user_row['user_password']) {
            $response['message'] = 'Mật khẩu cũ không đúng.';
            echo json_encode($response);
            exit;
        }

        if (strlen($new_password) < 4) {
            $response['message'] = 'Mật khẩu mới phải ít nhất 4 ký tự.';
            echo json_encode($response);
            exit;
        }

        $update_with_password = true;
    } elseif (!empty($old_password) || !empty($new_password)) {
        $response['message'] = 'Vui lòng nhập cả mật khẩu cũ và mới nếu muốn thay đổi.';
        echo json_encode($response);
        exit;
    }

    // === CẬP NHẬT THÔNG TIN ===
    if ($update_with_password) {
        $new_password_md5 = md5($new_password);
        $updateSQL = "UPDATE quanly_taikhoan 
                      SET user_name = ?, user_email = ?, user_phone = ?, user_address = ?, user_password = ?
                      WHERE user_id = ?";
        $stmt = mysqli_prepare($mysqli, $updateSQL);
        mysqli_stmt_bind_param($stmt, "sssssi", $user_name, $user_email, $user_phone, $user_address, $new_password_md5, $user_id);
    } else {
        $updateSQL = "UPDATE quanly_taikhoan 
                      SET user_name = ?, user_email = ?, user_phone = ?, user_address = ?
                      WHERE user_id = ?";
        $stmt = mysqli_prepare($mysqli, $updateSQL);
        mysqli_stmt_bind_param($stmt, "ssssi", $user_name, $user_email, $user_phone, $user_address, $user_id);
    }

    if (mysqli_stmt_execute($stmt)) {
        $response['status'] = 'success';
        $response['message'] = 'Cập nhật hồ sơ thành công!';
    } else {
        $response['message'] = 'Lỗi hệ thống: ' . mysqli_error($mysqli);
    }

    mysqli_stmt_close($stmt);
    echo json_encode($response);
    exit;
}

// ==================== LẤY THÔNG TIN NGƯỜI DÙNG ====================
$user_id_admin = $_SESSION['login_admin_id'] ?? 0;
if ($user_id_admin <= 0) {
    echo "<script>alert('Phiên đăng nhập không hợp lệ!'); window.location='index.php';</script>";
    exit;
}

$sql_select_user = mysqli_query($mysqli, "SELECT * FROM quanly_taikhoan WHERE user_id = '$user_id_admin' LIMIT 1");
$row_user = mysqli_fetch_array($sql_select_user);

if (!$row_user) {
    echo "<script>alert('Không tìm thấy thông tin tài khoản!'); window.location='index.php';</script>";
    exit;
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

                <!-- ==================== THÔNG TIN TÀI KHOẢN ==================== -->
                <section style="background-color: #eee;">
                    <div class="container py-5">
                        <div class="row">
                            <div class="col">
                                <nav aria-label="breadcrumb" class="bg-light rounded-3 p-3 mb-4">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                                        <li class="breadcrumb-item active">Tài khoản</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Avatar -->
                            <div class="col-lg-4">
                                <div class="card mb-4">
                                    <div class="card-body text-center">
                                        <img src="../images/avatar1.png" alt="avatar"
                                             class="rounded-circle img-fluid" style="width:150px;">
                                        <h5 class="my-3 font-weight-bold">
                                            <?php echo htmlspecialchars($row_user['user_name']); ?>
                                        </h5>
                                        <p class="mb-1 text-danger">
                                            <?php echo $row_user['role'] == 1 ? 'Quản trị viên' : 'Người dùng'; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Thông tin chi tiết -->
                            <div class="col-lg-8">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <!-- Họ tên -->
                                        <div class="row">
                                            <div class="col-sm-3"><p class="mb-0">Họ tên</p></div>
                                            <div class="col-sm-9"><p class="text-muted mb-0">
                                                <?php echo htmlspecialchars($row_user['user_name']); ?>
                                            </p></div>
                                        </div><hr>

                                        <!-- Email -->
                                        <div class="row">
                                            <div class="col-sm-3"><p class="mb-0">Email</p></div>
                                            <div class="col-sm-9"><p class="text-muted mb-0">
                                                <?php echo htmlspecialchars($row_user['user_email']); ?>
                                            </p></div>
                                        </div><hr>

                                        <!-- Số điện thoại (ẩn 7 số cuối) -->
                                        <div class="row">
                                            <div class="col-sm-3"><p class="mb-0">Số điện thoại</p></div>
                                            <div class="col-sm-9">
                                                <?php
                                                $phone = $row_user['user_phone'];
                                                $masked = substr($phone, 0, -7) . '*******';
                                                ?>
                                                <p class="text-muted mb-0"><?php echo htmlspecialchars($masked); ?></p>
                                            </div>
                                        </div><hr>

                                        <!-- Tên tài khoản -->
                                        <div class="row">
                                            <div class="col-sm-3"><p class="mb-0">Tên tài khoản</p></div>
                                            <div class="col-sm-9"><p class="text-muted mb-0">
                                                <?php echo htmlspecialchars($row_user['user_name']); ?>
                                            </p></div>
                                        </div><hr>

                                        <!-- Mật khẩu -->
                                        <div class="row">
                                            <div class="col-sm-3"><p class="mb-0">Mật khẩu</p></div>
                                            <div class="col-sm-6">
                                                <p class="text-muted mb-0">
                                                    <?php echo str_repeat('*', 8); ?>
                                                </p>
                                            </div>
                                            <div class="col-sm-3">
                                                <a href="change_admin_password.php" class="text-primary">Thay đổi</a>
                                            </div>
                                        </div><hr>

                                        <!-- Địa chỉ -->
                                        <div class="row">
                                            <div class="col-sm-3"><p class="mb-0">Địa chỉ</p></div>
                                            <div class="col-sm-9"><p class="text-muted mb-0">
                                                <?php echo htmlspecialchars($row_user['user_address']); ?>
                                            </p></div>
                                        </div><hr>

                                        <!-- Nút sửa hồ sơ -->
                                        <div class="row">
                                            <div class="col-sm-6 d-flex">
                                                <button class="btn btn-outline-secondary btn-rounded mb-4"
                                                        data-toggle="modal" data-target="#modalEditUser">
                                                    Sửa hồ sơ
                                                </button>
                                                <?php if ($row_user['role'] == 1): ?>
                                                    <a href="../index.php" target="_blank"
                                                       class="btn btn-success btn-rounded mb-4 ml-2">
                                                        Trở về Website
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="my-2 text-right">
                                    <a href="index.php" class="btn btn-secondary">Trở về trang chủ</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- ==================== MODAL SỬA HỒ SƠ ==================== -->
                <div class="modal fade" id="modalEditUser" tabindex="-1" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header text-center">
                                <h4 class="modal-title w-100 text-dark">Sửa hồ sơ</h4>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            </div>

                            <form id="editUserForm">
                                <div class="modal-body mx-3">
                                    <input type="hidden" name="ajax_update" value="1">
                                    <input type="hidden" name="user_id" value="<?php echo $user_id_admin; ?>">

                                    <div class="md-form mb-3">
                                        <label>Họ tên</label>
                                        <input type="text" name="user_name" class="form-control" required
                                               value="<?php echo htmlspecialchars($row_user['user_name']); ?>">
                                    </div>

                                    <div class="md-form mb-3">
                                        <label>Email</label>
                                        <input type="email" name="user_email" class="form-control" required
                                               value="<?php echo htmlspecialchars($row_user['user_email']); ?>">
                                    </div>

                                    <div class="md-form mb-3">
                                        <label>Số điện thoại</label>
                                        <input type="text" name="user_phone" class="form-control" required
                                               value="<?php echo htmlspecialchars($row_user['user_phone']); ?>">
                                    </div>

                                    <div class="md-form mb-3">
                                        <label>Địa chỉ</label>
                                        <input type="text" name="user_address" class="form-control" required
                                               value="<?php echo htmlspecialchars($row_user['user_address']); ?>">
                                    </div>

                                    <hr>
                                    <div class="md-form mb-3">
                                        <label>Mật khẩu cũ (nếu muốn đổi)</label>
                                        <input type="password" name="old_password" class="form-control" autocomplete="off">
                                    </div>

                                    <div class="md-form mb-3">
                                        <label>Mật khẩu mới</label>
                                        <input type="password" name="new_password" class="form-control" autocomplete="off">
                                    </div>
                                </div>

                                <div class="modal-footer d-flex justify-content-center">
                                    <button type="submit" class="btn btn-danger">Lưu lại</button>
                                    <button type="reset" class="btn btn-warning">Reset</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <?php include('./common/footer.php'); ?>
        </div>
    </div>

    <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>
    <?php include('./common/modal.php'); ?>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        $(function () {
            $('#editUserForm').on('submit', function (e) {
                e.preventDefault();

                const oldPwd = $('[name="old_password"]').val().trim();
                const newPwd = $('[name="new_password"]').val().trim();

                if ((oldPwd && !newPwd) || (!oldPwd && newPwd)) {
                    alert('Vui lòng nhập cả mật khẩu cũ và mới nếu muốn thay đổi.');
                    return;
                }

                $.ajax({
                    url: '',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    beforeSend: function() {
                        $('button[type="submit"]').prop('disabled', true).text('Đang lưu...');
                    },
                    success: function (res) {
                        alert(res.message);
                        if (res.status === 'success') {
                            setTimeout(() => location.reload(), 800);
                        }
                    },
                    error: function (xhr) {
                        console.error('AJAX Error:', xhr.responseText);
                        alert('Lỗi hệ thống. Vui lòng kiểm tra console (F12).');
                    },
                    complete: function() {
                        $('button[type="submit"]').prop('disabled', false).text('Lưu lại');
                    }
                });
            });
        });
    </script>
</body> 
</html>

<?php ob_end_flush(); ?>
