<?php
require 'auth_check.php';
require_login(1); // độc giả
include 'config.php';
include 'header.php';

$MaDocGia = intval($_SESSION['MaDocGia']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $hoten = trim($_POST['HoTen'] ?? '');
    $sdt = trim($_POST['SoDienThoai'] ?? '');
    if ($hoten !== '') {
        $stmt = $conn->prepare("UPDATE DocGia SET HoTen=?, SoDienThoai=? WHERE MaDocGia=?");
        $stmt->bind_param("ssi",$hoten,$sdt,$MaDocGia);
        $stmt->execute(); $stmt->close();
        $msg = "Cập nhật thành công.";
    }
}

$user = $conn->query("SELECT * FROM DocGia WHERE MaDocGia = $MaDocGia")->fetch_assoc();
$phieu = $conn->query("SELECT * FROM PhieuMuon WHERE MaDocGia = $MaDocGia ORDER BY NgayMuon DESC");
?>

<div class="container" style="max-width:1000px;margin:20px auto;">
  <h2>Tài khoản của tôi</h2>
  <?php if(!empty($msg)) echo "<div class='alert alert-success'>".htmlspecialchars($msg)."</div>"; ?>
  <div style="display:flex;gap:20px;flex-wrap:wrap">
    <div style="flex:1;min-width:320px">
      <h3>Thông tin</h3>
      <form method="post">
        <label>Họ tên</label><input name="HoTen" class="form-control" value="<?=htmlspecialchars($user['HoTen'])?>">
        <label>Email</label><input class="form-control" value="<?=htmlspecialchars($user['Email'])?>" disabled>
        <label>Số điện thoại</label><input name="SoDienThoai" class="form-control" value="<?=htmlspecialchars($user['SoDienThoai'])?>">
        <button class="btn" name="update" style="margin-top:8px">Cập nhật</button>
      </form>
    </div>

    <div style="flex:1.5;min-width:320px">
      <h3>Phiếu mượn</h3>
      <table class="table">
        <tr><th>Mã</th><th>Ngày mượn</th><th>Hẹn trả</th><th>Trạng thái</th><th>Chi tiết</th></tr>
        <?php while($p=$phieu->fetch_assoc()): ?>
          <tr>
            <td><?=$p['MaPhieuMuon']?></td>
            <td><?=$p['NgayMuon']?></td>
            <td><?=$p['NgayHenTra']?></td>
            <td>
              <?php if ($p['TrangThai']==0 && $p['NgayHenTra'] >= date('Y-m-d')) echo 'Đang mượn';
                    else if ($p['TrangThai']==0 && $p['NgayHenTra'] < date('Y-m-d')) echo 'Quá hạn';
                    else echo 'Đã trả'; ?>
            </td>
            <td><a class="btn small" href="chitiet_phieu.php?id=<?=$p['MaPhieuMuon']?>">Xem</a></td>
          </tr>
        <?php endwhile;?>
      </table>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
