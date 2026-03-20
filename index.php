<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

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
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }
        nav a {
            color: white;
            margin: 0 10px;
            text-decoration: none;
            font-weight: bold;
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
        }
        .logout-btn {
            background: #ff4da6;
            color: white;
            padding: 10px 18px;
            border-radius: 10px;
            text-decoration: none;  /* bỏ gạch chân */
            font-size: 14px;
            display: inline-block;
            font-weight: bold;
       }

       .logout-btn:hover {
            background: #ff1a8c;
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
            border-radius: 10px;
            height: 280px;
            object-fit: contain;

        }
        .price {
            color: #ff1a8c;
            font-size: 18px;
            font-weight: bold;
            margin: 8px 0;
        }

        .add-cart {
            background: #ff6fa8;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .add-cart:hover {
            background: #ff1a8c;
        } 

        footer {
            background: linear-gradient(to right, #ff8fcf, #ff6fa8);
            text-align: center;
            padding: 20px 0;
        }
        footer p {
            margin: 5px 0;
            color: #fff;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <header>
        <h2>🌸 Shop Hoa</h2>
        <nav>
            <a href="#">Trang chủ</a>
            <a href="cart.php">Giỏ hàng</a>
            <a href="#">Admin</a>
        </nav>
        <?php if (isset($_SESSION["username"])): ?>
        <!-- Nếu đã đăng nhập thì hiện nút Đăng xuất -->
            <a href="logout.php" class="logout-btn">Đăng xuất</a>
        </form>
    <?php else: ?>
        <!-- Nếu chưa đăng nhập thì hiện nút Đăng nhập -->
        <a href="login.php">Đăng nhập</a>
    <?php endif; ?>
    </header>

    <div class="hero">
    <?php
        echo "Chào mừng " . htmlspecialchars($_SESSION['username']) . " đến với cửa hàng hoa!";
    ?>
    </div>


    <section class="products">
        <div class="product">
            <img src="img/Hoa Hồng Đỏ -hong_do.jpg" />
            <h3>Bó hoa hồng</h3>
            <p class="price">250.000 VNĐ</p>
           
            <form action="/actions/add_to_cart.php" method="post">
              <input type="hidden" name="id" value="1">
              <input type="hidden" name="name" value="Bó Hoa Hồng Đỏ">
              <input type="hidden" name="price" value="250000">
              <input type="hidden" name="image" value="img/Hoa Hồng Đỏ -hong_do.jpg">
              <button type="submit" class="add-cart">Thêm vào giỏ hàng</button>
            </form>
        </div>
        <div class="product">
            <img src="img/Hoa Hồng Trắng Tinh Khôi - hong_trang.jpg" />
            <h3>Hoa Hồng trắng</h3>
            <p class="price">270.000 VNĐ</p>
            
            <form action="add_to_cart.php" method="post">
              <input type="hidden" name="id" value="2">
              <input type="hidden" name="name" value="Hoa Hồng trắng">
              <input type="hidden" name="price" value="270000">
              <input type="hidden" name="image" value="img/Hoa Hồng Trắng Tinh Khôi - hong_trang.jpg">
              <button type="submit" class="add-cart">Thêm vào giỏ hàng</button>
            </form>
        </div>
        <div class="product">
            <img src="img/Hoa Hồng Sáp Cao Cấp - hong_sap.jpg" />
            <h3>Hoa Hồng Sáp</h3>
            <p class="price">265.000 VNĐ</p>
            
            <form action="add_to_cart.php" method="post">
              <input type="hidden" name="id" value="3">
              <input type="hidden" name="name" value="Hoa Hồng Sáp">
              <input type="hidden" name="price" value="265000">
              <input type="hidden" name="image" value="img/Hoa Hồng Sáp Cao Cấp - hong_sap.jpg">
              <button type="submit" class="add-cart">Thêm vào giỏ hàng</button>
            </form>
        </div>
        <div class="product">
            <img src="img/Hoa Baby Hồng - baby_hong.jpeg" />
            <h3>Hoa baby hồng</h3>
            <p class="price">190.000 VNĐ</p>
            
            <form action="add_to_cart.php" method="post">
              <input type="hidden" name="id" value="4">
              <input type="hidden" name="name" value="Hoa baby hồng">
              <input type="hidden" name="price" value="190000">
              <input type="hidden" name="image" value="img/Hoa Baby Hồng - baby_hong.jpeg">
              <button type="submit" class="add-cart">Thêm vào giỏ hàng</button>
            </form>
        </div>
        <div class="product">
            <img src="img/Baby Tím Pastel - baby_tim.jpg" />
            <h3>Hoa Baby Tím</h3>
            <p class="price">180.000 VNĐ</p>
           
            <form action="add_to_cart.php" method="post">
              <input type="hidden" name="id" value="5">
              <input type="hidden" name="name" value="Hoa Baby Tím">
              <input type="hidden" name="price" value="180000">
              <input type="hidden" name="image" value="img/Baby Tím Pastel - baby_tim.jpg">
              <button type="submit" class="add-cart">Thêm vào giỏ hàng</button>
            </form>
        </div>
        <div class="product">
            <img src="img/Bó Hoa Mix Màu Luxury - mix_luxury.jpg" />
            <h3>Hoa mix màu</h3>
            <p class="price">350.000 VNĐ</p>
            
            <form action="add_to_cart.php" method="post">
              <input type="hidden" name="id" value="6">
              <input type="hidden" name="name" value="Hoa mix màu">
              <input type="hidden" name="price" value="350000">
              <input type="hidden" name="image" value="img/Bó Hoa Mix Màu Luxury - mix_luxury.jpg">
              <button type="submit" class="add-cart">Thêm vào giỏ hàng</button>
            </form>
        </div>
        <div class="product">
            <img src="img/Bó Hoa Tulip Đỏ - tulip_do.jpg" />
            <h3>Hoa Tulip đỏ</h3>
            <p class="price">300.000 VNĐ</p>
            
            <form action="add_to_cart.php" method="post">
              <input type="hidden" name="id" value="7">
              <input type="hidden" name="name" value="Hoa Tulip đỏ">
              <input type="hidden" name="price" value="300000">
              <input type="hidden" name="image" value="img/Bó Hoa Tulip Đỏ - tulip_do.jpg">
              <button type="submit" class="add-cart">Thêm vào giỏ hàng</button>
            </form>
        </div>
        <div class="product">
            <img src="img/Kệ Hoa Khai Trương Cao Cấp - ke_khai_truong.jpg" />
            <h3>Kệ hoa khai trươnq</h3>
            <p class="price">500.000 VNĐ</p>
            
            <form action="add_to_cart.php" method="post">
              <input type="hidden" name="id" value="8">
              <input type="hidden" name="name" value="Kệ hoa khai trươnq">
              <input type="hidden" name="price" value="500000">
              <input type="hidden" name="image" value="img/Kệ Hoa Khai Trương Cao Cấp - ke_khai_truong.jpg">
              <button type="submit" class="add-cart">Thêm vào giỏ hàng</button>
            </form>
        </div>
        <div class="product">
            <img src="img/Lẵng Hoa Khai Trương Mini - lang_khai_truong.jpg" />
            <h3>Lẳng hoa khai trươnq</h3>
            <p class="price">390.000 VNĐ</p>
            <form action="add_to_cart.php" method="post">
              <input type="hidden" name="id" value="9">
              <input type="hidden" name="name" value="Lẳng hoa khai trươnq">
              <input type="hidden" name="price" value="390000">
              <input type="hidden" name="image" value="img/Lẵng Hoa Khai Trương Mini - lang_khai_truong.jpg">
              <button type="submit" class="add-cart">Thêm vào giỏ hàng</button>
            </form>
        </div>
    </section> 
           
    <footer>
        <P> Thông Tin Liên Hệ:</P>
        <p>Đc: 159/21, Đường 11, Phường Thủ Đức, TP.HCM</p>
        <p>SĐT: 0703740547</p>
        <p>Email: nguyennngocchien373@gmail.com</p>
    </footer>
</body>
</html>


