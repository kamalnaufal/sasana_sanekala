<?php
// functions.php

// Mengincludekan file koneksi database agar bisa digunakan di semua fungsi
require_once __DIR__ . '/config/db.php';

/**
 * Fungsi untuk mendaftarkan pengguna baru.
 *
 * @param array $data Data dari form registrasi ($_POST)
 * @return array Hasil proses registrasi (status dan pesan)
 */
function register_user($data) {
    global $conn; // Mengambil variabel koneksi dari file db.php

    // 1. Ambil dan bersihkan data dari form
    $nama_lengkap = htmlspecialchars(trim($data['nama_lengkap']));
    $email = htmlspecialchars(trim($data['email']));
    $password = trim($data['password']);
    $konfirmasi_password = trim($data['konfirmasi_password']);

    // 2. Validasi dasar
    if (empty($nama_lengkap) || empty($email) || empty($password)) {
        return ['status' => 'error', 'message' => 'Semua kolom wajib diisi.'];
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['status' => 'error', 'message' => 'Format email tidak valid.'];
    }
    if (strlen($password) < 6) {
        return ['status' => 'error', 'message' => 'Password minimal harus 6 karakter.'];
    }
    if ($password !== $konfirmasi_password) {
        return ['status' => 'error', 'message' => 'Konfirmasi password tidak cocok.'];
    }

    // 3. Cek apakah email sudah terdaftar
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        return ['status' => 'error', 'message' => 'Email sudah terdaftar. Silakan gunakan email lain.'];
    }
    $stmt->close();

    // 4. Hash password untuk keamanan
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // 5. Masukkan data pengguna baru ke database
    $stmt = $conn->prepare("INSERT INTO users (nama_lengkap, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama_lengkap, $email, $hashed_password);
    if ($stmt->execute()) {
        $stmt->close();
        return ['status' => 'success', 'message' => 'Registrasi berhasil! Silakan login.'];
    } else {
        $stmt->close();
        return ['status' => 'error', 'message' => 'Terjadi kesalahan. Gagal mendaftar. Error: ' . $conn->error];
    }
}

/**
 * Fungsi untuk memproses login pengguna.
 *
 * @param array $data Data dari form login ($_POST)
 * @return bool True jika login berhasil, false jika gagal.
 */
function login_user($data) {
    global $conn;
    $email = htmlspecialchars(trim($data['email']));
    $password = trim($data['password']);
    if (empty($email) || empty($password)) {
        return false;
    }
    $stmt = $conn->prepare("SELECT id, nama_lengkap, email, password, role, foto_profil FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nama'] = $user['nama_lengkap'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_foto'] = $user['foto_profil'];
            $_SESSION['logged_in'] = true;
            $stmt->close();
            return true;
        }
    }
    $stmt->close();
    return false;
}

/**
 * Fungsi untuk memeriksa apakah pengguna sudah login.
 * Jika belum, akan diarahkan ke halaman login.
 */
function check_login() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header("Location: ../login.php");
        exit;
    }
}

/**
 * Fungsi untuk mengambil semua jadwal yang aktif dan mengelompokkannya per hari.
 *
 * @return array Jadwal yang sudah dikelompokkan.
 */
function get_jadwal_grouped() {
    global $conn;
    $jadwal_grouped = ['Senin' => [], 'Selasa' => [], 'Rabu' => [], 'Kamis' => [], 'Jumat' => [], 'Sabtu' => [], 'Minggu' => []];
    $query = "SELECT * FROM jadwal WHERE status = 'Aktif' ORDER BY jam_mulai ASC";
    $result = $conn->query($query);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $jadwal_grouped[$row['hari']][] = $row;
        }
    }
    return $jadwal_grouped;
}

/**
 * Fungsi untuk membuat reservasi baru.
 *
 * @param int $id_user ID pengguna yang melakukan reservasi.
 * @param int $id_jadwal ID jadwal yang dipesan.
 * @param string $tanggal Tanggal reservasi.
 * @return array Hasil proses (status dan pesan).
 */
