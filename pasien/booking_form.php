<?php
session_start();
include '../koneksi.php';

// Cek role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'pasien') {
    header('Location: ../index.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil id dari tabel pasien
$get_pasien = $conn->query("SELECT id FROM pasien WHERE user_id = $user_id");
if ($get_pasien->num_rows === 0) {
    echo "Data pasien tidak ditemukan.";
    exit();
}
$pasien = $get_pasien->fetch_assoc();
$pasien_id = $pasien['id'];

// Ambil ID psikolog dari GET
if (!isset($_GET['id'])) {
    echo "Psikolog tidak ditemukan.";
    exit();
}

$psikolog_id = $_GET['id'];

// Ambil data psikolog
$psikolog = $conn->query("SELECT * FROM psikolog_profile WHERE id = $psikolog_id")->fetch_assoc();
if (!$psikolog) {
    echo "Psikolog tidak ditemukan.";
    exit();
}

// Ambil jadwal tersedia
$jadwals = $conn->query("SELECT * FROM jadwal_tersedia WHERE psikolog_id = $psikolog_id AND status = 'tersedia' ORDER BY tanggal ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Booking Jadwal - <?= htmlspecialchars($psikolog['nama']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #e6ffe6, #c8facc);
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 40px;
        }

        .container {
            background: white;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }

        h2 {
            color: #2e7d32;
            text-align: center;
            margin-bottom: 24px;
        }

        label {
            font-weight: 500;
            margin-top: 16px;
            display: block;
            color: #444;
        }

        select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            margin-top: 8px;
            border: 1px solid #a5d6a7;
            font-size: 14px;
        }

        button {
            background-color: #4caf50;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            width: 100%;
            margin-top: 24px;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover {
            background-color: #388e3c;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            color: #2c6e2c;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .no-jadwal {
            color: #888;
            text-align: center;
            margin-top: 24px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Booking Jadwal<br>Psikolog <?= htmlspecialchars($psikolog['nama']) ?></h2>

        <?php if ($jadwals->num_rows > 0) { ?>
            <form action="payment.php" method="POST">
                <input type="hidden" name="pasien_id" value="<?= $pasien_id ?>">
                <input type="hidden" name="psikolog_id" value="<?= $psikolog_id ?>">

                <label for="jadwal">Pilih Jadwal:</label>
                <select name="jadwal_id" id="jadwal" required>
                    <?php while ($jadwal = $jadwals->fetch_assoc()) {
                        $tanggal = date('d M Y', strtotime($jadwal['tanggal']));
                        echo "<option value='{$jadwal['id']}'>{$tanggal} - {$jadwal['jam']}</option>";
                    } ?>
                </select>

                <button type="submit">Lanjutkan Pembayaran</button>
            </form>
        <?php } else { ?>
            <p class="no-jadwal">Tidak ada jadwal tersedia untuk psikolog ini.</p>
        <?php } ?>

        <a class="back-link" href="dashboarduser.php">← Kembali ke Dashboard</a>
    </div>
</body>
</html>
