<?php
include 'config.php';
include 'header.php';

$q = trim($_GET['q'] ?? '');
$theloai = intval($_GET['theloai'] ?? 0);
$tacgia = intval($_GET['tacgia'] ?? 0);

// lấy filter lists
$tlRes = $conn->query("SELECT MaTheLoai, TenTheLoai FROM TheLoai ORDER BY TenTheLoai");
$tgRes = $conn->query("SELECT MaTacGia, TenTacGia FROM TacGia ORDER BY TenTacGia");

// build where
$where = "WHERE 1=1 ";
if ($q !== '') $where .= " AND s.TenSach LIKE '%".$conn->real_escape_string($q)."%'";
if ($theloai) $where .= " AND s.MaTheLoai = ".intval($theloai);
if ($tacgia) $where .= " AND EXISTS (SELECT 1 FROM Sach_TacGia st WHERE st.MaSach = s.MaSach AND st.MaTacGia = ".intval($tacgia).")";

$sql = "SELECT s.MaSach, s.TenSach, s.HinhAnh, s.NamXuatBan, t.TenTheLoai,
        (SELECT GROUP_CONCAT(tg.TenTacGia SEPARATOR ', ') FROM Sach_TacGia st JOIN TacGia tg ON st.MaTacGia = tg.MaTacGia WHERE st.MaSach = s.MaSach) AS TacGiaList
        FROM Sach s
        LEFT JOIN TheLoai t ON s.MaTheLoai = t.MaTheLoai
        $where
        ORDER BY s.MaSach DESC";
$res = $conn->query($sql);
?>

<div class="container" style="max-width:1100px;margin:20px auto;">
  <h2>Danh sách sách</h2>

  <form method="get" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap;">
    <input name="q" placeholder="Tìm theo tên sách..." value="<?=htmlspecialchars($q)?>" class="form-control" style="flex:1;min-width:180px">
    <select name="theloai" class="form-control">
      <option value="0">Tất cả thể loại</option>
      <?php while($r=$tlRes->fetch_assoc()): ?>
        <option value="<?=$r['MaTheLoai']?>" <?=($theloai==$r['MaTheLoai']?'selected':'')?>><?=htmlspecialchars($r['TenTheLoai'])?></option>
      <?php endwhile;?>
    </select>
    <select name="tacgia" class="form-control">
      <option value="0">Tất cả tác giả</option>
      <?php while($r=$tgRes->fetch_assoc()): ?>
        <option value="<?=$r['MaTacGia']?>" <?=($tacgia==$r['MaTacGia']?'selected':'')?>><?=htmlspecialchars($r['TenTacGia'])?></option>
      <?php endwhile;?>
    </select>
    <button class="btn">Tìm</button>
  </form>

  <div class="book-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px;">
    <?php if ($res && $res->num_rows): while($b = $res->fetch_assoc()): 
      $img = $b['HinhAnh'] ? 'assets/img/'.$b['HinhAnh'] : 'assets/img/default.jpg';
    ?>
      <a href="chitietsach.php?masach=<?=$b['MaSach']?>" class="card" style="display:block;text-decoration:none;color:inherit">
        <div style="height:240px;overflow:hidden"><img src="<?=$img?>" style="width:100%;height:100%;object-fit:cover;border-radius:6px 6px 0 0"></div>
        <div style="padding:10px;background:#fff;border-radius:0 0 6px 6px">
          <h4 style="margin:0 0 6px;font-size:15px"><?=$b['TenSach']?></h4>
          <p style="margin:0;color:#666;font-size:13px"><?=$b['TacGiaList']?:'Chưa có tác giả'?></p>
          <p style="margin:6px 0 0;font-size:12px;color:#999"><?=$b['TenTheLoai']?> · <?=$b['NamXuatBan']?></p>
        </div>
      </a>
    <?php endwhile; else: ?>
      <p>Không tìm thấy sách.</p>
    <?php endif; ?>
  </div>
</div>

<?php include 'footer.php'; ?>
