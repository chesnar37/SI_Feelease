<?php
session_start();
include '../koneksi.php';

// Cek apakah user login dan role psikolog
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

// Proses tambah jadwal
$notif = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];

    $conn->query("INSERT INTO jadwal_tersedia (psikolog_id, tanggal, jam) VALUES ($psikolog_id, '$tanggal', '$jam')");
    $notif = '<div class="alert success">Jadwal berhasil ditambahkan.</div>';
}

// Tampilkan jadwal
$jadwals = $conn->query("SELECT * FROM jadwal_tersedia WHERE psikolog_id = $psikolog_id ORDER BY tanggal ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Jadwal</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #e8f5e9, #c8e6c9);
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
        }

        .container {
            background: #ffffff;
            padding: 36px;
            border-radius: 16px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 600px;
        }

        h2, h3 {
            color: #2e7d32;
            margin-bottom: 20px;
            text-align: center;
        }

        label {
            display: block;
            margin-top: 16px;
            color: #4e684e;
        }

        input[type="date"],
        input[type="time"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #b2dfdb;
            border-radius: 8px;
            font-size: 14px;
        }

        button {
            margin-top: 24px;
            width: 100%;
            background-color: #4caf50;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover {
            background-color: #388e3c;
        }

        .jadwal-list {
            margin-top: 30px;
        }

        .jadwal-item {
            background: #f0fef0;
            border: 1px solid #c8e6c9;
            padding: 12px 16px;
            margin-bottom: 10px;
            border-radius: 8px;
            font-size: 14px;
        }

        .alert.success {
            background-color: #e1f7e1;
            color: #2e7d32;
            border: 1px solid #81c784;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }

        .link-nav {
            display: block;
            text-align: center;
            margin-top: 24px;
            color: #2e7d32;
            font-weight: 600;
            text-decoration: none;
        }

        .link-nav:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kelola Jadwal</h2>

        <?php if (!empty($notif)) echo $notif; ?>

        <form method="POST">
            <label for="tanggal">Tanggal:</label>
            <input type="date" name="tanggal" required>

            <label for="jam">Jam:</label>
            <input type="time" name="jam" required>

            <button type="submit">Tambah Jadwal</button>
        </form>

        <h3>Jadwal Tersedia</h3>
        <div class="jadwal-list">
            <?php while ($jadwal = $jadwals->fetch_assoc()): ?>
                <div class="jadwal-item">
                    <?= htmlspecialchars($jadwal['tanggal']) ?> - <?= htmlspecialchars($jadwal['jam']) ?> (<?= htmlspecialchars($jadwal['status']) ?>)
                </div>
            <?php endwhile; ?>
        </div>

        <a class="link-nav" href="dashboardpsi.php">← Kembali ke Dashboard</a>
        <a class="link-nav" href="../logout.php">Logout</a>
    </div>
</body>
</html>
