<?php
require_once '../config/init.php';
require_once '../functions.php';

// Cek apakah user adalah admin
check_admin();

// Ambil data statistik khusus untuk halaman ini
$stats = get_admin_stats();
$chart_data = get_monthly_reservation_data();
?>
<?php require_once '../templates/header_admin.php'; // 1. Memulai HTML dan membuka <div id="wrapper"> ?>
<?php require_once '../templates/sidebar_admin.php'; // 2. Memuat sidebar dan navbar atas, lalu membuka <div id="page-content-wrapper"> ?>

<!-- 3. Konten utama halaman dimulai di sini -->
<div class="container-fluid px-4 py-4">
    <h1 class="mt-4">Dashboard</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Ringkasan Sistem</li>
    </ol>

    <!-- Stat Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-primary text-white h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-75 small">Total Pengguna</div>
                        <div class="fs-4 fw-bold"><?php echo $stats['total_users']; ?></div>
                    </div>
                    <i class="fas fa-users fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-warning text-white h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-75 small">Reservasi Pending</div>
                        <div class="fs-4 fw-bold"><?php echo $stats['pending_reservations']; ?></div>
                    </div>
                    <i class="fas fa-hourglass-start fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-success text-white h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-75 small">Pemasukan Bulan Ini</div>
                        <div class="fs-4 fw-bold">Rp <?php echo number_format($stats['monthly_income'], 0, ',', '.'); ?></div>
                    </div>
                    <i class="fas fa-wallet fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-danger text-white h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-75 small">Jadwal Aktif</div>
                        <div class="fs-4 fw-bold"><?php echo $stats['active_schedules']; ?></div>
                    </div>
                    <i class="fas fa-calendar-alt fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-chart-bar me-1"></i>Grafik Reservasi (6 Bulan Terakhir)</div>
                <div class="card-body"><canvas id="reservationChart" width="100%" height="40"></canvas></div>
            </div>
        </div>
    </div>
</div>
<!-- Konten utama berakhir di sini -->

</div> <!-- 4. Menutup #page-content-wrapper dari sidebar_admin.php -->
</div> <!-- 5. Menutup #wrapper dari header_admin.php -->

<!-- JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Sidebar toggle script
    window.addEventListener('DOMContentLoaded', event => {
        const sidebarToggle = document.body.querySelector('#sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', event => {
                event.preventDefault();
                document.body.querySelector('#wrapper').classList.toggle('sidebar-toggled');
            });
        }
    });

    // Chart.js
    const ctx = document.getElementById('reservationChart').getContext('2d');
    const reservationChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($chart_data['labels']); ?>,
            datasets: [{
                label: 'Jumlah Reservasi',
                data: <?php echo json_encode($chart_data['values']); ?>,
                backgroundColor: 'rgba(255, 193, 7, 0.5)',
                borderColor: 'rgba(255, 193, 7, 1)',
                borderWidth: 1
            }]
        },
        options: { scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
    });
</script>
</body>
</html>
