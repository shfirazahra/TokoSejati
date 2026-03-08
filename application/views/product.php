<div class="row">

        <?php
        // Memulai loop untuk menampilkan setiap produk
        if (isset($product) && is_array($product)) {
            foreach($product as $p){
        ?>
            <div class="col-12 col-sm-6 col-md-3 col-lg-3"> 
            
                <a href="<?php echo site_url('Product/detail/'.$p->kode); ?>">
                    
                    <div class="single-product-wrapper">
                        
                        <div class="product-img">
                            <img src="<?php echo base_url('assets/img-product/'.$p->foto);?>" alt="<?php echo $p->merk; ?>">
                            <img class="hover-img" src="<?php echo base_url('assets/img-product/'.$p->foto);?>" alt="<?php echo $p->merk; ?>">
                        </div>

                        <div class="product-description d-flex align-items-center justify-content-between">
                            <div class="product-meta-data">
                                <div class="line"></div>
                                <p class="product-price">Rp. <?php echo number_format($p->hargajual,2,',','.')?></p>
                                
                                <h6><?php echo $p->merk; ?></h6>
                                
                            </div>
                            <div class="ratings-cart text-right">
                            </div>
                        </div>

                    </div>
                </a> 
            </div>
            
        <?php 
            } // Tutup foreach $product
        } else {
            // Tampilkan pesan jika tidak ada produk
            echo '<div class="col-12"><p>Tidak ada produk yang tersedia saat ini.</p></div>';
        }
        ?>

        </div>
        

