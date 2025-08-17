<?php
// templates/sidebar_admin.php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Sidebar -->
<div class="bg-dark border-end" id="sidebar-wrapper">
    <div class="sidebar-heading border-bottom bg-dark text-white" style="font-family: 'Bebas Neue', sans-serif; font-size: 1.5rem;">
        <i class="fas fa-shield-halved me-2"></i>Admin Panel
    </div>
    <div class="list-group list-group-flush">
        <a href="index.php" class="list-group-item list-group-item-action list-group-item-dark p-3 <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt fa-fw me-2"></i>Dashboard
        </a>
        <a href="reservasi.php" class="list-group-item list-group-item-action list-group-item-dark p-3 <?php echo ($current_page == 'reservasi.php') ? 'active' : ''; ?>">
            <i class="fas fa-calendar-check fa-fw me-2"></i>Kelola Reservasi
        </a>
        <a href="jadwal.php" class="list-group-item list-group-item-action list-group-item-dark p-3 <?php echo ($current_page == 'jadwal.php') ? 'active' : ''; ?>">
            <i class="fas fa-calendar-alt fa-fw me-2"></i>Kelola Jadwal
        </a>
        <a href="pengguna.php" class="list-group-item list-group-item-action list-group-item-dark p-3 <?php echo ($current_page == 'pengguna.php') ? 'active' : ''; ?>">
            <i class="fas fa-users fa-fw me-2"></i>Kelola Pengguna
        </a>
        <a href="berita.php" class="list-group-item list-group-item-action list-group-item-dark p-3 <?php echo ($current_page == 'berita.php') ? 'active' : ''; ?>">
            <i class="fas fa-newspaper fa-fw me-2"></i>Kelola Berita
        </a>
        <a href="galeri.php" class="list-group-item list-group-item-action list-group-item-dark p-3 <?php echo ($current_page == 'galeri.php') ? 'active' : ''; ?>">
            <i class="fas fa-images fa-fw me-2"></i>Kelola Galeri
        </a>
        <a href="keuangan.php" class="list-group-item list-group-item-action list-group-item-dark p-3 <?php echo ($current_page == 'keuangan.php') ? 'active' : ''; ?>">
            <i class="fas fa-wallet fa-fw me-2"></i>Kelola Keuangan
        </a>
    </div>
</div>

<!-- Page Content Wrapper -->
<div id="page-content-wrapper">
    <!-- Top navigation-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom">
        <div class="container-fluid">
            <button class="btn btn-warning" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <div class="dropdown ms-auto">
                <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="../assets/img/profile/<?php echo htmlspecialchars($_SESSION['user_foto']); ?>" alt="" width="32" height="32" class="rounded-circle me-2">
                    <strong><?php echo htmlspecialchars($_SESSION['user_nama']); ?></strong>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end text-small shadow">
                    <li><a class="dropdown-item" href="profil.php">Profil</a></li>
                    <li><a class="dropdown-item" href="../index.php" target="_blank">Lihat Website</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="../logout.php">Sign out</a></li>
                </ul>
            </div>
        </div>
    </nav>
