<?php
require_once "includes/db.php";

// Lấy sách mới nhất
$sql = "SELECT MaSach, TenSach, TacGia, HinhAnh FROM sach ORDER BY MaSach DESC LIMIT 8";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thư Viện Trực Tuyến</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- File CSS của bạn -->
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>

<!-- HEADER -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">📚 Thư Viện</a>

        <div>
            <a href="login.php" class="btn btn-light btn-sm">Đăng nhập</a>
            <a href="register.php" class="btn btn-warning btn-sm">Đăng ký</a>
        </div>
    </div>
</nav>

<!-- BANNER -->
<div class="bg-light p-5 mb-4 text-center">
    <h1 class="fw-bold">Chào mừng bạn đến với Thư Viện Trực Tuyến</h1>
    <p class="text-muted">Tìm kiếm sách, đọc thông tin và mượn sách dễ dàng.</p>
</div>

<div class="container">
    <h3 class="mb-3 fw-bold">📘 Sách mới nhất</h3>

    <div class="row g-3">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-md-3">
                <div class="card h-100 shadow-sm">
                    <img src="assets/img/<?php echo $row['HinhAnh']; ?>" class="card-img-top" alt="Hình sách">

                    <div class="card-body">
                        <h6 class="card-title"><?php echo $row['TenSach']; ?></h6>
                        <p class="text-muted" style="font-size: 14px;"><?php echo $row['TacGia']; ?></p>

                        <a href="chitietsach.php?id=<?php echo $row['MaSach']; ?>" 
                           class="btn btn-primary btn-sm w-100">
                           Xem chi tiết
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