function create_reservasi($id_user, $id_jadwal, $tanggal) {
    global $conn;
    if (empty($id_user) || empty($id_jadwal) || empty($tanggal)) {
        return ['status' => 'error', 'message' => 'Data tidak lengkap.'];
    }
    $stmt_check = $conn->prepare("SELECT id FROM reservasi WHERE id_user = ? AND id_jadwal = ? AND tanggal_reservasi = ?");
    $stmt_check->bind_param("iis", $id_user, $id_jadwal, $tanggal);
    $stmt_check->execute();
    $stmt_check->store_result();
    if ($stmt_check->num_rows > 0) {
        $stmt_check->close();
        return ['status' => 'error', 'message' => 'Anda sudah melakukan reservasi untuk jadwal ini di tanggal tersebut.'];
    }
    $stmt_check->close();
    $stmt = $conn->prepare("INSERT INTO reservasi (id_user, id_jadwal, tanggal_reservasi) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $id_user, $id_jadwal, $tanggal);
    if ($stmt->execute()) {
        $stmt->close();
        return ['status' => 'success', 'message' => 'Reservasi berhasil dibuat! Menunggu konfirmasi dari admin.'];
    } else {
        $stmt->close();
        return ['status' => 'error', 'message' => 'Gagal membuat reservasi. Terjadi kesalahan server.'];
    }
}

/**
 * Fungsi untuk mengambil riwayat reservasi seorang pengguna.
 *
 * @param int $id_user ID pengguna.
 * @return array Daftar riwayat reservasi.
 */
function get_user_reservations($id_user) {
    global $conn;
    $reservations = [];
    $query = "SELECT r.id, r.tanggal_reservasi, r.status_reservasi, j.nama_latihan, j.hari, j.jam_mulai, j.jam_selesai, j.instruktur FROM reservasi r JOIN jadwal j ON r.id_jadwal = j.id WHERE r.id_user = ? ORDER BY r.tanggal_reservasi DESC, r.created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $reservations[] = $row;
        }
    }
    $stmt->close();
    return $reservations;
}

/**
 * Fungsi untuk memperbarui profil pengguna (nama dan email).
 *
 * @param int $id_user ID pengguna.
 * @param array $data Data dari form.
 * @return array Hasil proses (status dan pesan).
 */
function update_profile($id_user, $data) {
    global $conn;
    $nama_lengkap = htmlspecialchars(trim($data['nama_lengkap']));
    $email = htmlspecialchars(trim($data['email']));
    if (empty($nama_lengkap) || empty($email)) {
        return ['status' => 'error', 'message' => 'Nama dan Email tidak boleh kosong.'];
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['status' => 'error', 'message' => 'Format email tidak valid.'];
    }
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->bind_param("si", $email, $id_user);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        return ['status' => 'error', 'message' => 'Email sudah digunakan oleh akun lain.'];
    }
    $stmt->close();
    $stmt = $conn->prepare("UPDATE users SET nama_lengkap = ?, email = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nama_lengkap, $email, $id_user);
    if ($stmt->execute()) {
        $_SESSION['user_nama'] = $nama_lengkap;
        $_SESSION['user_email'] = $email;
        $stmt->close();
        return ['status' => 'success', 'message' => 'Profil berhasil diperbarui.'];
    } else {
        $stmt->close();
        return ['status' => 'error', 'message' => 'Gagal memperbarui profil.'];
    }
}

/**
 * Fungsi untuk memperbarui password pengguna.
 *
 * @param int $id_user ID pengguna.
 * @param array $data Data dari form password.
 * @return array Hasil proses (status dan pesan).
 */
