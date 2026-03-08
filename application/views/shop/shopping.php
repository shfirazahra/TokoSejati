<?php 
//print_r($cart_list);
//exit();
?>
        <div class="section-padding-100">
            <div class="container-fluid">
                <div>
                    <div class="col-12 col-lg-12">
                        <div class="cart-title mt-20">
                            <h2>Shopping Cart</h2>
                        </div>

                        <div>
                            <table class="table table-responsive">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Merk</th>
                                        <th>Harga</th>
                                        <th>Qty</th>
                                        <th>Bayar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php  
                                    $total=0;
                                    foreach ($cart_list as $cart) { 
                                        $total=$total+$cart['subtotal'];
                                        ?>
                                    <tr>
                                        <td width=30>
                                          <img src="<?php echo base_url().'/assets/img_product/'.$cart['image'] ?>" width="100" height="100">                                      
                                        </td>
                                        <td class="cart_product_desc">
                                            <h5><?php echo substr($cart['name'],0,40); ?></h5>
                                        </td>
                                        <td class="price">
                                            <span>Rp. <?php echo number_format($cart['price'],2,',','.'); ?></span>
                                        </td>
                                        <td class="qty">
                                            <span><?php echo $cart['qty']; ?></span>
                                        </td>
                                        <td>
                                            <span>Rp. <?php echo number_format($cart['subtotal'],2,',','.'); ?></span>
                                        </td>
                                        <td>
                                            <a href="<?php echo site_url().'/Shopping/delete/'.$cart['rowid']; ?>">
                                            <img src="<?php echo base_url().'assets/template/img/core-img/delete-1.png'?>" width='32' height='32'></img>
                                            </a>
                                        </td>
                                    </tr>
                                <? } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <hr><br>
                    <div class="col-12 col-lg-8">
                        <div class="cart-summary">
                            <h2>Cart Total</h2>
                            <ul class="summary-table">
                                <li><span>Subtotal :</span> <span>Rp. <?php echo number_format($total,2,',','.'); ?></span></li>
                                <li><span>Pengiriman :</span> <span>Free</span></li>
                                <li><span>Total Bayar :</span> <span>Rp. <?php echo number_format($total,2,',','.'); ?></span></li>
                            </ul>
                            <div class="cart-btn mt-100">
                                <a href="#" class="btn amado-btn w-100">Checkout</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ##### Main Content Wrapper End ##### -->
