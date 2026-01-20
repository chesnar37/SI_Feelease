<?php
session_start();
include '../koneksi.php';

// Proteksi role psikolog
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'psikolog') {
    header('Location: ../index.php');
    exit();
}

// Ambil ID psikolog dari session
$psikolog_id = $_SESSION['user_id'];

// Ambil profil psikolog
$profil = $conn->query("SELECT * FROM psikolog_profile WHERE user_id = $psikolog_id")->fetch_assoc();

// Hitung statistik
$psikolog_user_id = $_SESSION['user_id'];
$profil = $conn->query("SELECT * FROM psikolog_profile WHERE user_id = $psikolog_user_id")->fetch_assoc();
$psikolog_id = $profil['id'];

$jadwal = $conn->query("SELECT COUNT(*) FROM jadwal_tersedia WHERE psikolog_id=$psikolog_id")->fetch_row()[0];
$booking = $conn->query("SELECT COUNT(*) FROM booking WHERE psikolog_id=$psikolog_id")->fetch_row()[0];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Psikolog</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #d0f5d0, #f0fff0);
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
        }

        .dashboard {
            background: #ffffff;
            border-radius: 16px;
            padding: 32px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 16px;
            border: 3px solid #a5d6a7;
        }

        h2 {
            color: #2e7d32;
            margin-bottom: 16px;
        }

        .stat {
            font-size: 16px;
            margin: 8px 0;
            color: #444;
        }

        .nav-links {
            margin-top: 28px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }

        .nav-links a {
            background-color: #4caf50;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: background 0.3s;
        }

        .nav-links a:hover {
            background-color: #388e3c;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <?php if (!empty($profil['foto_profil'])): ?>
            <img src="../assets/foto_psikolog/<?= htmlspecialchars($profil['foto_profil']) ?>" alt="Foto Profil" class="profile-pic">
        <?php endif; ?>

        <h2>Halo, <?= htmlspecialchars($profil['nama']) ?>!</h2>

        <p class="stat">Total Jadwal Dibuat: <?= $jadwal ?></p>
        <p class="stat">Total Booking Masuk: <?= $booking ?></p>

        <div class="nav-links">
            <a href="jadwal.php">Kelola Jadwal</a>
            <a href="booking.php">Lihat Booking</a>
            <a href="../logout.php">Logout</a>
        </div>
    </div>
</body>
</html>