function update_password($id_user, $data) {
    global $conn;
    $password_lama = trim($data['password_lama']);
    $password_baru = trim($data['password_baru']);
    $konfirmasi_password = trim($data['konfirmasi_password']);
    if (empty($password_lama) || empty($password_baru) || empty($konfirmasi_password)) {
        return ['status' => 'error', 'message' => 'Semua kolom password wajib diisi.'];
    }
    if (strlen($password_baru) < 6) {
        return ['status' => 'error', 'message' => 'Password baru minimal harus 6 karakter.'];
    }
    if ($password_baru !== $konfirmasi_password) {
        return ['status' => 'error', 'message' => 'Konfirmasi password baru tidak cocok.'];
    }
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!password_verify($password_lama, $result['password'])) {
        return ['status' => 'error', 'message' => 'Password lama salah.'];
    }
    $hashed_password = password_hash($password_baru, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $hashed_password, $id_user);
    if ($stmt->execute()) {
        $stmt->close();
        return ['status' => 'success', 'message' => 'Password berhasil diubah.'];
    } else {
        $stmt->close();
        return ['status' => 'error', 'message' => 'Gagal mengubah password.'];
    }
}

/**
 * Fungsi untuk menghapus akun pengguna.
 *
 * @param int $id_user ID pengguna.
 * @return bool True jika berhasil, false jika gagal.
 */
function delete_account($id_user) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id_user);
    if ($stmt->execute()) {
        $stmt->close();
        return true;
    }
    return false;
}

/**
 * Fungsi untuk memperbarui foto profil pengguna.
 *
 * @param int $id_user ID pengguna.
 * @param array $file Data dari $_FILES['foto_profil'].
 * @return array Hasil proses.
 */
function update_profile_picture($id_user, $file) {
    global $conn;
    $gambar = upload_image($file, '../assets/img/profile/');
    if (!$gambar['status']) {
        return ['status' => 'error', 'message' => $gambar['message']];
    }
    $nama_gambar_baru = $gambar['filename'];
    $stmt_get = $conn->prepare("SELECT foto_profil FROM users WHERE id = ?");
    $stmt_get->bind_param("i", $id_user);
    $stmt_get->execute();
    $result = $stmt_get->get_result();
    $user = $result->fetch_assoc();
    $gambar_lama = $user['foto_profil'];
    $stmt_get->close();
    $stmt_update = $conn->prepare("UPDATE users SET foto_profil = ? WHERE id = ?");
    $stmt_update->bind_param("si", $nama_gambar_baru, $id_user);
    if ($stmt_update->execute()) {
        $stmt_update->close();
        if ($gambar_lama != 'default.jpg' && file_exists('../assets/img/profile/' . $gambar_lama)) {
            unlink('../assets/img/profile/' . $gambar_lama);
        }
        $_SESSION['user_foto'] = $nama_gambar_baru;
        return ['status' => 'success', 'message' => 'Foto profil berhasil diperbarui.'];
    } else {
        if (file_exists('../assets/img/profile/' . $nama_gambar_baru)) {
            unlink('../assets/img/profile/' . $nama_gambar_baru);
        }
        return ['status' => 'error', 'message' => 'Gagal memperbarui foto profil di database.'];
    }
}

/**
 * Fungsi untuk memeriksa apakah pengguna adalah admin.
 * Jika bukan, akan diarahkan ke dashboard pengguna.
 */
function check_admin() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header("Location: ../login.php");
        exit;
    }
    if ($_SESSION['user_role'] !== 'admin') {
        header("Location: ../user/dashboard.php");
        exit;
    }
}

/**
 * Fungsi untuk mengambil statistik dasar untuk dashboard admin.
 *
 * @return array Berisi jumlah pengguna, reservasi, jadwal, dll.
 */
function get_admin_stats() {
    global $conn;
    $stats = [];
    $result = $conn->query("SELECT COUNT(id) as total FROM users WHERE role = 'customer'");
    $stats['total_users'] = $result->fetch_assoc()['total'];
    $result = $conn->query("SELECT COUNT(id) as total FROM reservasi WHERE status_reservasi = 'Menunggu Konfirmasi'");
    $stats['pending_reservations'] = $result->fetch_assoc()['total'];
    $result = $conn->query("SELECT COUNT(id) as total FROM jadwal WHERE status = 'Aktif'");
    $stats['active_schedules'] = $result->fetch_assoc()['total'];
    $first_day_month = date('Y-m-01');
    $last_day_month = date('Y-m-t');
    $stmt = $conn->prepare("SELECT SUM(jumlah) as total FROM keuangan WHERE jenis = 'Pemasukan' AND tanggal_transaksi BETWEEN ? AND ?");
    $stmt->bind_param("ss", $first_day_month, $last_day_month);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stats['monthly_income'] = $result['total'] ?? 0;
    $stmt->close();
    return $stats;
}

