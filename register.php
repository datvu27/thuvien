<?php
include 'config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $hoten = $_POST["hoten"];
    $email = $_POST["email"];
    $sdt = $_POST["sdt"];
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // 1️⃣ Thêm độc giả
    $sql_docgia = "INSERT INTO DocGia (HoTen, Email, SoDienThoai, NgayTaoThe) 
                   VALUES (?, ?, ?, NOW())";

    $stmt1 = $conn->prepare($sql_docgia);
    $stmt1->bind_param("sss", $hoten, $email, $sdt);

    if ($stmt1->execute()) {
        $MaDocGia = $stmt1->insert_id; // Lấy ID độc giả mới

        // 2️⃣ Tạo tài khoản cho độc giả
        $sql_tk = "INSERT INTO TaiKhoan (TenDangNhap, MatKhauHash, LoaiTaiKhoan, MaDocGia)
                   VALUES (?, ?, 1, ?)";

        $stmt2 = $conn->prepare($sql_tk);
        $stmt2->bind_param("ssi", $username, $password, $MaDocGia);

        if ($stmt2->execute()) {
            $message = "Đăng ký thành công! Bạn có thể đăng nhập ngay.";
        } else {
            $message = "Lỗi tạo tài khoản!";
        }
    } else {
        $message = "Lỗi tạo độc giả!";
    }
}
?>

<?php include 'header.php'; ?>

<div class="container mt-5" style="max-width: 500px;">
    <h3 class="text-center mb-4">Đăng Ký Tài Khoản</h3>

    <?php if ($message != ""): ?>
    <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label>Họ tên</label>
            <input type="text" name="hoten" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Số điện thoại</label>
            <input type="text" name="sdt" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tên đăng nhập</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Mật khẩu</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn btn-success w-100">Đăng ký</button>

        <p class="mt-3 text-center">
            Đã có tài khoản? <a href="login.php">Đăng nhập</a>
        </p>

    </form>
</div>

<?php include 'footer.php'; ?>
