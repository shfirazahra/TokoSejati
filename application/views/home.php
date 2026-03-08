        <!-- Product Catagories Area Start -->

        <div class="products-catagories-area clearfix">
            <div class="amado-pro-catagory clearfix">
                <?php
                foreach($product as $p){
                ?>
                <!-- Single Catagory -->
                <div class="single-products-catagory clearfix">
                    <a href="<?php echo site_url().'/Product/detail/'.$p->kode; ?>">
                        <img src="<?php echo base_url().'/assets/img_product/'.$p->foto; ?>" alt="">
                        <!-- Hover Content -->
                        <div class="hover-content">
                            <div class="line"></div>
                            <p>Harga <?php echo number_format($p->hargajual,2,',','.'); ?></p>
                            <h4><?php echo $p->merk; ?></h4>
                        </div>
                    </a>
                </div>
            <?php 
                } 
            ?>



            </div>
        </div>
        <!-- Product Catagories Area End -->
    </div>
    <!-- ##### Main Content Wrapper End ##### -->
