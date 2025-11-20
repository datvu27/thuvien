<?php
require '../auth_check.php';
require_login(0);
include '../config.php';
include '../admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['themTheLoai'])) {
        $t = $conn->real_escape_string($_POST['TenTheLoai']);
        if($t) $conn->query("INSERT INTO TheLoai (TenTheLoai) VALUES ('$t')");
    }
    if (isset($_POST['themTacGia'])) {
        $n = $conn->real_escape_string($_POST['TenTacGia']);
        $ts = $conn->real_escape_string($_POST['TieuSu']);
        if($n) $conn->query("INSERT INTO TacGia (TenTacGia, TieuSu) VALUES ('$n','$ts')");
    }
}
$theloai = $conn->query("SELECT * FROM TheLoai ORDER BY TenTheLoai");
$tacgia = $conn->query("SELECT * FROM TacGia ORDER BY TenTacGia");
?>
<div class="container" style="max-width:1000px;margin:20px auto;">
  <h2>Quản lý Thể loại & Tác giả</h2>
  <div style="display:flex;gap:20px;flex-wrap:wrap">
    <div style="flex:1;min-width:320px">
      <h3>Thể loại</h3>
      <form method="post"><input name="TenTheLoai" class="form-control" placeholder="Tên thể loại"><button class="btn" name="themTheLoai" style="margin-top:8px">Thêm</button></form>
      <table class="table"><tr><th>ID</th><th>Tên</th></tr><?php while($r=$theloai->fetch_assoc()): ?><tr><td><?=$r['MaTheLoai']?></td><td><?=htmlspecialchars($r['TenTheLoai'])?></td></tr><?php endwhile;?></table>
    </div>
    <div style="flex:1;min-width:320px">
      <h3>Tác giả</h3>
      <form method="post"><input name="TenTacGia" class="form-control" placeholder="Tên tác giả"><textarea name="TieuSu" class="form-control" placeholder="Tiểu sử"></textarea><button class="btn" name="themTacGia" style="margin-top:8px">Thêm</button></form>
      <table class="table"><tr><th>ID</th><th>Tên</th><th>Tiểu sử</th></tr><?php while($r=$tacgia->fetch_assoc()): ?><tr><td><?=$r['MaTacGia']?></td><td><?=htmlspecialchars($r['TenTacGia'])?></td><td><?=htmlspecialchars($r['TieuSu'])?></td></tr><?php endwhile;?></table>
    </div>
  </div>
</div>
<?php include '../footer.php'; ?>
