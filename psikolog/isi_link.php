<?php
session_start();
include '../koneksi.php';

// Proteksi role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'psikolog') {
    header('Location: ../index.php');
    exit();
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $link = $_POST['link_meeting'];

    // Update status booking dan link meeting
    $conn->query("UPDATE booking SET status='disetujui', link_meeting='$link' WHERE id=$id");

    header('Location: booking.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Isi Link Meeting</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #e6ffe6, #d0f4d0);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 40px;
        }

        .form-container {
            background: #ffffff;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }

        h2 {
            text-align: center;
            color: #2e7d32;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 14px;
            font-size: 14px;
            color: #444;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #b2dfdb;
            border-radius: 8px;
            font-size: 14px;
        }

        button {
            width: 100%;
            background-color: #4caf50;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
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
            margin-top: 16px;
            color: #2c6e2c;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Isi Link Meeting</h2>
        <form method="post">
            <label>Link Meeting:</label>
            <input type="text" name="link_meeting" required>

            <button type="submit">Simpan dan Setujui</button>
        </form>
        <a class="back-link" href="booking.php">← Kembali</a>
    </div>
</body>
</html>
