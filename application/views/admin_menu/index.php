

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-4 text-gray-800">Menu Management</h1>

        <?= $this->session->flashdata('pesan'); ?>

          <a href="" class="btn btn-warning" data-toggle="modal" data-target="#tambahmenuModal">> Tambah Menu</a>
          <table class="table">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama Barang</th>
      <th scope="col">Harga</th>
      <th scope="col">URL</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <p hidden><?= $nomor =1; ?></p>
  <tbody>
    
    <?php foreach ($admin_menu as $am) : ?>
    <tr>
      <th scope="row"><?= $nomor++; ?></th>
      <td><?= $am['nama']; ?></td>
      <td><?= $am['harga']; ?></td>
      <td><?= $am['url']; ?></td>
      <td>
        <a class="btn btn-info btn-sm" href="<?= base_url('admin_menu/edit'); ?>">Edit</a>
        <a class="btn btn-danger btn-sm" href="<?= base_url('admin_menu/hapus/') . $am['id']; ?>">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

        </div>
        <!-- /.container-fluid -->

      </div>
      <!-- End of Main Content -->
<!-- tambahmenu Modal-->
<div class="modal fade" id="tambahmenuModal" tabindex="-1" role="dialog" aria-labelledby="tambahmenuModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
  <div class="modal-header">
    <h5 class="modal-title" id="tambahmenuModal">Tambah Menu</h5>
    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true"></span>
    </button>
  </div>
  <form action="<?= base_url('admin_menu/index'); ?>" method="POST">
  <div class="modal-body">
  <div class="form-group mb-3">
  
  <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Barang">
</div>
<div class="form-group mb-3">

  <input type="number" class="form-control" id="harga" name="harga" placeholder="Harga">
</div>
<div class="form-group mb-3">

  <input type="text" class="form-control" id="url" name="url" placeholder="Url">
</div>

  </div>
  <div class="modal-footer">
    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
    <button type="submit" class="btn btn-info btn-sm mb-3">Tambah</button>
  </div>
  </form>
</div>
</div>
</div>

    