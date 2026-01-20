<?php
session_start();
include '../koneksi.php';

// Proteksi admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email        = $_POST['email'];
    $password     = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama         = $_POST['nama'];
    $spesialisasi = $_POST['spesialisasi'];
    $harga        = $_POST['harga'];
    $foto         = '';

    // Proses upload foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
        $filename    = $_FILES['foto']['name'];
        $tmp         = $_FILES['foto']['tmp_name'];
        $ext         = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed_ext)) {
            $newname    = uniqid('psikolog_', true) . '.' . $ext;
            $uploadPath = '../assets/foto_psikolog/' . $newname;

            if (move_uploaded_file($tmp, $uploadPath)) {
                $foto = $newname;
            }
        }
    }

    // Simpan user & psikolog
    $conn->query("INSERT INTO users (email, password, role) VALUES ('$email', '$password', 'psikolog')");
    $user_id = $conn->insert_id;

    $conn->query("INSERT INTO psikolog_profile (user_id, nama, spesialisasi, harga, foto) 
                  VALUES ($user_id, '$nama', '$spesialisasi', $harga, '$foto')");

    header('Location: dashboardadmin.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Psikolog</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #e0fce0, #ccf0cc);
            min-height: 100vh;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .form-container {
            background: #ffffff;
            padding: 36px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            max-width: 520px;
            width: 100%;
        }

        h2 {
            text-align: center;
            color: #2e7d32;
            margin-bottom: 24px;
        }

        label {
            font-weight: 500;
            display: block;
            margin-top: 16px;
            color: #444;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"],
        input[type="number"],
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 8px;
            border: 1px solid #b2dfdb;
            font-size: 14px;
        }

        button {
            margin-top: 28px;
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

        .back-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            color: #2e7d32;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Tambah Psikolog</h2>
        <form method="post" enctype="multipart/form-data">
            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label>Nama Psikolog:</label>
            <input type="text" name="nama" required>

            <label>Spesialisasi:</label>
            <input type="text" name="spesialisasi" required>

            <label>Harga per Sesi (Rp):</label>
            <input type="number" name="harga" required>

            <label>Foto Psikolog:</label>
            <input type="file" name="foto" accept="image/*">

            <button type="submit">Simpan</button>
        </form>
        <a class="back-link" href="dashboardadmin.php">← Kembali ke Dashboard</a>
    </div>
</body>
</html>
