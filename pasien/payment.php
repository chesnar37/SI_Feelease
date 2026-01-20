<?php session_start(); include '../koneksi.php'; 
// Proteksi role 
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'pasien') 
{ header('Location: ../index.php'); exit(); } $status = ''; $success = false; 
// Ambil data dari form 
if (isset($_POST['jadwal_id'], $_POST['pasien_id'], $_POST['psikolog_id'])) { $jadwal_id = $_POST['jadwal_id']; $pasien_id = $_POST['pasien_id']; $psikolog_id = $_POST['psikolog_id']; 
// Ambil data jadwal 
$jadwal = $conn->query("SELECT * FROM jadwal_tersedia WHERE id=$jadwal_id AND status='tersedia'")->fetch_assoc(); if ($jadwal) { $tanggal = $jadwal['tanggal']; $jam = $jadwal['jam']; 
// Simulasi pembayaran 
$payment_status = 'berhasil'; // Simpan ke booking 
$conn->query("INSERT INTO booking (pasien_id, psikolog_id, tanggal, jam, status, payment_status) VALUES ($pasien_id, $psikolog_id, '$tanggal', '$jam', 'menunggu', '$payment_status')"); 
// Update jadwal 
$conn->query("UPDATE jadwal_tersedia SET status='dibooking' WHERE id=$jadwal_id"); $status = "Pembayaran Berhasil Diproses (Simulasi)"; $success = true; } else { $status = "Jadwal tidak ditemukan atau sudah dibooking."; } } else { $status = "Data tidak lengkap."; } ?> <!DOCTYPE html> <html lang="id"> <head> <meta charset="UTF-8"> <title>Status Pembayaran</title> <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet"> <style> body { font-family: 'Poppins', sans-serif; background: linear-gradient(to right, #eafce9, #d4f4d4); margin: 0; padding: 40px; display: flex; justify-content: center; }
    .container {
        background: #fff;
        padding: 32px;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        max-width: 600px;
        width: 100%;
        text-align: center;
    }

    h2 {
        color: #2e7d32;
        margin-bottom: 16px;
    }

    p {
        font-size: 15px;
        color: #555;
        margin-bottom: 24px;
    }

    .success {
        color: #2e7d32;
        font-weight: 600;
    }

    .error {
        color: #d32f2f;
        font-weight: 600;
    }

    .btn {
        background-color: #4caf50;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 8px;
        margin: 5px;
        display: inline-block;
    }

    .btn:hover {
        background-color: #388e3c;
    }
</style>
</head> <body> <div class="container"> <h2>Status Pembayaran</h2> <p class="<?= $success ? 'success' : 'error' ?>"><?= $status ?></p> <?php if ($success): ?> <a href="dashboarduser.php" class="btn">Kembali ke Dashboard</a> <a href="riwayat.php" class="btn">Lihat Riwayat Booking</a> <?php else: ?> <a href="dashboarduser.php" class="btn">Kembali</a> <?php endif; ?> </div> </body> </html>