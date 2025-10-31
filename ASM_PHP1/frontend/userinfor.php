<?php
// === BƯỚC 1: CHỈ GỌI SESSION 1 LẦN ===
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// === BƯỚC 2: TỰ ĐỘNG TẠO FILE connect.php NẾU CHƯA CÓ ===
$connect_dir = dirname(__DIR__) . '/db'; // ASM_PHP1/db
$connect_path = $connect_dir . '/connect.php';

if (!file_exists($connect_path)) {
    // Tạo thư mục db nếu chưa có
    if (!is_dir($connect_dir)) {
        mkdir($connect_dir, 0755, true);
    }

    // Nội dung file connect.php
    $connect_content = <<<PHP
<?php
\$host = 'localhost';
\$db   = 'webbanlinhkiendientu';  // Tên DB của bạn
\$user = 'root';
\$pass = '';

\$mysqli = new mysqli(\$host, \$user, \$pass, \$db);

if (\$mysqli->connect_error) {
    die("Kết nối CSDL thất bại: " . \$mysqli->connect_error);
}
\$mysqli->set_charset("utf8");
?>
PHP;

    // Ghi file
    if (file_put_contents($connect_path, $connect_content) === false) {
        die("<div class='alert alert-danger'>Không thể tạo file connect.php. Vui lòng tạo thủ công!</div>");
    }
}

// === BƯỚC 3: INCLUDE connect.php ===
include($connect_path);

// === BƯỚC 4: KIỂM TRA ĐĂNG NHẬP ===
if (!isset($_SESSION['login_id']) || empty($_SESSION['login_id'])) {
    echo "<script>alert('Bạn chưa đăng nhập!'); window.location='index.php';</script>";
    exit;
}

$user_id = (int)$_SESSION['login_id'];

// === BƯỚC 5: XỬ LÝ AJAX CẬP NHẬT ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_update'])) {
    ob_clean();
    header('Content-Type: application/json');
    $response = ['status' => 'error', 'message' => ''];

    $user_name    = trim(mysqli_real_escape_string($mysqli, $_POST['user_name']));
    $user_phone   = trim(mysqli_real_escape_string($mysqli, $_POST['user_phone']));
    $user_address = trim(mysqli_real_escape_string($mysqli, $_POST['user_address']));

    if (empty($user_name)) {
        $response['message'] = 'Họ tên không được để trống.';
        echo json_encode($response);
        exit;
    }

    if (!preg_match('/^\d{10,11}$/', $user_phone)) {
        $response['message'] = 'Số điện thoại phải có 10-11 chữ số.';
        echo json_encode($response);
        exit;
    }

    $updateSQL = "UPDATE quanli_user SET 
                    user_name = '$user_name',
                    user_phone = '$user_phone',
                    user_address = '$user_address'
                  WHERE user_id = '$user_id'";

    if (mysqli_query($mysqli, $updateSQL)) {
        $response['status'] = 'success';
        $response['message'] = 'Cập nhật hồ sơ thành công!';
    } else {
        $response['message'] = 'Lỗi: ' . mysqli_error($mysqli);
    }

    echo json_encode($response);
    exit;
}

// === BƯỚC 6: LẤY THÔNG TIN NGƯỜI DÙNG ===
$sql_select_user = mysqli_query($mysqli, "SELECT * FROM quanli_user WHERE user_id = '$user_id' LIMIT 1");
if (!$sql_select_user || mysqli_num_rows($sql_select_user) == 0) {
    echo "<div class='alert alert-danger'>Không tìm thấy tài khoản!</div>";
    exit;
}
$row_user = mysqli_fetch_array($sql_select_user);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin tài khoản</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>



