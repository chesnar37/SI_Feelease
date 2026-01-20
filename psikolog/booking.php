<?php
session_start();
include '../koneksi.php';

// Proteksi role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'psikolog') {
    header('Location: ../index.php');
    exit();
}

$psikolog_user_id = $_SESSION['user_id'];

// Ambil ID psikolog dari tabel psikolog_profile
$result = $conn->query("SELECT id FROM psikolog_profile WHERE user_id = $psikolog_user_id");
if ($result->num_rows == 0) {
    echo "Profil psikolog tidak ditemukan.";
    exit();
}
$psikolog = $result->fetch_assoc();
$psikolog_id = $psikolog['id'];

// Ambil booking untuk psikolog ini
$bookings = $conn->query("SELECT b.*, u.email AS pasien_email FROM booking b JOIN users u ON b.pasien_id = u.id WHERE b.psikolog_id = $psikolog_id ORDER BY b.tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Booking</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #e0fce0, #d4f4d4);
            padding: 40px;
            margin: 0;
            display: flex;
            justify-content: center;
        }

        .container {
            background: #ffffff;
            padding: 36px;
            border-radius: 16px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
            max-width: 800px;
            width: 100%;
        }

        h2 {
            text-align: center;
            color: #2e7d32;
            margin-bottom: 24px;
        }

        .booking-item {
            border: 1px solid #c8e6c9;
            background-color: #f5fff5;
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .booking-item p {
            margin: 6px 0;
            font-size: 14px;
        }

        .booking-item a.button {
            display: inline-block;
            margin-top: 10px;
            background-color: #4caf50;
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .booking-item a.button:hover {
            background-color: #388e3c;
        }

        .footer-links {
            margin-top: 30px;
            text-align: center;
        }

        .footer-links a {
            text-decoration: none;
            margin: 0 10px;
            color: #2e7d32;
            font-weight: 600;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Daftar Booking Masuk</h2>

        <?php while ($booking = $bookings->fetch_assoc()): ?>
            <div class="booking-item">
                <p><strong>Tanggal:</strong> <?= htmlspecialchars($booking['tanggal']) ?> | <strong>Jam:</strong> <?= htmlspecialchars($booking['jam']) ?></p>
                <p><strong>Pasien:</strong> <?= htmlspecialchars($booking['pasien_email']) ?></p>
                <p><strong>Status Booking:</strong> <?= htmlspecialchars($booking['status']) ?> | <strong>Status Pembayaran:</strong> <?= htmlspecialchars($booking['payment_status']) ?></p>

                <?php if ($booking['status'] == 'menunggu' && $booking['payment_status'] == 'berhasil'): ?>
                    <a class="button" href="isi_link.php?id=<?= $booking['id'] ?>">Setujui & Isi Link Meeting</a>
                <?php elseif ($booking['status'] == 'disetujui'): ?>
                    <p><strong>Link Meeting:</strong> <a href="<?= htmlspecialchars($booking['link_meeting']) ?>" target="_blank"><?= htmlspecialchars($booking['link_meeting']) ?></a></p>
                <?php elseif ($booking['payment_status'] != 'berhasil'): ?>
                    <p>Menunggu pembayaran pasien.</p>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>

        <div class="footer-links">
            <a href="dashboardpsi.php">← Kembali ke Dashboard</a> |
            <a href="../logout.php">Logout</a>
        </div>
    </div>
</body>
</html>
