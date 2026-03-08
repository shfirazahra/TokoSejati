<!doctype html>
<html lang="zxx">
    
<!-- Mirrored from templates.envytheme.com/vidnext/default/shop.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 06 Dec 2020 15:00:20 GMT -->
<head>
		<!-- Required meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<!-- Bootstrap CSS --> 
		<link rel="stylesheet" href="<?= base_url('front-end/');?>assets/css/bootstrap.min.css">
		<!-- Owl Theme Default CSS --> 
		<link rel="stylesheet" href="<?= base_url('front-end/');?>assets/css/owl.theme.default.min.css">
		<!-- Owl Carousel CSS --> 
		<link rel="stylesheet" href="<?= base_url('front-end/');?>assets/css/owl.carousel.min.css">
		<!-- Owl Magnific CSS --> 
		<link rel="stylesheet" href="<?= base_url('front-end/');?>assets/css/magnific-popup.css">
		<!-- Animate CSS --> 
		<link rel="stylesheet" href="<?= base_url('front-end/');?>assets/css/animate.css">
		<!-- Boxicons CSS --> 
		<link rel="stylesheet" href="<?= base_url('front-end/');?>assets/css/boxicons.min.css"> 
		<!-- Flaticon CSS --> 
		<link rel="stylesheet" href="<?= base_url('front-end/');?>assets/css/flaticon.css">
		<!-- Meanmenu CSS -->
		<link rel="stylesheet" href="<?= base_url('front-end/');?>assets/css/meanmenu.css">
		<!-- Nice Select CSS -->
		<link rel="stylesheet" href="<?= base_url('front-end/');?>assets/css/nice-select.css">
		<!-- Odometer CSS-->
		<link rel="stylesheet" href="<?= base_url('front-end/');?>assets/css/odometer.css">
		<!-- Style CSS -->
		<link rel="stylesheet" href="<?= base_url('front-end/');?>assets/css/style.css">
		<!-- Responsive CSS -->
		<link rel="stylesheet" href="<?= base_url('front-end/');?>assets/css/responsive.css">
		
		<!-- Favicon -->
		<link rel="icon" type="image/png" href="<?= base_url('front-end/');?>assets/img/favicon.png">
		<!-- Title -->
		<title>Toko Sejati | Toko Kosmetik</title>

    </head>

    <body>
		<!-- Start Preloader Area -->
		<div class="loader-wrapper">
			<div class="loader"></div>
			<div class="loader-section section-left"></div>
			<div class="loader-section section-right"></div>
		</div>
		<!-- End Preloader Area -->
		
		<!-- Start Navbar Area -->
		<div class="navbar-area">
			<!-- Menu For Mobile Device -->
			<div class="mobile-nav">
				<a href="index.html" class="logo">
					<img src="<?= base_url('front-end/');?>assets/img/logo.png" alt="Logo">
				</a>
			</div>

			<!-- Menu For Desktop Device -->
			<div class="main-nav">
				<div class="container-fluid">
					<nav class="navbar navbar-expand-md">
						<a class="navbar-brand" href="index.html">
							<img src="<?= base_url('front-end/');?>assets/img/logo.png" width="50" height="50" alt="Logo">
						</a>
						
						<div class="collapse navbar-collapse mean-menu">
							<ul class="navbar-nav m-auto">
								<li class="nav-item">
									<a href="<?= base_url('home/index');?>" class="nav-link">
										Home
									</a>

									
								</li>

								<li class="nav-item">
									<a href="<?= base_url('home/about');?>" class="nav-link">About</a>
								</li>

								<li class="nav-item">
									<a href="<?= base_url('home/make_up');?>" class="nav-link active">
										Make Up
										
									</a>
								</li>

								<li class="nav-item">
									<a href="<?= base_url('home/skincare');?>" class="nav-link">
										Skincare
										</a>
								</li>

								<li class="nav-item">
									<a href="#" class="nav-link">
										Shop
										<i class="bx bx-chevron-down"></i>
									</a>
									<ul class="dropdown-menu">
										<li class="nav-item">
											<a href="<?= base_url('Product');?>" class="nav-link">Produk</a>
										</li>
										<li class="nav-item">
											<a href="<?= base_url('Checkout');?>" class="nav-link">Checkout</a>
										</li>
										<li class="nav-item">
											<a href="<?= base_url('Riwayat');?>" class="nav-link">Riwayat Belanja</a>
										</li>
										
									</ul>
								</li>

								
