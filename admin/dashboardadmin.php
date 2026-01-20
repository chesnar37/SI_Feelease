<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit();
}

// Ambil data psikolog
$psikologs = $conn->query("SELECT p.*, u.email FROM psikolog_profile p JOIN users u ON p.user_id = u.id");
$jumlah = $psikologs->num_rows;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #e0fce0, #d4f4d4);
            padding: 40px;
            color: #2c6e2c;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 28px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header h1::before {
            content: "🧠";
            font-size: 32px;
        }

        .info-box {
            background: #e8f5e9;
            border: 1px solid #a5d6a7;
            padding: 16px 24px;
            border-radius: 12px;
            font-size: 16px;
            margin-bottom: 20px;
            display: inline-block;
        }

        .btn {
            background-color: #43a047;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background-color: #2e7d32;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0,0,0,0.05);
        }

        th, td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            background-color: #c8e6c9;
            color: #2e7d32;
        }

        tr:nth-child(even) {
            background-color: #f9fdf9;
        }

        a.edit-link {
            color: #388e3c;
            font-weight: 600;
            text-decoration: none;
        }

        a.edit-link:hover {
            text-decoration: underline;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
        }

        .footer a {
            color: #c62828;
            text-decoration: none;
            font-weight: 600;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 22px;
            }
            table, th, td {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Dashboard Admin</h1>
        <a href="tambah_psikolog.php" class="btn">+ Tambah Psikolog</a>
    </div>

    <div class="info-box">
        Total Psikolog Terdaftar: <strong><?= $jumlah ?></strong>
    </div>

    <table>
        <tr>
            <th>Nama</th>
            <th>Spesialisasi</th>
            <th>Harga</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
        <?php while ($psikolog = $psikologs->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($psikolog['nama']) ?></td>
            <td><?= htmlspecialchars($psikolog['spesialisasi']) ?></td>
            <td>Rp<?= number_format($psikolog['harga'], 0, ',', '.') ?></td>
            <td><?= htmlspecialchars($psikolog['email']) ?></td>
            <td><a class="edit-link" href="edit_psikolog.php?id=<?= $psikolog['id'] ?>">Edit</a></td>
        </tr>
        <?php } ?>
    </table>

    <div class="footer">
        <br><a href="../logout.php">← Logout</a>
    </div>

</body>
</html>
