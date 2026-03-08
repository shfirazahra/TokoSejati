<div class="cart-table-area section-padding-100">
<div class="container-fluid">
<div class="row">
<div class="col-12 col-lg-8">
<div class="checkout_details_area mt-50
clearfix">


<div class="cart-title">
<h2>Registrasi</h2>
<?php
if(isset($message)){
echo "<font
color=red>".$message."</font>";
}
?>
</div>
<form action="<?php echo
site_url().'/Login/registrasi_proses' ?>"
method="post">
<div class="col-md-12 mb-3">
    <label for="txtuserid">Username</label> 
    <input type="text" class="form-control" id="txtnama" name="txtuserid" value="" placeholder="" required>
</div>
<div class="col-12 mb-3">
    <label for="txtemail">Email</label>
    <input type="email" class="form-control" id="txtemail" name="txtemail" placeholder="" value="" required>
</div>
<div class="col-12 mb-3">
    <label for="txtpassword">Password</label>
    <input type="password" class="form-control" id="txtpassword" name="txtpassword" placeholder="" value="" required>
</div>
<div class="col-12 mb-3">
    <label for="txtkonfirmasi">Konfirmasi Password</label>
    <input type="password" class="form-control" id="txtkonfirmasi" name="txtkonfirmasi" placeholder="" value="" required>
</div>
<div class="col-6 mb-3">
<input type="submit" class="btn amado-btn w-100"
value="Simpan">
</div>

</div>

</div>
</div>

</div>


</form>

</div>
</div>
</div>