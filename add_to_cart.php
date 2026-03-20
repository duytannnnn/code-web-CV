<?php
session_start();

$id    = $_POST['id'];       // ID hoa (PHẢI KHÁC NHAU)
$name  = $_POST['name'];
$price = $_POST['price'];
$image = $_POST['image'];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] =[];
}


/* ✅ Nếu hoa đã tồn tại → tăng số lượng */
if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['quantity'] += 1;
} 
/* ✅ Nếu là hoa mới → thêm dòng mới */
else {
    $_SESSION['cart'][$id] = [
        'name'     => $name,
        'price'    => $price,
        'image'    => $image,
        'quantity' => 1
    ];
}
header("Location: ../cart.php");
exit;
