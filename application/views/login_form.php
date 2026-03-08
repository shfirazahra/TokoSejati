<div class="cart-table-area section-padding-100">
<div class="container-fluid">
<div class="row">
<div class="col-12 col-lg-8">
<div class="checkout_details_area mt-50
clearfix">
<div class="cart-title">
<h2>Login</h2>
</div>
<? if(isset($message_display)){
echo $message_display;
}
?>
<form action="<?php echo site_url().'/Login/login_proses' ?>"
method="post">
<div class="row">
<div class="col-12 mb-3">
<input type="text" class="form-control"
id="txtuserid" name="txtuserid" value="" placeholder="User Name"
required>
</div>
<div class="col-12 mb-3">
<input type="password" class="form-control"
id="txtpassword" name="txtpassword" placeholder="Password"
value="" required>
</div>


<div class="col-12 mb-3">
<input type="submit" class="btn amado-btn mb-15"
value="Login">
</div>

<div class="col-12">
<a href="<?php echo site_url().'/Login/registrasi'?>">
<label class="custom-control-label"
for="customCheck2">Belum punya akun? Buat akun disini</label>
</a>
</div>
</div>
</form>
</div>
</div>

</div>
</div>
</div>
</div>