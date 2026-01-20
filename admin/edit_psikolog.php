<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit();
}

if (!isset($_GET['id'])) {
    echo "Psikolog tidak ditemukan.";
    exit();
}

$id = $_GET['id'];

// Ambil data psikolog
$psikolog = $conn->query("SELECT * FROM psikolog_profile WHERE id = $id")->fetch_assoc();
$foto_lama = $psikolog['foto'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $spesialisasi = $_POST['spesialisasi'];
    $harga = $_POST['harga'];
    $foto_baru = $foto_lama;

    // Proses jika ada upload foto baru
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed_ext)) {
            $newname = uniqid('psikolog_', true) . '.' . $ext;
            $destination = '../assets/foto_psikolog/' . $newname;
            if (move_uploaded_file($tmp, $destination)) {
                // Hapus foto lama jika ada dan bukan kosong
                if (!empty($foto_lama) && file_exists('../assets/foto_psikolog/' . $foto_lama)) {
                    unlink('../assets/foto_psikolog/' . $foto_lama);
                }
                $foto_baru = $newname;
            }
        }
    }

    $conn->query("UPDATE psikolog_profile SET 
                    nama='$nama', 
                    spesialisasi='$spesialisasi', 
                    harga=$harga, 
                    foto='$foto_baru' 
                  WHERE id=$id");

    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Psikolog</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #e0fce0, #d4f4d4);
            padding: 40px;
            display: flex;
            justify-content: center;
        }

        .form-card {
            background: #ffffff;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }

        h2 {
            margin-bottom: 24px;
            color: #2e7d32;
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
            color: #4e684e;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #b2dfdb;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
        }

        .foto-preview {
            margin-top: 15px;
            text-align: center;
        }

        .foto-preview img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #c8e6c9;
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
            margin-top: 18px;
            text-align: center;
            color: #2c6e2c;
            text-decoration: none;
            font-weight: 500;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-card">
        <h2>Edit Data Psikolog</h2>
        <form method="post" enctype="multipart/form-data">
            <label>Nama Psikolog:</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($psikolog['nama']) ?>" required>

            <label>Spesialisasi:</label>
            <input type="text" name="spesialisasi" value="<?= htmlspecialchars($psikolog['spesialisasi']) ?>" required>

            <label>Harga per Sesi:</label>
            <input type="number" name="harga" value="<?= htmlspecialchars($psikolog['harga']) ?>" required>

            <label>Ganti Foto (Opsional):</label>
            <input type="file" name="foto" accept="image/*">

            <div class="foto-preview">
                <p>Foto Saat Ini:</p>
                <img src="<?= !empty($psikolog['foto']) && file_exists("../assets/foto_psikolog/" . $psikolog['foto']) 
                                ? '../assets/foto_psikolog/' . $psikolog['foto'] 
                                : '../assets/default-avatar.png' ?>" 
                     alt="Foto Psikolog">
            </div>

            <button type="submit">Simpan Perubahan</button>
        </form>
        <a class="back-link" href="dashboardadmin.php">← Kembali ke Dashboard</a>
    </div>
</body>
</html>
