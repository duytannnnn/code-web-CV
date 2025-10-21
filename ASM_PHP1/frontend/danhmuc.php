<?php
if (isset($_GET['id'])) {
	$id = $_GET['id'];
} else {
	$id = '';
}
$sql_cate = mysqli_query($mysqli, "SELECT * FROM tbl_category, product 
	WHERE tbl_category.category_id = product.category_id AND product.category_id = '$id' 
	ORDER BY product.product_id ASC");

// Lấy tên danh mục thêm vào thẻ h3 VD: Điện thoai;
$sql_category = mysqli_query($mysqli, "SELECT * FROM tbl_category, product 
	WHERE tbl_category.category_id = product.category_id AND product.category_id = '$id' 
	ORDER BY product.product_id ASC");
$sql_title = mysqli_fetch_array($sql_category);
$title = $sql_title['category_name'];
?>

<!-- ========== CSS: Làm layout sản phẩm bằng nhau ========== -->
<style>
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
	background: #fff;
	transition: 0.3s ease;
}

.men-pro-item:hover {
	box-shadow: 0 4px 10px rgba(0,0,0,0.1);
	transform: translateY(-4px);
}

.men-thumb-item img {
	height: 220px;
	width: 100%;
	object-fit: contain;
}

.item-info-product {
	flex-grow: 1;
	display: flex;
	flex-direction: column;
	justify-content: space-between;
}

.item-info-product h4 {
	min-height: 48px; /* Cố định chiều cao tên sản phẩm */
	overflow: hidden;
	text-overflow: ellipsis;
	white-space: nowrap;
}

.info-product-price {
	font-size: 16px;
	margin: 8px 0;
}

.snipcart-details .button {
	background: #007bff;
	border: none;
	color: white;
	padding: 8px 16px;
	border-radius: 4px;
	cursor: pointer;
	transition: 0.3s;
}

.snipcart-details .button:hover {
	background: #0056b3;
}

/* Căn hàng đều */
.product-sec1 .row {
	display: flex;
	flex-wrap: wrap;
	align-items: stretch;
}

.product-sec1 .col-md-4 {
	display: flex;
	flex-direction: column;
}
</style>

<!-- top Products -->
<div class="ads-grid py-sm-5 py-4">
	<div class="container py-xl-4 py-lg-2">
		<!-- tittle heading -->
		<h3 class="tittle-w3l text-center mb-lg-5 mb-sm-4 mb-3">
			<?php echo $title ?>
		</h3>
		<!-- //tittle heading -->
		<div class="row">
			<!-- product left -->
			<div class="agileinfo-ads-display col-lg-12">
				<div class="wrapper">
					<!-- first section -->
					<div class="product-sec1 px-sm-4 px-3 py-sm-5 py-3 mb-4">
						<div class="row">
							<?php
							while ($row_product = mysqli_fetch_array($sql_cate)) {
							?>
								<div class="col-md-4 product-men mt-5">
									<div class="men-pro-item simpleCart_shelfItem">
										<div class="men-thumb-item text-center">
											<img src="images/<?php echo $row_product['product_image'] ?>" alt="<?php echo $row_product['product_name'] ?>" class="img-fluid">
											<div class="men-cart-pro">
												<div class="inner-men-cart-pro">
													<a href="?quanli=chitietsp&id=<?php echo $row_product['product_id'] ?>" class="link-product-add-cart">Xem sản phẩm</a>
												</div>
											</div>
										</div>
										<div class="item-info-product text-center border-top mt-4">
											<h4 class="pt-1">
												<a href="?quanli=chitietsp&id=<?php echo $row_product['product_id'] ?>">
													<?php echo $row_product['product_name'] ?>
												</a>
											</h4>
											<div class="info-product-price my-2">
												<span class="item_price"><?php echo number_format($row_product['product_discount']) . ".đ" ?></span>
												<del><?php echo number_format($row_product['product_price']) . ".đ" ?></del>
											</div>
											<div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
												<form action="?quanli=giohang" method="post">
													<fieldset>
														<input type="hidden" name="tensanpham" value="<?php echo $row_product['product_name'] ?>" />
														<input type="hidden" name="sanpham_id" value="<?php echo $row_product['product_id'] ?>" />
														<input type="hidden" name="giasanpham" value="<?php echo $row_product['product_discount'] ?>" />
														<input type="hidden" name="hinhanh" value="<?php echo $row_product['product_image'] ?>" />
														<input type="hidden" name="soluong" value="1" />
														<input type="submit" name="themgiohang" value="Thêm vào giỏ" class="button" />
													</fieldset>
												</form>
											</div>
										</div>
									</div>
								</div>
							<?php
							}
							?>
						</div>
					</div>
					<!-- //first section -->
				</div>
			</div>
			<!-- //product left -->
		</div>
	</div>
</div>
<!-- //top products -->
