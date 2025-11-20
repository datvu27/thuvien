<?php
session_start();
include 'config.php';

// Xử lý đăng nhập
$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM TaiKhoan WHERE TenDangNhap = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $row = $result->fetch_assoc();

        if (password_verify($password, $row['MatKhauHash'])) {

            $_SESSION['MaTaiKhoan'] = $row['MaTaiKhoan'];
            $_SESSION['LoaiTaiKhoan'] = $row['LoaiTaiKhoan'];

            // Nếu là admin → chuyển vào admin
            if ($row['LoaiTaiKhoan'] == 0) {
                header("Location: admin/index.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "Sai mật khẩu!";
        }
    } else {
        $error = "Tài khoản không tồn tại!";
    }
}
?>

<?php include 'header.php'; ?>

<div class="container mt-5" style="max-width: 450px;">
    <h3 class="text-center mb-4">Đăng Nhập</h3>

    <?php if ($error != ''): ?>
    <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Tên đăng nhập</label>
            <input type="text" name="username" class="form-control" required placeholder="Nhập tên đăng nhập">
        </div>

        <div class="mb-3">
            <label>Mật khẩu</label>
            <input type="password" name="password" class="form-control" required placeholder="Nhập mật khẩu">
        </div>

        <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>

        <p class="mt-3 text-center">
            Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a>
        </p>
    </form>
</div>

<?php include 'footer.php'; ?>