/**
 * Fungsi untuk mengambil data reservasi per bulan untuk chart.
 *
 * @return array Data untuk chart (label bulan dan jumlah reservasi).
 */
function get_monthly_reservation_data() {
    global $conn;
    $data = ['labels' => [], 'values' => []];
    for ($i = 5; $i >= 0; $i--) {
        $month = date('Y-m', strtotime("-$i months"));
        $month_name = date('M Y', strtotime("-$i months"));
        $query = "SELECT COUNT(id) as total FROM reservasi WHERE DATE_FORMAT(tanggal_reservasi, '%Y-%m') = '$month'";
        $result = $conn->query($query);
        $row = $result->fetch_assoc();
        $data['labels'][] = $month_name;
        $data['values'][] = $row['total'];
    }
    return $data;
}

/**
 * Fungsi untuk mengambil semua data reservasi.
 *
 * @return array Daftar semua reservasi.
 */
function get_all_reservations() {
    global $conn;
    $reservations = [];
    $query = "SELECT r.id, r.tanggal_reservasi, r.status_reservasi, u.nama_lengkap as nama_user, j.nama_latihan, j.hari, j.jam_mulai FROM reservasi r JOIN users u ON r.id_user = u.id JOIN jadwal j ON r.id_jadwal = j.id ORDER BY CASE r.status_reservasi WHEN 'Menunggu Konfirmasi' THEN 1 WHEN 'Dikonfirmasi' THEN 2 WHEN 'Ditolak' THEN 3 WHEN 'Selesai' THEN 4 END, r.tanggal_reservasi ASC";
    $result = $conn->query($query);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $reservations[] = $row;
        }
    }
    return $reservations;
}

/**
 * Fungsi untuk memperbarui status reservasi oleh admin.
 *
 * @param int $id_reservasi ID reservasi yang akan diupdate.
 * @param string $status Status baru ('Dikonfirmasi', 'Ditolak').
 * @return bool True jika berhasil, false jika gagal.
 */
function update_reservation_status($id_reservasi, $status) {
    global $conn;
    $allowed_statuses = ['Dikonfirmasi', 'Ditolak', 'Selesai'];
    if (!in_array($status, $allowed_statuses)) {
        return false;
    }
    $stmt = $conn->prepare("UPDATE reservasi SET status_reservasi = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id_reservasi);
    if ($stmt->execute()) {
        $stmt->close();
        return true;
    } else {
        $stmt->close();
        return false;
    }
}

/**
 * Fungsi untuk mengambil semua jadwal dari database.
 * @return array Daftar semua jadwal.
 */
function get_all_schedules() {
    global $conn;
    $schedules = [];
    $query = "SELECT * FROM jadwal ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'), jam_mulai ASC";
    $result = $conn->query($query);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $schedules[] = $row;
        }
    }
    return $schedules;
}

/**
 * Fungsi untuk menambah jadwal baru.
 * @param array $data Data dari form.
 * @return array Hasil proses.
 */
function add_schedule($data) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO jadwal (hari, jam_mulai, jam_selesai, nama_latihan, instruktur, kuota, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssis", $data['hari'], $data['jam_mulai'], $data['jam_selesai'], $data['nama_latihan'], $data['instruktur'], $data['kuota'], $data['status']);
    if ($stmt->execute()) {
        $stmt->close();
        return ['status' => 'success', 'message' => 'Jadwal baru berhasil ditambahkan.'];
    }
    $stmt->close();
    return ['status' => 'error', 'message' => 'Gagal menambahkan jadwal.'];
}

