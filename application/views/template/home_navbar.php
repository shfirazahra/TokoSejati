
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
									<a href="<?= base_url('Product');?>" class="nav-link">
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

								<li class="nav-item">
									<a href="<?= base_url('Login');?>" class="nav-link">
										Login
										<i class="bx bx-chevron-down"></i>
									</a>
									<ul class="dropdown-menu">
										<li class="nav-item">
										<a href="<?= base_url('Login');?>" class="nav-link">
										Login
										<li><a href="<?php echo site_url().'/Customer/profile'; ?>">Profile</a></li>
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