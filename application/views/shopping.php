<div class="section-padding-100">
    <div class="container-fluid">
        <div>
            <div class="col-12 col-lg-12">
                <div class="cart-title mt-20">
                    <h2>Shopping Cart</h2>
                </div>

                <div>
                    <?php if (isset($this->session->userdata['logged_in'])) { ?>
                        <h5>Hai <?php echo $this->session->userdata['logged_in']['username'];
                            ?>, Dibawah ini adalah keranjang belanja anda : </h5>
                    <?php } ?>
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
                            $total = 0; // Inisialisasi total
                            
                            // PASTIKAN $cart_list ada dan merupakan array
                            if (isset($cart_list) && is_array($cart_list)) {
                                
                                // Mulai loop, dan seluruh baris <tr> harus berada di dalamnya
                                foreach ($cart_list as $cart) {
                                    
                                    // Hitung total di dalam loop
                                    $total = $total + $cart['subtotal'];
                                    
                                    ?>
                                    <tr>
                                        <td width=30>
                                            <img src="<?php echo base_url() . '/assets/img-product/' . $cart['image'] ?>" width="100" height="100">
                                        </td>
                                        <td class="cart_product_desc">
                                            <h5><?php echo substr($cart['name'], 0, 40); ?></h5>
                                        </td>
                                        <td class="price">
                                            <span>Rp. <?php echo number_format($cart['price'], 2, ',', '.'); ?></span>
                                        </td>
                                        <td class="qty">
                                            <span><?php echo $cart['qty']; ?></span>
                                        </td>
                                        <td>
                                            <span>Rp. <?php echo number_format($cart['subtotal'], 2, ',', '.'); ?></span>
                                        </td>
                                        <td>
                                            <a href="<?php echo site_url() . '/Shopping/delete/' . $cart['rowid']; ?>">
                                                <img src="<?php echo base_url() . 'assets/template/img/core-img/delete-1.png' ?>" width='32' height='32'></img>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                } // Tutup loop dengan sintaks yang benar
                            } else {
                                // Tampilkan pesan jika keranjang kosong
                                ?>
                                <tr>
                                    <td colspan="6">Keranjang belanja Anda kosong.</td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <hr><br>
            <div class="col-12 col-lg-8">
                <div class="cart-summary">
                    <h2><u>Cart Total</u></h2>
                    <ul class="summary-table">
                        <li><h5><span>Subtotal :</span> <span>Rp.
                            <?php echo number_format($total, 2, ',', '.'); ?></span></h5></li>
                        <li><h5><span>Pengiriman :</span>
                            <span>Free</span></h5></li>
                        <li><h5><span>Total Bayar :</span> <span>Rp.
                            <?php echo number_format($total, 2, ',', '.'); ?></span></h5></li>
                    </ul>
                    <div class="cart-btn mt-100">
                        <a href="<?php echo site_url() . '/Checkout/' ?>" class="btn amado-btn w-100">Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>