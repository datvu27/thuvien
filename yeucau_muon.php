<?php
session_start();
include 'config.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['MaTaiKhoan'])) {
    echo "<script>alert('Bạn cần đăng nhập để mượn sách!'); window.location='login.php';</script>";
    exit();
}

$maSach = $_GET['id'];

// Lấy thông tin tài khoản -> lấy MaDocGia
$maTaiKhoan = $_SESSION['MaTaiKhoan'];
$sql_tk = "SELECT MaDocGia FROM TaiKhoan WHERE MaTaiKhoan = ?";
$stmt_tk = $conn->prepare($sql_tk);
$stmt_tk->bind_param("i", $maTaiKhoan);
$stmt_tk->execute();
$res_tk = $stmt_tk->get_result();

if ($res_tk->num_rows == 0) {
    echo "<script>alert('Không tìm thấy tài khoản!'); history.back();</script>";
    exit();
}

$row_tk = $res_tk->fetch_assoc();
$maDocGia = $row_tk['MaDocGia'];

// Lấy thông tin sách
$sql_sach = "SELECT * FROM Sach WHERE MaSach = ?";
$stmt_sach = $conn->prepare($sql_sach);
$stmt_sach->bind_param("i", $maSach);
$stmt_sach->execute();
$res_sach = $stmt_sach->get_result();
$sach = $res_sach->fetch_assoc();

if ($sach['SoLuongTon'] <= 0) {
    echo "<script>alert('Sách đã hết, không thể mượn!'); history.back();</script>";
    exit();
}

// 1. Tạo phiếu mượn
$sql_pm = "INSERT INTO PhieuMuon (MaDocGia, NgayMuon, NgayHenTra, TrangThai)
           VALUES (?, NOW(), DATE_ADD(NOW(), INTERVAL 7 DAY), 0)";
$stmt_pm = $conn->prepare($sql_pm);
$stmt_pm->bind_param("i", $maDocGia);
$stmt_pm->execute();

$maPhieuMuon = $stmt_pm->insert_id;

// 2. Thêm chi tiết phiếu mượn
$sql_ct = "INSERT INTO ChiTietPhieuMuon (MaPhieuMuon, MaSach, NgayTraThucTe, GhiChu)
           VALUES (?, ?, NULL, NULL)";
$stmt_ct = $conn->prepare($sql_ct);
$stmt_ct->bind_param("ii", $maPhieuMuon, $maSach);
$stmt_ct->execute();

// 3. Giảm số lượng sách tồn
$sql_update = "UPDATE Sach SET SoLuongTon = SoLuongTon - 1 WHERE MaSach = ?";
$stmt_up = $conn->prepare($sql_update);
$stmt_up->bind_param("i", $maSach);
$stmt_up->execute();

echo "<script>
alert('Yêu cầu mượn thành công! Hạn trả là 7 ngày kể từ hôm nay.');
window.location='user_profile.php';
</script>";
?>
