<?php
require '../auth_check.php';
require_login(0);
include '../config.php';
include '../admin_header.php';

if (isset($_GET['xoa'])) {
  $id = intval($_GET['xoa']);
  $conn->query("DELETE FROM Sach WHERE MaSach = $id");
  header("Location: admin_sach.php"); exit;
}

$res = $conn->query("SELECT s.*, t.TenTheLoai FROM Sach s LEFT JOIN TheLoai t ON s.MaTheLoai = t.MaTheLoai ORDER BY s.MaSach DESC");
?>
<div class="container" style="max-width:1100px;margin:20px auto;">
  <h2>Quản lý sách <a class="btn" href="admin_them_sach.php" style="float:right">+ Thêm sách</a></h2>
  <table class="table"><tr><th>ID</th><th>Tên</th><th>Thể loại</th><th>Tồn</th><th>Hành động</th></tr>
    <?php while($r=$res->fetch_assoc()): ?>
      <tr>
        <td><?=$r['MaSach']?></td>
        <td><?=htmlspecialchars($r['TenSach'])?></td>
        <td><?=htmlspecialchars($r['TenTheLoai'])?></td>
        <td><?=$r['SoLuongTon']?></td>
        <td>
          <a class="btn small" href="admin_sua_sach.php?id=<?=$r['MaSach']?>">Sửa</a>
          <a class="btn small" href="admin_sach.php?xoa=<?=$r['MaSach']?>" onclick="return confirm('Xóa?')">Xóa</a>
        </td>
      </tr>
    <?php endwhile;?>
  </table>
</div>
<?php include '../footer.php'; ?>
