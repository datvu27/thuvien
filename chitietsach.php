<?php
session_start();
include 'config.php';
include 'header.php';

$masach = intval($_GET['masach'] ?? 0);
if ($masach <= 0) { echo "<div class='container'>Sách không hợp lệ</div>"; include 'footer.php'; exit; }

$stmt = $conn->prepare("SELECT s.*, t.TenTheLoai FROM Sach s LEFT JOIN TheLoai t ON s.MaTheLoai = t.MaTheLoai WHERE s.MaSach = ? LIMIT 1");
$stmt->bind_param("i",$masach); $stmt->execute(); $res = $stmt->get_result();
if (!$res || $res->num_rows==0) { echo "<div class='container'>Không tìm thấy sách</div>"; include 'footer.php'; exit; }
$book = $res->fetch_assoc();
$stmt->close();

$stmt2 = $conn->prepare("SELECT tg.TenTacGia FROM Sach_TacGia st JOIN TacGia tg ON st.MaTacGia = tg.MaTacGia WHERE st.MaSach = ?");
$stmt2->bind_param("i",$masach); $stmt2->execute(); $r2 = $stmt2->get_result();
$tacgia_arr = [];
while($rr = $r2->fetch_assoc()) $tacgia_arr[] = $rr['TenTacGia'];
$tacgia_str = $tacgia_arr ? implode(', ',$tacgia_arr) : 'Chưa có tác giả';

$img = $book['HinhAnh'] ? 'assets/img/'.$book['HinhAnh'] : 'assets/img/default.jpg';
?>

<div class="container" style="max-width:1000px;margin:20px auto;">
  <a href="danhsachsach.php">&laquo; Quay lại</a>
  <div style="display:flex;gap:20px;margin-top:12px;flex-wrap:wrap">
    <div style="flex:0 0 320px">
      <img src="<?=$img?>" style="width:100%;border-radius:8px;object-fit:cover;height:420px">
    </div>
    <div style="flex:1;min-width:260px">
      <h2><?=htmlspecialchars($book['TenSach'])?></h2>
      <p><strong>Tác giả:</strong> <?=htmlspecialchars($tacgia_str)?></p>
      <p><strong>Thể loại:</strong> <?=htmlspecialchars($book['TenTheLoai']?:'Chưa có')?></p>
      <p><strong>Năm XB:</strong> <?=htmlspecialchars($book['NamXuatBan'])?></p>
      <h4>Mô tả</h4>
      <p><?=nl2br(htmlspecialchars($book['MoTa']?:'Chưa có mô tả'))?></p>
      <h4>Tình trạng</h4>
      <?php if (intval($book['SoLuongTon'])>0): ?>
        <p style="color:green">Còn <?=intval($book['SoLuongTon'])?> bản</p>
        <?php if (isset($_SESSION['MaTaiKhoan'])): ?>
          <form method="post" action="yeucau_muon.php">
            <input type="hidden" name="MaSach" value="<?=$masach?>">
            <button class="btn">Yêu cầu mượn</button>
          </form>
        <?php else: ?>
          <a href="login.php" class="btn">Đăng nhập để mượn</a>
        <?php endif; ?>
      <?php else: ?>
        <p style="color:#c00">Tạm hết sách</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