/**
 * Fungsi untuk mengambil satu data jadwal berdasarkan ID.
 * @param int $id ID jadwal.
 * @return array|null Data jadwal atau null jika tidak ditemukan.
 */
function get_schedule_by_id($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM jadwal WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $schedule = $result->fetch_assoc();
    $stmt->close();
    return $schedule;
}

/**
 * Fungsi untuk memperbarui data jadwal.
 * @param int $id ID jadwal.
 * @param array $data Data dari form.
 * @return array Hasil proses.
 */
function update_schedule($id, $data) {
    global $conn;
    $stmt = $conn->prepare("UPDATE jadwal SET hari = ?, jam_mulai = ?, jam_selesai = ?, nama_latihan = ?, instruktur = ?, kuota = ?, status = ? WHERE id = ?");
    $stmt->bind_param("sssssisi", $data['hari'], $data['jam_mulai'], $data['jam_selesai'], $data['nama_latihan'], $data['instruktur'], $data['kuota'], $data['status'], $id);
    if ($stmt->execute()) {
        $stmt->close();
        return ['status' => 'success', 'message' => 'Jadwal berhasil diperbarui.'];
    }
    $stmt->close();
    return ['status' => 'error', 'message' => 'Gagal memperbarui jadwal.'];
}

/**
 * Fungsi untuk menghapus jadwal.
 * @param int $id ID jadwal.
 * @return bool True jika berhasil, false jika gagal.
 */
function delete_schedule($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM jadwal WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $stmt->close();
        return true;
    }
    $stmt->close();
    return false;
}

/**
 * Fungsi untuk mengambil semua pengguna (customer dan admin).
 * @return array Daftar semua pengguna.
 */
function get_all_users() {
    global $conn;
    $users = [];
    $query = "SELECT id, nama_lengkap, email, role, created_at FROM users ORDER BY created_at DESC";
    $result = $conn->query($query);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }
    return $users;
}

/**
 * Fungsi untuk mengambil data satu pengguna berdasarkan ID.
 * @param int $id ID pengguna.
 * @return array|null Data pengguna atau null.
 */
function get_user_by_id($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT id, nama_lengkap, email, role FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    return $user;
}

/**
 * Fungsi untuk menambah pengguna baru oleh admin.
 * @param array $data Data dari form.
 * @return array Hasil proses.
 */
function add_user_by_admin($data) {
    global $conn;
    $nama_lengkap = htmlspecialchars(trim($data['nama_lengkap']));
    $email = htmlspecialchars(trim($data['email']));
    $password = trim($data['password']);
    $role = $data['role'];
    if (empty($nama_lengkap) || empty($email) || empty($password) || empty($role)) {
        return ['status' => 'error', 'message' => 'Semua kolom wajib diisi.'];
    }
    if (strlen($password) < 6) {
        return ['status' => 'error', 'message' => 'Password minimal 6 karakter.'];
    }
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $stmt->close();
        return ['status' => 'error', 'message' => 'Email sudah terdaftar.'];
    }
    $stmt->close();
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO users (nama_lengkap, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama_lengkap, $email, $hashed_password, $role);
    if ($stmt->execute()) {
        $stmt->close();
        return ['status' => 'success', 'message' => 'Pengguna baru berhasil ditambahkan.'];
    }
    return ['status' => 'error', 'message' => 'Gagal menambah pengguna.'];
}

/**
 * Fungsi untuk update pengguna oleh admin.
 * @param int $id ID pengguna.
 * @param array $data Data dari form.
 * @return array Hasil proses.
 */
