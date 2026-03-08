        <!-- Product Details Area Start -->
        <?php
            $p=$product;    
        ?>
        <div class="single-product-area section-padding-100 clearfix">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-12">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mt-50">
                                <li class="breadcrumb-item"><a href="<?php echo site_url();?>/Home">Home</a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url();?>/Product">Product</a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url();?>/Product/detail/<?php echo $p->kode; ?>"><?php echo $p->merk; ?></a></li>
                            </ol>
                        </nav>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-lg-7">
                        <div class="single_product_thumb">
                            <div id="product_details_slider" class="carousel slide" data-ride="carousel">
                                <ol class="carousel-indicators">
                                    <li class="active" data-target="#product_details_slider" data-slide-to="0" style="background-image: url(<? echo base_url().'/assets/img_product/'.$p->foto; ?>);">
                                    </li>
                                </ol>
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <a class="gallery_img" href="<? echo base_url().'/assets/img_product/'.$p->foto; ?>">
                                            <img class="d-block w-100" src="<? echo base_url().'/assets/img_product/'.$p->foto; ?>" alt="First slide">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-5">
                        <div class="single_product_desc">
                            <!-- Product Meta Data -->
                            <div class="product-meta-data">
                                <div class="line"></div>
                                <p class="product-price">Rp. <?php echo number_format($p->hargajual,2,',','.');?></p>
                                <a href="#">
                                    <h6><?php echo $p->merk; ?></h6>
                                </a>
                                <!-- Ratings & Review -->
                                <div class="ratings-review mb-15 d-flex align-items-center justify-content-between">
                                    <div class="ratings">
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                    </div>
                                    <div class="review">
                                        <a href="#">Write A Review</a>
                                    </div>
                                </div>
                                <!-- Avaiable -->
                                <?php if($p->stok>0){ ?>            
                                <p class="avaibility"><i class="fa fa-circle"></i> In Stock</p>
                            <?php }else {?>
                                <p class="notavaibility"><i class="fa fa-circle"></i> Out of Stock</p>

                            <?php } ?>
                            </div>

                            <div class="short_overview my-5"><p>DESKRIPSI</p>
                                <p><?php echo $p->deskripsi; ?></p>
                            </div>

                            <!-- Add to Cart Form -->
                            <?php 
                            if($p->stok<=0)
                            { $disabled="disabled"; }else{ $disabled="";}
                            ?>
                            <form class="cart clearfix" method="post" action="<?php  echo site_url().'/Shopping/add/'?>">
                                <input type=hidden id='kode' name='kode' value="<?php echo $p->kode; ?>">
                                <div class="cart-btn d-flex mb-50">
                                    <p>Qty</p>
                                    <div class="quantity">
                                        <span class="qty-minus" onclick="var effect = document.getElementById('qty'); var qty = effect.value; if( !isNaN( qty ) &amp;&amp; qty &gt; 1 ) effect.value--;return false;"><i class="fa fa-caret-down" aria-hidden="true"></i></span>
                                        <input type="number" class="qty-text" id="qty" step="1" min="1" max="300" name="qty" value="1">
                                        <span class="qty-plus" onclick="var effect = document.getElementById('qty'); var qty = effect.value; if( !isNaN( qty )) effect.value++;return false;"><i class="fa fa-caret-up" aria-hidden="true"></i></span>
                                    </div>
                                </div>
                                <button type="submit" name="addtocart" value="5" class="btn amado-btn" <?php echo $disabled; ?>>Add to cart</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Product Details Area End -->
    </div>
    <!-- ##### Main Content Wrapper End ##### -->
