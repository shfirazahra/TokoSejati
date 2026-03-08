<!-- Begin Page Content -->
        <div class="container-fluid">

<div class="col-8">

          <!-- Page Heading -->
          <h1 class="h3 mb-4 text-gray-800">Edit Menu</h1>
          <form action="<?= base_url('admin_menu/edit') . $admin_menu['id']; ?>" method="POST">
          <input type="hidden" name="id" id="id" value="<?= $admin_menu['id']; ?>">
  <div class="modal-body">
  <div class="form-group mb-3">
  
  <input type="text" class="form-control" id="nama" name="nama" >
  <input type="hidden" name="nama" id="nama" value="<?= $admin_menu['nama']; ?>">
</div>
<div class="form-group mb-3">

  <input type="number" class="form-control" id="harga" name="harga" >
  <input type="hidden" name="harga" id="harga" value="<?= $admin_menu['harga']; ?>">
</div>
<div class="form-group mb-3">

  <input type="text" class="form-control" id="url" name="url" >
  <input type="hidden" name="url" id="url" value="<?= $admin_menu['url']; ?>">
</div>

  </div>
  <div class="modal-footer">
   
    <button type="submit" class="btn btn-info btn-sm mb-3">Ubah</button>
  </div>
  </form>

  </div>
        </div>
        <!-- /.container-fluid -->

      </div>
      <!-- End of Main Content -->

     