function update_user_by_admin($id, $data) {
    global $conn;
    $nama_lengkap = htmlspecialchars(trim($data['nama_lengkap']));
    $email = htmlspecialchars(trim($data['email']));
    $role = $data['role'];
    $password = trim($data['password']);
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->bind_param("si", $email, $id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $stmt->close();
        return ['status' => 'error', 'message' => 'Email sudah digunakan akun lain.'];
    }
    $stmt->close();
    if (!empty($password)) {
        if (strlen($password) < 6) {
            return ['status' => 'error', 'message' => 'Password baru minimal 6 karakter.'];
        }
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE users SET nama_lengkap = ?, email = ?, role = ?, password = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $nama_lengkap, $email, $role, $hashed_password, $id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET nama_lengkap = ?, email = ?, role = ? WHERE id = ?");
        $stmt->bind_param("sssi", $nama_lengkap, $email, $role, $id);
    }
    if ($stmt->execute()) {
        $stmt->close();
        return ['status' => 'success', 'message' => 'Data pengguna berhasil diperbarui.'];
    }
    return ['status' => 'error', 'message' => 'Gagal memperbarui data pengguna.'];
}

/**
 * Fungsi untuk menghapus pengguna oleh admin.
 * @param int $id ID pengguna.
 * @return bool True jika berhasil.
 */
function delete_user($id) {
    global $conn;
    if ($id == $_SESSION['user_id']) {
        return false;
    }
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $stmt->close();
        return true;
    }
    return false;
}

/**
 * Fungsi untuk mengambil semua berita.
 * @return array Daftar semua berita.
 */
function get_all_news() {
    global $conn;
    $news = [];
    $query = "SELECT b.id, b.judul, b.created_at, u.nama_lengkap as nama_admin FROM berita b JOIN users u ON b.id_admin = u.id ORDER BY b.created_at DESC";
    $result = $conn->query($query);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $news[] = $row;
        }
    }
    return $news;
}

/**
 * Fungsi untuk mengambil satu berita berdasarkan ID.
 * @param int $id ID berita.
 * @return array|null Data berita.
 */
function get_news_by_id($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM berita WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $news = $result->fetch_assoc();
    $stmt->close();
    return $news;
}

/**
 * Fungsi untuk menambah berita baru.
 * @param array $data Data dari form.
 * @param array $file Data file gambar.
 * @return array Hasil proses.
 */
