<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Shop Hoa</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #fff8f8;
        }
        header {
            background-color: #ff6fa8;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }
        nav a {
            color: white;
            margin: 0 12px;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        .hero {
            background-image: url('image/hinh-nen-mau-hong-pastel.jpg');
            background-size: cover;
            background-position: center;
            height: 400px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: red;
            font-size: 40px;
            font-weight: bold;
            text-align: center;
        }
        .products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px,1fr));
            gap: 20px;
            padding: 30px;
        }
        .product {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 5px rgba(0,0,0,0.2);
            text-align: center;
        }
        .product img {
            width: 100%;
            height: 280px;
            object-fit: contain;
            border-radius: 10px;
        }
        footer {
            background: linear-gradient(to right, #ff8fcf, #ff6fa8);
            text-align: center;
            padding: 20px 0;
        }
        footer p {
            margin: 5px 0;
            color: #fff;
            font-size: 16px;
        }
    </style>
</head>
<body>

<header>
    <h2>🌸 Shop Hoa</h2>
    <nav>
        <a href="#">Trang chủ</a>
        <a href="login.php">Đăng nhập</a>
        <a href="register.php">Đăng ký</a>
        <a href="#">Liên hệ</a>
    </nav>
</header>

<div class="hero">
    Chào mừng bạn đến với cửa hàng hoa!
</div>

<section class="products">
    <div class="product">
        <img src="img/Hoa Hồng Đỏ -hong_do.jpg" alt="">
        <h3>Bó Hoa Hồng Đỏ</h3>
    </div>
    <div class="product">
        <img src="img/Hoa Hồng Trắng Tinh Khôi - hong_trang.jpg" alt="">
        <h3>Hoa Hồng Trắng</h3>
    </div>
    <div class="product">
        <img src="img/Hoa Hồng Sáp Cao Cấp - hong_sap.jpg" alt="">
        <h3>Hoa Hồng Sáp</h3>
    </div>
    <div class="product">
        <img src="img/Hoa Baby Hồng - baby_hong.jpeg" alt="">
        <h3>Hoa Baby Hồng</h3>
    </div>
    <div class="product">
        <img src="img/Baby Tím Pastel - baby_tim.jpg" alt="">
        <h3>Hoa Baby Tím</h3>
    </div>
</section>

<footer>
    <p><b>Thông Tin Liên Hệ</b></p>
    <p>Địa chỉ: 159/21 Đường 11, TP. Thủ Đức, TP.HCM</p>
    <p>SĐT: 0703 740 547</p>
    <p>Email: nguyennngocchien373@gmail.com</p>
</footer>

</body>
</html>
