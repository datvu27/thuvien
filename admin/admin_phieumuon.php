<?php
require '../auth_check.php';
require_login(0);
include '../config.php';
include '../admin_header.php';

// xử lý đánh dấu trả (theo MaChiTietPM)
if (isset($_GET['tra'])) {
    $id = intval($_GET['tra']);
    $conn->query("UPDATE ChiTietPhieuMuon SET TrangThai=1, NgayTraThucTe=NOW() WHERE MaChiTietPM=$id");
    header("Location: admin_phieumuon.php"); exit;
}

$res = $conn->query("SELECT pm.*, dg.HoTen FROM PhieuMuon pm JOIN DocGia dg ON pm.MaDocGia = dg.MaDocGia ORDER BY pm.NgayMuon DESC");
?>
<div class="container" style="max-width:1100px;margin:20px auto;">
  <h2>Quản lý phiếu mượn</h2>
  <a class="btn" href="admin_themphieu.php" style="float:right">+ Tạo phiếu</a>
  <table class="table"><tr><th>ID</th><th>Độc giả</th><th>Ngày mượn</th><th>Hẹn trả</th><th>Trạng thái</th><th>Chi tiết</th></tr>
    <?php while($r=$res->fetch_assoc()): ?>
      <tr>
        <td><?=$r['MaPhieuMuon']?></td>
        <td><?=htmlspecialchars($r['HoTen'])?></td>
        <td><?=$r['NgayMuon']?></td>
        <td><?=$r['NgayHenTra']?></td>
        <td><?php if($r['TrangThai']==0) echo 'Đang mượn'; else echo 'Đã trả'; ?></td>
        <td><a class="btn small" href="admin_chitiet_phieu.php?id=<?=$r['MaPhieuMuon']?>">Xem</a></td>
      </tr>
    <?php endwhile;?>
  </table>
</div>
<?php include '../footer.php'; ?>
