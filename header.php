<?php
$isDark = (isset($headerTheme) && $headerTheme === 'dark');

$headerClass = $isDark ? 'header glassesco_header bg-cat--4 header--two' : 'header glassesco_header';
$logoImg     = $isDark ? 'img/logo/2.png' : 'img/logo/logo1.png';
$cartIcon    = $isDark ? 'img/icons/icon2.png' : 'img/icons/icon.png';
$textClass   = $isDark ? ' white_text' : '';
?>
<!doctype html>
<html class="no-js" lang="zxx">



<head>
	<meta charset="utf-8">
	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<title><?php echo isset($pageTitle) ? $pageTitle : 'Myspec'; ?></title>
	<meta name="description" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<!-- Favicon -->
	<link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
	<link rel="apple-touch-icon" href="img/icon.png">

	<!-- Google font (font-family: 'Oswald', sans-serif;) -->
	<link href="https://fonts.googleapis.com/css?family=Oswald:300,400,500,600,700" rel="stylesheet">
	<!-- Google font (font-family: 'Poppins', sans-serif;) -->
	<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">

	<!-- Plugins -->
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/plugins.css">

	<!-- Style Css -->
	<link rel="stylesheet" href="style.css">

	<!-- Custom Styles -->
	<link rel="stylesheet" href="css/custom.css">
</head>