</ul>
</li>
</li>
							
							<!-- Start Other Option -->
							<div class="others-option">
								<form class="search-form">
									<input class="form-control" name="search" placeholder="SEARCH" type="text">
									<button class="search-button" type="submit">
										<i class="bx bx-search"></i>
									</button>
								</form>	

								 <!-- Cart Menu -->
							 <div class="cart-icon">
									<a href="<?= base_url('Shopping');?>" class="nav-link">
										<i class="flaticon-shopping-cart"></i>
                    			<?php 
                    			if($this->cart->total_items()>0)
                    			{
                        		echo $this->cart->total_items(); 
                    			}else{
                        		echo "0";    
                    				}   
                    			?>

								
							</div>
							<!-- End Other Option -->
						</div>
					</nav>
				</div>
			</div>
		</div>
		<!-- End Navbar Area -->

		<!-- Sidebar Modal -->
        <div class="sidebar-modal">
            <div class="sidebar-modal-inner">
				<div class="sidebar-header">
					<div class="sidebar-logo">
						<img src="<?= base_url('front-end/');?>assets/img/logo.png" alt="Image">
					</div>
					
					<span class="close-btn sidebar-modal-close-btn">
						<i class="bx bx-x"></i>
					</span>
				</div>

                <div class="sidebar-about">
                    <div class="title">
                        <p>VidNext is a high quality video production house. We make a awesome branded videos. It is the analogical of film making, but the images are digitally recorded instead of film stock.</p>
                    </div>
                </div>

                <div class="contact-us">
                    <h2>Contact Us</h2>

                    <ul>
						<li>
							<i class="flaticon-pin"></i>
							6890 Blvd, The Bronx, NY 1058 New York, USA
						</li>

						<li>
							<i class="flaticon-email-1"></i>
							<a href="mailto:hello@vidnext.com">hello@vidnext.com</a>
							<a href="#">Skype: example</a>
						</li>

						<li>
							<i class="flaticon-phone-call"></i>
							<a href="tel:+1-587-785-4578">+1 587 785 4578</a>
							<a href="tel:+1-485-456-0102">+1 485 456 0102</a>
						</li>
					</ul>
				</div>
				
                <div class="sidebar-instagram-feed">
                    <h2>Instagram</h2>

                    <ul>
                        <li>
							<a href="#">
								<img src="<?= base_url('front-end/');?>assets/img/instagram/1.jpg" alt="image">
							</a>
						</li>
                        <li>
							<a href="#">
								<img src="<?= base_url('front-end/');?>assets/img/instagram/2.jpg" alt="image">
							</a>
						</li>
                        <li>
							<a href="#">
								<img src="<?= base_url('front-end/');?>assets/img/instagram/3.jpg" alt="image">
							</a>
						</li>
                        <li>
							<a href="#">
								<img src="<?= base_url('front-end/');?>assets/img/instagram/4.jpg" alt="image">
							</a>
						</li>
                        <li>
							<a href="#">
								<img src="<?= base_url('front-end/');?>assets/img/instagram/5.jpg" alt="image">
							</a>
						</li>
                        <li>
							<a href="#">
								<img src="<?= base_url('front-end/');?>assets/img/instagram/6.jpg" alt="image">
							</a>
						</li>
                    </ul>
                </div>

                <div class="sidebar-follow-us">
					<h2>Sidebar Follow</h2>

					<ul class="social-wrap">
						<li>
							<a href="#" target="_blank">
								<i class="bx bxl-twitter"></i>
							</a>
						</li>
						<li>
							<a href="#" target="_blank">
								<i class="bx bxl-instagram"></i>
							</a>
						</li>
						<li>
							<a href="#" target="_blank">
								<i class="bx bxl-facebook"></i>
							</a>
						</li>
						<li>
							<a href="#" target="_blank">
								<i class="bx bxl-youtube"></i>
							</a>
						</li>
					</ul>
                </div>
            </div>
        </div>
		<!-- End Sidebar Modal -->

		<!-- Start Page Title Area -->
		<div class="page-title-area bg-9">
			<div class="container">
				<div class="page-title-content">
					<h2>Make Up</h2>
					<ul>
						<li>
							<a href="<?= base_url('home/home');?>">
								Home 
							</a>
						</li>
					
						<li class="active">Make Up</li>
					</ul>
				</div>
			</div>
		</div>
		<!-- End Page Title Area -->

		<!-- Start Shop Area -->
		<div class="shop-area pt-100 pb-70">
			<div class="container">
				<div class="row">
					<div class="col-lg-8">
						<div class="shop-grid-wrap">
							<div class="row">
								<div class="col-12">
									<div class="woocommerce-topbar">
										<div class="row align-items-center">
											<div class="col-lg-8 col-md-7 col-sm-6">
												<div class="woocommerce-result-count">
													<p>Showing 1-8 of 14 results</p>
												</div>
											</div>
					
											<div class="col-lg-4 col-md-5 col-sm-6">
												<div class="woocommerce-topbar-ordering">
													<select>
														<option value="1">Default sorting</option>
														<option value="2">Antiseptics</option>
														<option value="0">Medical Gloves</option>
														<option value="3">Drugs</option>
														<option value="4">Aspirin</option>
														<option value="5">Hand Sanitizer</option>
													</select>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="col-lg-4 col-sm-6">
									<div class="single-shop">
										<div class="shop-img">
											<img src="<?= base_url('front-end/');?>assets/img/shop/11.png" alt="Image">
			
											<a href="<?= base_url('Product');?>" class="default-btn">
												<i class="flaticon-shopping-cart"></i>
												Add To Cart
											</a>
										</div>
										
										<h3>
											<a href="product-details.html">Pixy Lip Cream</a>
										</h3>
										<span>Rp 16.400</span>
									</div>
								</div>
			
								<div class="col-lg-4 col-sm-6">
									<div class="single-shop">
										<div class="shop-img">
											<img src="<?= base_url('front-end/');?>assets/img/shop/12.png" alt="Image">
			
											<a href="<?= base_url('Product');?>" class="default-btn">
												<i class="flaticon-shopping-cart"></i>
												Add To Cart
											</a>
										</div>
			
										<h3>
											<a href="product-details.html">Pixy Matte In Love</a>
										</h3>
										<span>Rp 35.000</span>
									</div>
								</div>
			
								<div class="col-lg-4 col-sm-6">
									<div class="single-shop">
										<div class="shop-img">
											<img src="<?= base_url('front-end/');?>assets/img/shop/13.png" alt="Image">
			
											<a href="<?= base_url('Product');?>" class="default-btn">
												<i class="flaticon-shopping-cart"></i>
												Add To Cart
											</a>
										</div>
			
										<h3>
											<a href="product-details.html">Pixy Volume & Curl Mascara</a>
										</h3>
										<span>Rp 32.000</span>
									</div>
								</div>
			
								<div class="col-lg-4 col-sm-6">
									<div class="single-shop">
										<div class="shop-img">
											<img src="<?= base_url('front-end/');?>assets/img/shop/14.jpg" width="170" height="170"alt="Image">
											
											<a href="<?= base_url('Product');?>" class="default-btn">
												<i class="flaticon-shopping-cart"></i>
												Add To Cart
											</a>
										</div>
			
										<h3>
											<a href="product-details.html">Wardah Colorfit Velvet Matte Lip</a>
										</h3>
										<span>Rp 26.000</span>
									</div>
								</div>
	
								<div class="col-lg-4 col-sm-6">
									<div class="single-shop">
										<div class="shop-img">
											<img src="<?= base_url('front-end/');?>assets/img/shop/15.jpg" width="170" height="170" alt="Image">
											
											<a href="<?= base_url('Product');?>" class="default-btn">
												<i class="flaticon-shopping-cart"></i>
												Add To Cart
											</a>
										</div>
			
										<h3>
											<a href="product-details.html">Wardah Instaperfect Hypergetic Precise Black Liner</a>
										</h3>
										<span>Rp 88.000</span>
									</div>
								</div>
	
								<div class="col-lg-4 col-sm-6">
									<div class="single-shop">
										<div class="shop-img">
											<img src="<?= base_url('front-end/');?>assets/img/shop/16.jpg" width="1000" height="1000" alt="Image">
											
											<a href="<?= base_url('Product');?>" class="default-btn">
												<i class="flaticon-shopping-cart"></i>
												Add To Cart
											</a>
										</div>
			
										<h3>
											<a href="product-details.html">Make Over Powerstay Ultra Glow Highlighter</a>
										</h3>
										<span>Rp 125.000</span>
									</div>
								</div>
	
								<div class="col-lg-4 col-sm-6">
									<div class="single-shop">
										<div class="shop-img">
											<img src="<?= base_url('front-end/');?>assets/img/shop/17.png"  alt="Image">
											
											<a href="<?= base_url('Product');?>" class="default-btn">
												<i class="flaticon-shopping-cart"></i>
												Add To Cart
											</a>
										</div>
			
										<h3>
											<a href="product-details.html">Pixy Twin Blush</a>
										</h3>
										<span>Rp 72.000</span>
									</div>
								</div>
	
								<div class="col-lg-4 col-sm-6">
									<div class="single-shop">
										<div class="shop-img">
											<img src="<?= base_url('front-end/');?>assets/img/shop/18.png" alt="Image">
											
											<a href="<?= base_url('Product');?>" class="default-btn">
												<i class="flaticon-shopping-cart"></i>
												Add To Cart
											</a>
										</div>
			
										<h3>
											<a href="product-details.html">Pixy 3-shades eyeshadow</a>
										</h3>
										<span>Rp 56.000</span>
									</div>
								</div>
	
								<div class="col-lg-4 col-sm-6 offset-sm-3 offset-lg-0">
									<div class="single-shop">
										<div class="shop-img">
											<img src="<?= base_url('front-end/');?>assets/img/shop/19.jpg" alt="Image">
											
											<a href="<?= base_url('Product');?>" class="default-btn">
												<i class="flaticon-shopping-cart"></i>
												Add To Cart
											</a>
										</div>
			
										<h3>
											<a href="product-details.html">Make Over Ultra Cover Liquid Matte Foundation</a>
										</h3>
										<span>Rp 32.0000</span>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-4">
						<div class="blog-details-sidebar-wrap">
							<div class="search-wrap sidebar-widget">
								<form class="search-form">
									<input class="form-control" name="search" placeholder="SEARCH" type="text">
									<button class="search-button" type="submit">
										<i class="bx bx-search"></i>
									</button>
								</form>	
							</div>

							<div class="categories-wrap sidebar-widget">
								<h3>Categories</h3>

								<ul>
									<li>
										<a href="<?= base_url('front-end/');?>assets/img/blog-details/20.png" width="200" height="200" alt="Image">Face Powder</a>
									</li>
									<li>
										<a href="#">Lipstick</a>
									</li>
									<li>
										<a href="#">Foundation</a>
									</li>
									<li>
										<a href="#">Eyeshadow</a>
									</li>
									<li>
										<a href="#">Mascara</a>
									</li>
									<li>
										<a href="#">Blush On</a>
									</li>
									<li>
										<a href="#">Highlighter</a>
									</li>
									<li>
										<a href="#">Eye Liner</a>
									</li>
								</ul>
							</div>

							<div class="popular-post-wrap sidebar-widget">
								<h3>Popular Make Up</h3>
								
								<ul>
									<li>
										<a href="#">
											<img src="<?= base_url('front-end/');?>assets/img/blog-details/20.png" width="200" height="200" alt="Image">
											<h3>Pixy UVW TWC Perfect Last</h3>
											<span>Rp 32.000</span>	
										</a>
									</li>

									<li>
										<a href="#">
											<img src="<?= base_url('front-end/');?>assets/img/blog-details/14.jpg" width="200" height="200" alt="Image">
											<h3>Wardah Colorfit Velvet Matte Lip</h3>
											<span>Rp 32.000</span>	
										</a>
									</li>

									<li>
										<a href="#">
											<img src="<?= base_url('front-end/');?>assets/img/blog-details/18.png" width="200" height="200" alt="Image">
											<h3>Pixy 3-Shades Eyeshadow</h3>
											<span>Rp 56.000</span>		
										</a>
									</li>
								</ul>
							</div>

							<div class="tags-wrap sidebar-widget">
								<h3>Tags</h3>

								<ul>
									<li>
										<a href="#">Face Powder</a>
									</li>
									<li>
										<a href="#">Lipstick</a>
									</li>
									<li>
										<a href="#">Foundation</a>
									</li>
									<li>
										<a href="#">Eyeshadow</a>
									</li>
									<li>
										<a href="#">Mascara</a>
									</li>
									<li>
										<a href="#">Eyeliner</a>
									</li>
									<li>
										<a href="#">Blush On</a>
									</li>
									<li>
										<a href="#">Highlighter</a>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- End Shop Area -->
		
		
 <!-- Begin Page Content -->
 <div class="container-fluid">





		
		<!-- Start Go Top Area -->
		<div class="go-top">
			<i class='bx bx-chevrons-up'></i>
			<i class='bx bx-chevrons-up'></i>
		</div>
		<!-- End Go Top Area -->
		

        <!-- Jquery-3.5.1.Slim.Min.JS -->
        <script src="<?= base_url('front-end/');?>assets/js/jquery-3.5.1.slim.min.js"></script>
        <!-- Popper JS -->
        <script src="<?= base_url('front-end/');?>assets/js/popper.min.js"></script>
        <!-- Bootstrap JS -->
        <script src="<?= base_url('front-end/');?>assets/js/bootstrap.min.js"></script>
        <!-- Meanmenu JS -->
		<script src="<?= base_url('front-end/');?>assets/js/jquery.meanmenu.js"></script>
        <!-- Wow JS -->
        <script src="<?= base_url('front-end/');?>assets/js/wow.min.js"></script>
        <!-- Owl Carousel JS -->
		<script src="<?= base_url('front-end/');?>assets/js/owl.carousel.js"></script>
		<!-- Carousel Thumbs JS -->
		<script src="<?= base_url('front-end/');?>assets/js/carousel-thumbs.js"></script>
        <!-- Owl Magnific JS -->
		<script src="<?= base_url('front-end/');?>assets/js/jquery.magnific-popup.min.js"></script>
        <!-- Nice Select JS -->
		<script src="<?= base_url('front-end/');?>assets/js/jquery.nice-select.min.js"></script>
		<!-- Parallax JS --> 
		<script src="<?= base_url('front-end/');?>assets/js/parallax.min.js"></script>
		<!-- Mixitup JS --> 
		<script src="<?= base_url('front-end/');?>assets/js/jquery.mixitup.min.js"></script>
		<!-- Appear JS --> 
        <script src="<?= base_url('front-end/');?>assets/js/jquery.appear.js"></script>
		<!-- Odometer JS --> 
		<script src="<?= base_url('front-end/');?>assets/js/odometer.min.js"></script>
		<!-- Form Validator JS -->
		<script src="<?= base_url('front-end/');?>assets/js/form-validator.min.js"></script>
		<!-- Contact JS -->
		<script src="<?= base_url('front-end/');?>assets/js/contact-form-script.js"></script>
		<!-- Ajaxchimp JS -->
		<script src="<?= base_url('front-end/');?>assets/js/jquery.ajaxchimp.min.js"></script>
        <!-- Custom JS -->
		<script src="<?= base_url('front-end/');?>assets/js/custom.js"></script>
    </body>

</html>