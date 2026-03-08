<!doctype html>
<html lang="zxx">
    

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
					<h5>Toko Sejati</h5>
					<!-- <img src="<?= base_url('front-end/');?>assets/img/logo.png" alt="Logo"> -->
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
									<a href="<?= base_url('home/index');?>" class="nav-link active">
										Home
								
									</a>

									
								</li>

								<li class="nav-item">
									<a href="<?= base_url('home/about');?>" class="nav-link">About</a>
								</li>

								<li class="nav-item">
									<a href="<?= base_url('home/make_up');?>" class="nav-link">
										Make Up
										
									</a>

								</li>

								<li class="nav-item">
									<a href="<?= base_url('home/Skincare');?>" class="nav-link">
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

								
							<!-- End Other Option -->
						</div>
					</nav>
				</div>
			</div>
		</div>
								
		<!-- End Navbar Area -->
		<!DOCTYPE html>
<html lang="en">


<head>
<meta charset="UTF-8">
<meta name="description" content="">
<meta http-equiv="X-UA-Compatible" content="IE=edge">

<meta name="viewport" content="width=device-width, initial-
scale=1, shrink-to-fit=no">

<!-- The above 4 meta tags *must* come first in the head;
any other head content must come *after* these tags -->

<!-- Title -->
<title>Toko Sejati</title>

<?php if (!isset($this->session->userdata['logged_in'])) { ?>
<li><a href="<?php echo site_url().'/Login';
?>">Login</a></li>
<?php }else{ ?>
<li><a href="<?php echo
site_url().'/Customer/profile'; ?>">Profile</a></li>

<li><a href="<?php echo
site_url().'/Riwayat'; ?>">Riwayat</a></li>
<li><a href="<?php echo
site_url().'/Login/logout'; ?>">Logout</a></li>

<?php } ?>

<!-- Favicon -->
<link rel="icon" href="<?php echo
base_url().'/assets/template/'; ?>img/core-img/logosmart.png">

<!-- Core Style CSS -->
<link rel="stylesheet" href="<?= base_url('');?>assets/template/css/core-style.css">
<link rel="stylesheet" href="<?php echo
base_url().'/assets/template/'; ?>style.css">

</head>

<?php
if (isset($this->session->userdata['logged_in'])) {
$iduser = ($this->session->userdata['logged_in']['userid']);
$username = ($this->session->userdata['logged_in']['username']);


$email = ($this->session->userdata['logged_in']['email']);

} else {
//header("location: ".base_url()."index.php");
}
?>

<body>

<!-- Search Wrapper Area Start -->
<div class="search-wrapper section-padding-100">
<div class="search-close">
<i class="fa fa-close" aria-hidden="true"></i>
</div>
<div class="container">
<div class="row">
<div class="col-12">
<div class="search-content">
<form action="#" method="get">
<input type="search" name="search"
id="search" placeholder="Type your keyword...">
<button type="submit"><img

src="<?php echo base_url().'/assets/template/'; ?>img/core-
img/search.png" alt=""></button>

</form>
</div>


</div>
</div>
</div>
</div>
<!-- Search Wrapper Area End -->

<!-- ##### Main Content Wrapper Start ##### -->
<div class="main-content-wrapper d-flex clearfix">









</header>
<!-- Header Area End -->