<?php
session_start();


$conn = mysqli_connect("localhost", "root", "", "BanXeIT334"); 
    die("Kết nối thất bại: " . mysqli_connect_error());



if (isset($_GET['item'])) {
    $id = intval($_GET['item']);

    $sql = "SELECT * FROM books WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $book = mysqli_fetch_assoc($result);

        
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }

        
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            $_SESSION['cart'][$id] = array(
                'title' => $book['title'],
                'author' => $book['author'],
                'price' => $book['price'],
                'quantity' => 1
            );
        }

        
        header("Location: cart.php");
        exit();
    } else {
        echo "Không tìm thấy sách có ID = $id";
    }
} else {
    echo "Không có sản phẩm nào được chọn.";
}

mysqli_close($conn);
?>