function add_news($data, $file) {
    global $conn;
    $judul = htmlspecialchars(trim($data['judul']));
    $konten = trim($data['konten']);
    $id_admin = $_SESSION['user_id'];
    $gambar = upload_image($file, '../assets/uploads/');
    if (!$gambar['status']) {
        return ['status' => 'error', 'message' => $gambar['message']];
    }
    $nama_gambar = $gambar['filename'];
    $stmt = $conn->prepare("INSERT INTO berita (judul, konten, gambar, id_admin) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $judul, $konten, $nama_gambar, $id_admin);
    if ($stmt->execute()) {
        $stmt->close();
        return ['status' => 'success', 'message' => 'Berita berhasil ditambahkan.'];
    }
    return ['status' => 'error', 'message' => 'Gagal menambahkan berita.'];
}

/**
 * Fungsi untuk update berita.
 * @param int $id ID berita.
 * @param array $data Data dari form.
 * @param array|null $file Data file gambar baru (jika ada).
 * @return array Hasil proses.
 */
function update_news($id, $data, $file = null) {
    global $conn;
    $judul = htmlspecialchars(trim($data['judul']));
    $konten = trim($data['konten']);
    $gambar_lama = $data['gambar_lama'];
    $nama_gambar = $gambar_lama;
    if (isset($file) && $file['error'] == 0) {
        $gambar = upload_image($file, '../assets/uploads/');
        if (!$gambar['status']) {
            return ['status' => 'error', 'message' => $gambar['message']];
        }
        $nama_gambar = $gambar['filename'];
        if ($gambar_lama != 'default.jpg' && file_exists('../assets/uploads/' . $gambar_lama)) {
            unlink('../assets/uploads/' . $gambar_lama);
        }
    }
    $stmt = $conn->prepare("UPDATE berita SET judul = ?, konten = ?, gambar = ? WHERE id = ?");
    $stmt->bind_param("sssi", $judul, $konten, $nama_gambar, $id);
    if ($stmt->execute()) {
        $stmt->close();
        return ['status' => 'success', 'message' => 'Berita berhasil diperbarui.'];
    }
    return ['status' => 'error', 'message' => 'Gagal memperbarui berita.'];
}

/**
 * Fungsi untuk menghapus berita.
 * @param int $id ID berita.
 * @return bool True jika berhasil.
 */
function delete_news($id) {
    global $conn;
    $news = get_news_by_id($id);
    if ($news) {
        $stmt = $conn->prepare("DELETE FROM berita WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $stmt->close();
            if ($news['gambar'] != 'default.jpg' && file_exists('../assets/uploads/' . $news['gambar'])) {
                unlink('../assets/uploads/' . $news['gambar']);
            }
            return true;
        }
    }
    return false;
}

/**
 * Fungsi helper untuk upload gambar.
 * @param array $file Data dari $_FILES.
 * @param string $target_dir Direktori tujuan.
 * @return array Hasil upload.
 */
function upload_image($file, $target_dir) {
    if (!isset($file) || $file['error'] !== 0 || $file['size'] == 0) {
        return ['status' => false, 'message' => 'Tidak ada file yang diupload atau terjadi error.'];
    }
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $imageFileType = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $check = getimagesize($file["tmp_name"]);
    if($check === false) {
        return ['status' => false, 'message' => 'File bukan gambar.'];
    }
    $new_filename = uniqid('img_', true) . '.' . $imageFileType;
    $target_path = $target_dir . $new_filename;
    if ($file["size"] > 2000000) {
        return ['status' => false, 'message' => 'Ukuran file terlalu besar (maks 2MB).'];
    }
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
        return ['status' => false, 'message' => 'Hanya format JPG, JPEG, PNG & GIF yang diizinkan.'];
    }
    if (move_uploaded_file($file["tmp_name"], $target_path)) {
        return ['status' => true, 'filename' => $new_filename];
    } else {
        return ['status' => false, 'message' => 'Terjadi error saat mengupload file.'];
    }
}

/**
 * Fungsi untuk mengambil semua foto dari galeri.
 * @return array Daftar semua foto.
 */
function get_all_gallery_photos() {
    global $conn;
    $photos = [];
    $query = "SELECT * FROM galeri ORDER BY uploaded_at DESC";
    $result = $conn->query($query);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $photos[] = $row;
        }
    }
    return $photos;
}

/**
 * Fungsi untuk menambah foto baru ke galeri.
 * @param array $data Data dari form.
 * @param array $file Data file gambar.
 * @return array Hasil proses.
 */
function add_gallery_photo($data, $file) {
    global $conn;
    $judul_foto = htmlspecialchars(trim($data['judul_foto']));
    $gambar = upload_image($file, '../assets/img/gallery/');
    if (!$gambar['status']) {
        return ['status' => 'error', 'message' => $gambar['message']];
    }
    $path_foto = $gambar['filename'];
    $stmt = $conn->prepare("INSERT INTO galeri (judul_foto, path_foto) VALUES (?, ?)");
    $stmt->bind_param("ss", $judul_foto, $path_foto);
    if ($stmt->execute()) {
        $stmt->close();
        return ['status' => 'success', 'message' => 'Foto berhasil ditambahkan ke galeri.'];
    }
    return ['status' => 'error', 'message' => 'Gagal menambahkan foto.'];
}

/**
 * Fungsi untuk menghapus foto dari galeri.
 * @param int $id ID foto.
 * @return bool True jika berhasil.
 */
function delete_gallery_photo($id) {
    global $conn;
    $stmt_get = $conn->prepare("SELECT path_foto FROM galeri WHERE id = ?");
    $stmt_get->bind_param("i", $id);
    $stmt_get->execute();
    $result = $stmt_get->get_result();
    $photo = $result->fetch_assoc();
    $stmt_get->close();
    if ($photo) {
        $stmt_delete = $conn->prepare("DELETE FROM galeri WHERE id = ?");
        $stmt_delete->bind_param("i", $id);
        if ($stmt_delete->execute()) {
            $stmt_delete->close();
            if (file_exists('../assets/img/gallery/' . $photo['path_foto'])) {
                unlink('../assets/img/gallery/' . $photo['path_foto']);
            }
            return true;
        }
    }
    return false;
}