<!-- User infor -->
<section style="background-color: #eee; min-height: 80vh;">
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
            <!-- Avatar + Role -->
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <img src="./images/avatar1.png" alt="avatar" class="rounded-circle img-fluid" style="width: 150px;">
                        <h5 class="my-3 fw-bold"><?php echo htmlspecialchars($row_user['user_name']); ?></h5>
                        
                        <?php if ($_SESSION['login_id'] == 1 && ($_SESSION['login_name'] ?? '') === 'admin'): ?>
                            <p class="mb-1 text-danger fs-5">Quản trị viên</p>
                        <?php else: ?>
                            <p class="text-muted mb-1">Thành viên bạc</p>
                            <p class="text-muted mb-1">Đơn đã mua: 0</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Thông tin chi tiết -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row"><div class="col-sm-3"><p class="mb-0">Họ tên</p></div><div class="col-sm-9"><p class="text-muted mb-0"><?php echo htmlspecialchars($row_user['user_name']); ?></p></div></div><hr>
                        <div class="row"><div class="col-sm-3"><p class="mb-0">Email</p></div><div class="col-sm-9"><p class="text-muted mb-0"><?php echo htmlspecialchars($row_user['user_email']); ?></p></div></div><hr>
                        <div class="row"><div class="col-sm-3"><p class="mb-0">Số điện thoại</p></div><div class="col-sm-9"><p class="text-muted mb-0"><?php echo htmlspecialchars(substr($row_user['user_phone'] ?? '', 0, -7) . '*******'); ?></p></div></div><hr>
                        <div class="row"><div class="col-sm-3"><p class="mb-0">Tên tài khoản</p></div><div class="col-sm-9"><p class="text-muted mb-0"><?php echo htmlspecialchars($row_user['user_name']); ?></p></div></div><hr>
                        <div class="row">
                            <div class="col-sm-3"><p class="mb-0">Mật khẩu</p></div>
                            <div class="col-sm-6"><p class="text-muted mb-0"><?php echo str_repeat('*', strlen($row_user['user_password'] ?? '')); ?></p></div>
                            <?php if (!isset($_SESSION['admin_home'])): ?>
                                <div class="col-sm-3"><a href="index.php?quanli=doimatkhau" class="text-primary">Thay đổi</a></div>
                            <?php endif; ?>
                        </div><hr>
                        <div class="row"><div class="col-sm-3"><p class="mb-0">Địa chỉ</p></div><div class="col-sm-9"><p class="text-muted mb-0"><?php echo htmlspecialchars($row_user['user_address'] ?? 'Chưa cập nhật'); ?></p></div></div><hr>

                        <div class="row">
                            <div class="col-sm-6 d-flex flex-wrap gap-2">
                                <?php if (!isset($_SESSION['admin_home'])): ?>
                                    <button class="btn btn-outline-secondary btn-rounded" data-bs-toggle="modal" data-bs-target="#modalEditUser">Sửa hồ sơ</button>
                                    <a href="index.php?quanli=dondamua" class="btn btn-danger btn-rounded">Đơn mua</a>
                                <?php endif; ?>
                                <?php if ($_SESSION['login_id'] == 1 && ($_SESSION['login_name'] ?? '') === 'admin'): ?>
                                    <a href="./admin/index.php" target="_blank" class="btn btn-success btn-rounded">Trang quản trị</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="my-2 text-end">
                    <a href="index.php" class="btn btn-secondary">Trở về trang chủ</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Sửa Hồ Sơ -->
<div class="modal fade" id="modalEditUser" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Sửa hồ sơ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editUserForm">
                <div class="modal-body">
                    <input type="hidden" name="ajax_update" value="1">
                    <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">

                    <div class="mb-3">
                        <label class="form-label">Họ tên *</label>
                        <input type="text" name="user_name" class="form-control" required value="<?php echo htmlspecialchars($row_user['user_name']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số điện thoại *</label>
                        <input type="text" name="user_phone" class="form-control" required value="<?php echo htmlspecialchars($row_user['user_phone'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Địa chỉ *</label>
                        <input type="text" name="user_address" class="form-control" required value="<?php echo htmlspecialchars($row_user['user_address'] ?? ''); ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">Lưu lại</button>
                    <button type="reset" class="btn btn-warning">Reset</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(function() {
    $('#editUserForm').on('submit', function(e) {
        e.preventDefault();
        const btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true).text('Đang lưu...');

        $.ajax({
            url: '',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                alert(res.message);
                if (res.status === 'success') location.reload();
            },
            error: function() {
                alert('Lỗi kết nối!');
            },
            complete: function() {
                btn.prop('disabled', false).text('Lưu lại');
            }
        });
    });
});
</script>
</body>
</html>