<body>


	<!-- Wrapper -->
	<div id="wrapper" class="wrapper">


		<!-- Header -->
		<header class="<?php echo $headerClass; ?>">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-xl-3 col-lg-2 col-md-4">
						<div class="logo">
							<a href="index.php">
								<img src="<?php echo $logoImg; ?>" alt="Glassesco Logo">
							</a>
						</div>
					</div>
					<div class="col-xl-9 col-lg-10 col-md-8">
						<div class="header_right_sidebar">
							<div class="login_account">
								<div class="account <?php echo $textClass; ?>">
									<ul>
										<li>
                                            <a href="login-register.php">Login</a>
                                        </li>
                                        <li>
                                            <a href="login-register.php">Reg</a>
                                        </li>
									</ul>
								</div>
								<div class="mini_cat_box wishlist_box">
									<a href="wishlist.php" class="shop_cart_icon wishlist_icon">
										<img src="img/icons/wishlist_icon.png" alt="icons">
										<span class="shop_count <?php echo $textClass; ?>">4</span>
										<!-- <span class="cart_text <?php echo $textClass; ?>">wishlist</span> -->
									</a>
								</div>
								<div class="mini_cat_box">
									<div class="shop_cart_icon shop_trigger shopping_basket header-cart">
										<img src="<?php echo $cartIcon; ?>" alt="icons">
										<span class="shop_count <?php echo $textClass; ?>">3</span>
										<!-- <span class="cart_text <?php echo $textClass; ?>">cart</span> -->
									</div>
								</div>
							</div>
							<div class="glass_toggle_menu">

								<nav class="mainmenu_nav mainmenu__nav <?php echo $textClass; ?>">
									<ul class="main_menu">
                                        <li class="drop">
                                            <a href="index.php">Home</a>
                                            <!-- <ul class="dropdown">
                                                <li>
                                                    <a href="index.php">Home Version 01</a>
                                                </li>
                                                <li>
                                                    <a href="index-2.php">Home Version 02</a>
                                                </li>
                                                <li>
                                                    <a href="index-3.php">Home Version 03</a>
                                                </li>
                                            </ul> -->
                                        </li>
                                        <li class="drop">
                                            <a href="shop-grid.php">Shop</a>
                                            <!-- <ul class="dropdown">
                                                <li>
                                                    <a href="shop-grid.php">Shop Grid</a>
                                                </li>
                                                <li>
                                                    <a href="shop-list.php">Shop List</a>
                                                </li>
                                                <li>
                                                    <a href="single-product.php">Shop Single</a>
                                                </li>
                                            </ul> -->
                                        </li>
                                        <!-- <li class="drop">
                                            <a href="blog-three-column.php">Blog</a>
                                            <ul class="dropdown">
                                                <li>
                                                    <a href="blog-three-column.php">Blog Three Column</a>
                                                </li>
                                                <li>
                                                    <a href="blog-two-column.php">Blog Two Column</a>
                                                </li>
                                                <li>
                                                    <a href="blog-sidebar.php">Blog Sidebar</a>
                                                </li>
                                                <li>
                                                    <a href="blog-details.php">Blog Details</a>
                                                </li>
                                            </ul>
                                        </li> -->
                                        <li>
                                            <a href="about.php">About</a>
                                        </li>
                                        <!-- <li class="drop">
                                            <a href="#">pages</a>
                                            <ul class="dropdown">
                                                <li>
                                                    <a href="cart.php">Cart Page</a>
                                                </li>
                                                <li>
                                                    <a href="compare.php">Compare Page</a>
                                                </li>
                                                <li>
                                                    <a href="wishlist.php">Wishlist Page</a>
                                                </li>
                                                <li>
                                                    <a href="my-account.php">My Account</a>
                                                </li>
                                                <li>
                                                    <a href="checkout.php">Checkout Page</a>
                                                </li>
                                                <li>
                                                    <a href="contact.php">Contact</a>
                                                </li>
                                            </ul>
                                        </li> -->
                                        <li>
                                            <a href="contact.php">Contact</a>
                                        </li>
                                    </ul>
								</nav>

								<div class="hamburger-box button mobile-toggle <?php echo $textClass; ?>">
									<span class="mobile-toggle__icon"></span>
								</div>
							</div>
							<!-- Mobile Menu -->
							<div class="mobile-menu d-block d-lg-none"></div>
							<!-- Mobile Menu -->
						</div>
					</div>
				</div>
				
			</div>
		</header>

		<!-- Mini Cart Wrap Start -->
		<div class="mini-cart-wrap">

			<!-- Mini Cart Top -->
			<div class="mini-cart-top">
				<button class="close-cart">Close Cart
					<i class="icofont icofont-close"></i>
				</button>
			</div>

			<!-- Mini Cart Products -->
			<ul class="mini-cart-products">
				<li>
					<a class="image">
						<img src="img/product/product-1.jpg" alt="Product">
					</a>
					<div class="content">
						<a href="single-product.php" class="title">Simple Silacon Glasses</a>
						<span class="price">Price: ₹59</span>
						<span class="qty">Qty: 01</span>
					</div>
					<button class="remove">
						<i class="fa fa-trash-o"></i>
					</button>
				</li>
				<li>
					<a class="image">
						<img src="img/product/product-2.jpg" alt="Product">
					</a>
					<div class="content">
						<a href="single-product.php" class="title">Simple Easin Glasses</a>
						<span class="price">Price: ₹20</span>
						<span class="qty">Qty: 02</span>
					</div>
					<button class="remove">
						<i class="fa fa-trash-o"></i>
					</button>
				</li>
				<li>
					<a class="image">
						<img src="img/product/product-3.jpg" alt="Product">
					</a>
					<div class="content">
						<a href="single-product.php" class="title">Simple Macrox Glasses</a>
						<span class="price">Price: ₹320</span>
						<span class="qty">Qty: 03</span>
					</div>
					<button class="remove">
						<i class="fa fa-trash-o"></i>
					</button>
				</li>
			</ul>
			<!-- Mini Cart Bottom -->
			<div class="mini-cart-bottom">
				<h4 class="sub-total">Total:
					<span>₹120</span>
				</h4>
				<div class="button">
					<a href="checkout.php">CHECKOUT</a>
				</div>
			</div>

		</div>
		<!-- Mini Cart Wrap End -->

		<!-- Cart Overlay -->
		<div class="body_overlay"></div>

		<!--// Header -->