<?php
include 'config.php';
include 'header.php';

$id = intval($_GET['id'] ?? 0);
$phieu = $conn->query("SELECT pm.*, dg.HoTen FROM PhieuMuon pm JOIN DocGia dg ON pm.MaDocGia = dg.MaDocGia WHERE pm.MaPhieuMuon = $id")->fetch_assoc();
$ct = $conn->query("SELECT ct.*, s.TenSach FROM ChiTietPhieuMuon ct JOIN Sach s ON ct.MaSach = s.MaSach WHERE ct.MaPhieuMuon = $id");
?>
<div class="container" style="max-width:1000px;margin:20px auto;">
  <h2>Chi tiết phiếu #<?=$phieu['MaPhieuMuon']?></h2>
  <p><strong>Độc giả:</strong> <?=$phieu['HoTen']?></p>
  <p><strong>Ngày mượn:</strong> <?=$phieu['NgayMuon']?></p>
  <p><strong>Ngày hẹn trả:</strong> <?=$phieu['NgayHenTra']?></p>
  <table class="table"><tr><th>Sách</th><th>Ngày trả</th><th>Ghi chú</th><th>Trạng thái</th><th>Hành động</th></tr>
    <?php while($r=$ct->fetch_assoc()): ?>
      <tr>
        <td><?=htmlspecialchars($r['TenSach'])?></td>
        <td><?= $r['NgayTraThucTe'] ?: 'Chưa trả' ?></td>
        <td><?=htmlspecialchars($r['GhiChu'])?></td>
        <td><?= $r['TrangThai']==0 ? 'Đang mượn' : 'Đã trả' ?></td>
        <td><?php if($r['TrangThai']==0){ ?><a class="btn small" href="admin/admin_phieumuon.php?tra=<?=$r['MaChiTietPM']?>">Đánh dấu trả</a><?php } ?></td>
      </tr>
    <?php endwhile;?>
  </table>
</div>
<?php include 'footer.php'; ?>
