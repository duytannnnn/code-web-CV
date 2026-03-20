<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng</title>
    <style>
        body { font-family: Arial; background: #fff8f8; }
        table {
            width: 85%;
            margin: 30px auto;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #ff6fa8;
            color: white;
        }
        img {
            width: 80px;
        }
        input[type=number] {
            width: 60px;
            padding: 5px;
            text-align: center;
        }
        .btn {
            padding: 6px 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        .update {
            background: #4caf50;
            color: white;
        }
        .remove {
            background: #ff4d4d;
            color: white;
        }
        .total {
            text-align: right;
            font-weight: bold;
            padding: 20px;
        }
        a {
            display: block;
            text-align: center;
            margin: 20px;
            text-decoration: none;
            color: #ff1a8c;
            font-weight: bold;
        }
        .btn.update {
            background: #ff6fa8;
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            font-size: 18px;
            line-height: 1;
        } 

        .btn.update:hover {
            background: #ff1a8c;
        }

    </style>
</head>
<body>

<h2 style="text-align:center;">🛒 Giỏ hàng của bạn</h2>

<table>
    <tr>
        <th>Hình ảnh</th>
        <th>Tên hoa</th>
        <th>Giá</th>
        <th>Số lượng</th>
        <th>Thành tiền</th>
        <th>Thao tác</th>
    </tr>

<?php
$total = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $item) {
        $subtotal = $item['price'] * $item['quantity'];
        $total += $subtotal;
        ?>
        <tr>
            <td><img src="<?= $item['image'] ?>"></td>
            <td><?= $item['name'] ?></td>
            <td><?= number_format($item['price']) ?> VNĐ</td>

    
            <td>
                 <div style="display:flex; justify-content:center; align-items:center; gap:5px;">
                 <!-- Nút trừ -->
                 <form action="actions/update_cart.php" method="post">
                      <input type="hidden" name="id" value="<?= $id ?>">
                      <input type="hidden" name="action" value="decrease">
                      <button class="btn update">−</button>
                 </form>

                 <!-- Hiển thị số lượng -->
                 <strong><?= $item['quantity'] ?></strong>

                 <!-- Nút cộng -->
                 <form action="actions/update_cart.php" method="post">
                     <input type="hidden" name="id" value="<?= $id ?>">
                     <input type="hidden" name="action" value="increase">
                     <button class="btn update">+</button>
                 </form>
                 </div>
            </td>

            

            <td><?= number_format($subtotal) ?> VNĐ</td>

            <td>
                <form action="remove_cart.php" method="post" 
                      onsubmit="return confirm('Bạn có chắc muốn xóa hoa này?');">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button class="btn remove">Xóa</button>
                </form>
            </td>
        </tr>
        <?php
    }
} else {
    echo "<tr><td colspan='6'>Giỏ hàng trống</td></tr>";
}
?>

<tr>
    <td colspan="4" class="total">Tổng tiền:</td>
    <td colspan="2" class="total"><?= number_format($total) ?> VNĐ</td>
</tr>

</table>

<a href="index.php">⬅ Quay lại mua tiếp</a>

</body>
</html>
