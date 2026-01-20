<?php session_start(); include '../koneksi.php'; // Proteksi akses 
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pasien') { header('Location: ../index.php'); exit(); } $pasien_id = $_SESSION['user_id']; $bookings = $conn->query("SELECT b.*, p.nama FROM booking b JOIN psikolog_profile p ON b.psikolog_id = p.id WHERE b.pasien_id = $pasien_id ORDER BY b.tanggal DESC"); ?> <!DOCTYPE html> <html lang="id"> <head> <meta charset="UTF-8"> <title>Riwayat Booking</title> <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet"> <style> body { font-family: 'Poppins', sans-serif; background: linear-gradient(to right, #eafce9, #d4f4d4); margin: 0; padding: 40px; display: flex; justify-content: center; }
    .container {
        background: #fff;
        padding: 32px;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 800px;
    }

    h2 {
        color: #2e7d32;
        text-align: center;
        margin-bottom: 30px;
    }

    .booking-card {
        background: #f1fdf1;
        border: 1px solid #c9ebc9;
        padding: 16px;
        margin-bottom: 16px;
        border-left: 6px solid #4caf50;
        border-radius: 12px;
    }

    .booking-card h4 {
        margin: 0 0 6px 0;
        color: #2e7d32;
    }

    .booking-card p {
        margin: 6px 0;
        font-size: 14px;
    }

    .link-meeting {
        display: inline-block;
        margin-top: 8px;
        background: #4caf50;
        color: #fff;
        padding: 6px 12px;
        text-decoration: none;
        border-radius: 6px;
        font-size: 13px;
    }

    .link-meeting:hover {
        background: #388e3c;
    }

    .back-link {
        display: block;
        margin-top: 24px;
        text-align: center;
        color: #2c6e2c;
        text-decoration: none;
    }

    .back-link:hover {
        text-decoration: underline;
    }
</style>
</head> <body> <div class="container"> <h2>Riwayat Booking Saya</h2>
    <?php if ($bookings->num_rows > 0): ?>
        <?php while ($booking = $bookings->fetch_assoc()): ?>
            <div class="booking-card">
                <h4><?= htmlspecialchars($booking['nama']) ?></h4>
                <p>Tanggal: <?= date('d M Y', strtotime($booking['tanggal'])) ?> | Jam: <?= $booking['jam'] ?></p>
                <p>Status Booking: <strong><?= ucfirst($booking['status']) ?></strong></p>
                <p>Status Pembayaran: <strong><?= ucfirst($booking['payment_status']) ?></strong></p>
                <?php if ($booking['status'] === 'disetujui' && !empty($booking['link_meeting'])): ?>
                    <a class="link-meeting" href="<?= htmlspecialchars($booking['link_meeting']) ?>" target="_blank">🔗 Link Meeting</a>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center; color:#777;">Belum ada riwayat booking yang tercatat.</p>
    <?php endif; ?>

    <a class="back-link" href="dashboarduser.php">← Kembali ke Dashboard</a>
</div>