/**
 * Fungsi untuk mengambil semua transaksi keuangan.
 * @return array Daftar semua transaksi.
 */
function get_all_transactions() {
    global $conn;
    $transactions = [];
    $query = "SELECT * FROM keuangan ORDER BY tanggal_transaksi DESC, created_at DESC";
    $result = $conn->query($query);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $transactions[] = $row;
        }
    }
    return $transactions;
}

/**
 * Fungsi untuk menambah transaksi baru.
 * @param array $data Data dari form.
 * @return array Hasil proses.
 */
function add_transaction($data) {
    global $conn;
    $jenis = $data['jenis'];
    $deskripsi = htmlspecialchars(trim($data['deskripsi']));
    $jumlah = $data['jumlah'];
    $tanggal_transaksi = $data['tanggal_transaksi'];
    if (empty($jenis) || empty($deskripsi) || empty($jumlah) || empty($tanggal_transaksi)) {
        return ['status' => 'error', 'message' => 'Semua kolom wajib diisi.'];
    }
    $stmt = $conn->prepare("INSERT INTO keuangan (jenis, deskripsi, jumlah, tanggal_transaksi) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $jenis, $deskripsi, $jumlah, $tanggal_transaksi);
    if ($stmt->execute()) {
        $stmt->close();
        return ['status' => 'success', 'message' => 'Transaksi berhasil dicatat.'];
    }
    return ['status' => 'error', 'message' => 'Gagal mencatat transaksi.'];
}

/**
 * Fungsi untuk menghapus transaksi.
 * @param int $id ID transaksi.
 * @return bool True jika berhasil.
 */
function delete_transaction($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM keuangan WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $stmt->close();
        return true;
    }
    return false;
}

/**
 * Fungsi untuk menghitung total pemasukan, pengeluaran, dan saldo.
 * @return array Total keuangan.
 */
function get_financial_summary() {
    global $conn;
    $summary = ['pemasukan' => 0, 'pengeluaran' => 0, 'saldo' => 0];
    $query = "SELECT jenis, SUM(jumlah) as total FROM keuangan GROUP BY jenis";
    $result = $conn->query($query);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            if ($row['jenis'] == 'Pemasukan') {
                $summary['pemasukan'] = $row['total'];
            } else {
                $summary['pengeluaran'] = $row['total'];
            }
        }
    }
    $summary['saldo'] = $summary['pemasukan'] - $summary['pengeluaran'];
    return $summary;
}

/**
 * Fungsi untuk mengambil berita terbaru untuk homepage.
 * @param int $limit Jumlah berita yang ingin ditampilkan.
 * @return array Daftar berita terbaru.
 */
function get_latest_news($limit = 3) {
    global $conn;
    $news = [];
    $stmt = $conn->prepare("SELECT id, judul, konten, gambar FROM berita ORDER BY created_at DESC LIMIT ?");
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Potong konten jika terlalu panjang
            if (strlen($row['konten']) > 100) {
                $row['konten'] = substr($row['konten'], 0, 100) . '...';
            }
            $news[] = $row;
        }
    }
    $stmt->close();
    return $news;
}

/**
 * Fungsi untuk mengambil foto galeri terbaru untuk homepage.
 * @param int $limit Jumlah foto yang ingin ditampilkan.
 * @return array Daftar foto terbaru.
 */
function get_gallery_photos($limit = 8) {
    global $conn;
    $photos = [];
    $stmt = $conn->prepare("SELECT id, judul_foto, path_foto FROM galeri ORDER BY uploaded_at DESC LIMIT ?");
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $photos[] = $row;
        }
    }
    $stmt->close();
    return $photos;
}
?>
