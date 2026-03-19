<style>
/* ========== ĐỒNG BỘ LAYOUT SẢN PHẨM ========== */
.product-men {
    display: flex;
    justify-content: center;
}

.men-pro-item {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
    border: 1px solid #eee;
    border-radius: 8px;
    padding: 10px;
    transition: 0.3s;
    background-color: #fff;
}

.men-pro-item:hover {
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    transform: translateY(-5px);
}

.men-thumb-item img {
    height: 220px;
    width: 100%;
    object-fit: contain;
    margin-bottom: 10px;
}

.item-info-product {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.item-info-product h4 {
    min-height: 48px; /* cố định chiều cao tên */
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.info-product-price {
    font-size: 16px;
    margin-bottom: 10px;
}

.snipcart-details form .button {
    background: #007bff;
    border: none;
    color: white;
    padding: 8px 16px;
    border-radius: 4px;
    cursor: pointer;
    transition: 0.3s;
}

.snipcart-details form .button:hover {
    background: #0056b3;
}

/* Giới hạn phần mô tả hoặc text bên trong card */
.men-pro-item a.link-product-add-cart {
    font-size: 14px;
    padding: 6px 12px;
}

/* Giúp card sản phẩm cùng chiều cao trong mỗi hàng */
.product-sec1 .row {
    display: flex;
    flex-wrap: wrap;
}

.product-sec1 .product-men {
    display: flex;
    flex-direction: column;
}

.product-sec1 .product-men .men-pro-item {
    height: 100%;
}
</style>

<!-- top Products -->
<div class="ads-grid py-sm-5 py-4">
    <div class="container py-xl-4 py-lg-2">
        <!-- tittle heading -->
        <h3 class="tittle-w3l text-center mb-lg-5 mb-sm-4 mb-3">
            Sản Phẩm Nổi Bật
        </h3>
        <!-- //tittle heading -->
        <div class="row">
            <!-- product left -->
            <div class="agileinfo-ads-display col-lg-9">
                <div class="wrapper">
                    <?php
                    $sql_cate_home = mysqli_query($mysqli, "SELECT * FROM tbl_category ORDER BY category_id ASC");
                    while ($row_cate_home = mysqli_fetch_array($sql_cate_home)) {
                        $id_category = $row_cate_home['category_id'];
                    ?>
                        <!-- first section -->
                        <div class="product-sec1 px-sm-4 px-3 py-sm-5 py-3 mb-4">
                            <h3 class="heading-tittle text-center"><?php echo $row_cate_home['category_name'] ?></h3>
                            <div class="row">   
                                <?php
                                $sql_product = mysqli_query($mysqli, "SELECT * FROM product ORDER BY product_id DESC");
                                while ($row_product = mysqli_fetch_array($sql_product)) {
                                    if ($row_product['category_id'] == $id_category) {
                                ?>
                                        <div class="col-md-4 product-men mt-5">
                                            <div class="men-pro-item simpleCart_shelfItem">
                                                <div class="men-thumb-item text-center">
                                                    <img src="images/<?php echo $row_product['product_image'] ?>" alt="<?php echo $row_product['product_name'] ?>" class="img-fluid">
                                                    <div class="men-cart-pro">
                                                        <div class="inner-men-cart-pro">
                                                            <a href="?quanli=chitietsp&id=<?php echo $row_product['product_id'] ?>&category=<?php echo $row_product['category_id'] ?>" class="link-product-add-cart">Xem sản phẩm</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item-info-product text-center border-top mt-4">
                                                    <h4 class="pt-1">
                                                        <a href="?quanli=chitietsp&id=<?php echo $row_product['product_id'] ?>&category=<?php echo $row_product['category_id'] ?>">
                                                            <?php echo $row_product['product_name'] ?>
                                                        </a>
                                                    </h4>
                                                    <div class="info-product-price my-2">
                                                        <span class="item_price text-danger font-weight-bold">
                                                            <?php echo number_format((float)$row_product['product_discount']) . 'đ'; ?>
                                                        </span>

                                                        <del><?php echo number_format((float)$row_product['product_price']) . "đ" ?></del>
                                                    </div>
                                                    <div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
                                                        <form action="?quanli=giohang" method="post" id="addToCartForm">
                                                            <fieldset>
                                                                <input type="hidden" name="tensanpham" value="<?php echo $row_product['product_name'] ?>" />
                                                                <input type="hidden" name="sanpham_id" value="<?php echo $row_product['product_id'] ?>" />
                                                                <input type="hidden" name="giasanpham" value="<?php echo $row_product['product_discount'] ?>" />
                                                                <input type="hidden" name="hinhanh" value="<?php echo $row_product['product_image'] ?>" />
                                                                <input type="hidden" name="soluong" value="1"/>
                                                                <input type="submit" name="themgiohang" value="Thêm vào giỏ" class="button" />
                                                            </fieldset>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                <?php
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
            <!-- //product left -->

            <!-- product right -->
            <div class="col-lg-3 mt-lg-0 mt-4 p-lg-0">
                <div class="side-bar p-sm-4 p-3">
                    <div class="search-hotel border-bottom py-2">
                        <h3 class="agileits-sear-head mb-3">Tìm kiếm</h3>
                        <form action="#" method="post">
                            <input type="search" placeholder="Sản phẩm..." name="search" required="">
                            <input type="submit" value=" ">
                        </form>
                    </div>
                    <!-- price -->
                    <div class="range border-bottom py-2">
                        <h3 class="agileits-sear-head mb-3">Giá</h3>
                        <div class="w3l-range">
                            <ul>
                                <li>
                                    <a href="#">Dưới 1 triệu</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- //price -->

                    <!-- reviews -->
                    <div class="customer-rev border-bottom left-side py-2">
                        <h3 class="agileits-sear-head mb-3">Đánh giá khách hàng</h3>
                        <ul>
                            <li>
                                <a href="#">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half"></i>
                                    <span>5.0</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- electronics -->
                    <div class="left-side border-bottom py-2">
                        <h3 class="agileits-sear-head mb-3">Danh mục sản phẩm</h3>
                        <ul>
                            <?php
                            $sql_category_sidebar = mysqli_query($mysqli, 'SELECT * FROM tbl_category ORDER BY category_id ASC');
                            while ($row_category_sidebar = mysqli_fetch_array($sql_category_sidebar)) {
                            ?>
                                <li>
                                    <input type="checkbox" class="checked">
                                    <span class="span">
                                        <a href="danhmucsp.php?id=<?php echo $row_category_sidebar['category_id'] ?>">
                                            <?php echo $row_category_sidebar['category_name'] ?>
                                        </a>
                                    </span>
                                </li>
                            <?php
                            }
                            ?>
                        </ul>
                    </div>

                    <!-- best seller -->
                    <div class="f-grid py-2">
                        <h3 class="agileits-sear-head mb-3">Sản phẩm bán chạy</h3>
                        <div class="box-scroll">
                            <div class="scroll">
                                <?php
                                $sql_product_sidebar = mysqli_query($mysqli, "SELECT * FROM product WHERE product_hot='0' ORDER BY product_id ASC");
                                while ($row_product_sidebar = mysqli_fetch_array($sql_product_sidebar)) {
                                ?>
                                    <div class="row p-2">
                                        <div class="col-lg-3 col-sm-2 col-3 left-mar">
                                            <img src="images/<?php echo $row_product_sidebar['product_image'] ?>" alt="" class="img-fluid">
                                        </div>
                                        <div class="col-lg-9 col-sm-10 col-9 w3_mvd">
                                            <a style="color: #333;" href="">
                                                <?php echo $row_product_sidebar['product_name'] ?>
                                            </a><br>
                                            <a href="" class="price-mar mt-2">
                                                <?php echo number_format((float)$row_product_sidebar['product_discount']) . '.đ' ?>
                                            </a>
                                        </div>
                                    </div>
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <!-- //best seller -->
                </div>
            </div>
            <!-- //product right -->
        </div>
    </div>
</div>
<!-- //top products -->
