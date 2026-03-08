<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-warning sidebar sidebar-warning accordion" id="accordionSidebar">

  <!-- Sidebar - Brand -->
  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
    <div class="sidebar-brand-icon rotate-n-15">
    <i class="fa-solid fa-buildings"></i>
    </div>
    <div class="sidebar-brand-text mx-3">Toko Sejati</div>
  </a>

  <!-- Divider -->
  <hr class="sidebar-divider">
  <!-- Heading -->
  <div class="sidebar-heading">
    Administrator
  </div>

  <!-- Nav Item - Dashboard -->
  <li class="nav-item">
    <a class="nav-link" href="<?= base_url('admin_menu/index'); ?>">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Menu Management</span></a>
  </li>
<?php foreach ($admin_menu as $am) : ?>
  <li class="nav-item">
    <a class="nav-link" href="<?= base_url('admin_menu/hapus'); ?>">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Menu Management</span></a>
  </li>
  <?php endforeach; ?>

  

  <!-- Divider -->
  <hr class="sidebar-divider">

  <!-- Heading -->
  <div class="sidebar-heading">
    User
  </div>

  

  <!-- Nav Item - Charts -->
  <li class="nav-item">
    <a class="nav-link" href="charts.html">
      <i class="fas fa-fw fa-chart-area"></i>
      <span>Profil</span></a>
  </li>

  <!-- Nav Item - Tables -->
  <li class="nav-item">
    <a class="nav-link" href="<?= base_url('auth/keluar'); ?>">
      <i class="fas fa-fw fa-table"></i>
      <span>Keluar</span></a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider d-none d-md-block">

  <!-- Heading -->
  <div class="sidebar-heading">
    Website
  </div>

  <!-- Nav Item - Dashboard -->
  <li class="nav-item">
    <a class="nav-link" href="<?= base_url('back-end/'); ?>">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Kunjungi Website</span></a>
  </li>
  <!-- Sidebar Toggler (Sidebar) -->
  <div class="text-center d-none d-md-inline">
    <button class="rounded-circle border-0" id="sidebarToggle"></button>
  </div>

</ul>
<!-- End of Sidebar -->