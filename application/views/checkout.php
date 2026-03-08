<div class="cart-table-area section-padding-100">
<div class="container-fluid">
<div class="row">
<div class="col-12 col-lg-8">
<div class="checkout_details_area mt-50 clearfix">

<div class="cart-title">
<h2>Checkout</h2>
</div>


<? //print_r($pelanggan); ?>
<form action="<?php echo
site_url().'/Checkout/proses' ?>"
method="post" name="frmcheckout">

<div class="row">
<div class="col-md-12 mb-3">
<label class="custom-control-label"
for="txtnama">Nama Pelanggan</label>
<input type="text" class="form-control"
id="txtnama" name="txtnama" value="<?php echo $pelanggan->nama; ?>"
placeholder="" required readonly>
</div>
<div class="col-6 mb-3">
<label class="custom-control-label"
for="txtemail">Email
</label>

<input type="email" class="form-
control"

id="txtemail" name="txtemail"
placeholder="" value="<?php echo $pelanggan->email; ?>" readonly
required>
</div>
<div class="col-6 mb-3">
<label class="custom-control-label"
for="">Telp
</label>



<input type="text" class="form-
control" id="txttelp" name="txttelp" placeholder="" value="<?php echo

$pelanggan->telp; ?>" readonly required>
</div>
<div class="col-12 mb-3">
<label class="custom-control-label"
for="">Provinsi</label>

<input type="text" class="form-
control" id="txtprovinsi" name="txtprovinsi" placeholder=""

value="<?php echo $pelanggan->provinsi; ?>" required>
</div>
<div class="col-12 mb-3">
<label class="custom-control-label"
for="">Kota/Kab</label>

<input type="text" class="form-
control" id="txtkota" name="txtkota" placeholder="" value="<?php echo

$pelanggan->kota; ?>" required>
</div>

<div class="col-12 mb-3">
<label class="custom-control-label"
for="txtalamat">Alamat Pengiriman</label>

<input type="text" class="form-
control" id="txtalamat" name="txtalamat" placeholder="" value="<?php

echo $pelanggan->alamat; ?>" required>
</div>
<div class="col-6 mb-3">


<label class="custom-control-label"
for="">Kode Pos</label>

<input type="text" class="form-
control" id="txtkodepos" name="txtkodepos" placeholder="" value="<?php

echo $pelanggan->kodepos; ?>">
</div>

</div>

</div>
</div>
<div class="col-12 col-lg-4">
<?php
$total=0;
foreach($cart_list as $cart){
$total=$total+$cart['subtotal'];
}
?>

<div class="cart-summary">
<h5>Cart Total</h5>
<ul class="summary-table">
<li><span>subtotal:</span> <span>Rp.<?php echo
number_format($total,2,',','.'); ?></span></li>


<li><span>delivery:</span>
<span>Free</span></li>
<li><span>total:</span> <span>Rp.<?php echo
number_format($total,2,',','.'); ?></span></li>
</ul>

<div class="payment-method">
<!-- Cash on delivery -->

<div class="custom-control custom-checkbox mr-
sm-2">

<input type="radio" class="form-check-
input" id="rdmetode1" name="rdmetode" value="0">Cash On Delivery

</div>

<div class="custom-control custom-checkbox mr-
sm-2">

<input type="radio" class="form-check-
input" id="rdmetode2" name="rdmetode" value="1" checked>Transfer

</div>
</div>

<div class="cart-btn mt-100">

<input type="submit" class="btn amado-btn w-
100" value="Checkout">

</div>
</div>
</div>
</div>

</form>


</div>
</div>
</div>