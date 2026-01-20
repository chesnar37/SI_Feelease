<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pasien') {
    header('Location: ../index.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$alert = '';

// Ambil data pasien
$data = $conn->query("
    SELECT u.email, p.nama, p.kelamin, p.no_hp, p.foto
    FROM users u JOIN pasien p ON u.id = p.user_id
    WHERE u.id = $user_id
")->fetch_assoc();

// Proses jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email  = $_POST['email'];
    $no_hp  = $_POST['no_hp'];

    // Proses upload foto jika ada
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['foto']['tmp_name'];
        $fotoName = uniqid() . '_' . $_FILES['foto']['name'];
        $uploadDir = '../assets/foto_pasien/';
        $uploadPath = $uploadDir . $fotoName;

        // Cek dan pindahkan file
        if (move_uploaded_file($tmpName, $uploadPath)) {
            $conn->query("UPDATE pasien SET foto='$fotoName' WHERE user_id=$user_id");
            $data['foto'] = $fotoName;
        } else {
            $alert = '<div class="alert error">Gagal mengunggah foto.</div>';
        }
    }

    // Update email dan no_hp
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $conn->query("UPDATE users SET email='$email' WHERE id=$user_id");
        $conn->query("UPDATE pasien SET no_hp='$no_hp' WHERE user_id=$user_id");
        $alert = '<div class="alert success">Profil berhasil diperbarui.</div>';

        // Refresh data
        $data['email'] = $email;
        $data['no_hp'] = $no_hp;
    } else {
        $alert = '<div class="alert error">Format email tidak valid.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil Pasien</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #e0fce0, #d4f4d4);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
    }

    .form-card {
      background: #ffffff;
      padding: 36px;
      border-radius: 16px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 500px;
    }

    h2 {
      margin-bottom: 20px;
      color: #2e7d32;
      text-align: center;
    }

    label {
      display: block;
      margin-top: 15px;
      color: #4e684e;
    }

    input[type="text"], input[type="email"], input[type="file"] {
      width: 100%;
      padding: 10px;
      margin-top: 6px;
      border: 1px solid #b2dfdb;
      border-radius: 8px;
      font-size: 14px;
    }

    .foto-preview {
      text-align: center;
      margin-bottom: 20px;
    }

    .foto-preview img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 50%;
      border: 2px solid #4caf50;
    }

    .info {
      margin-top: 10px;
      font-size: 14px;
      text-align: center;
      color: #555;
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

    .alert {
      margin-top: 12px;
      padding: 12px;
      border-radius: 8px;
      font-size: 14px;
    }

    .alert.success {
      background-color: #e1f7e1;
      color: #2e7d32;
      border: 1px solid #81c784;
    }

    .alert.error {
      background-color: #fdecea;
      color: #c62828;
      border: 1px solid #e57373;
    }
    .back-button {
      display: block;
      text-align: center;
      margin-top: 20px;
      text-decoration: none;
      color: #2e7d32;
      font-weight: 600;
      font-size: 14px;
    }
    .back-button:hover {
      text-decoration: underline;
    }

  </style>
</head>
<body>
  <div class="form-card">
    <h2>Profil Saya</h2>

    <?php if (!empty($alert)) echo $alert; ?>

    <div class="foto-preview">
      <img src="../assets/foto_pasien/<?= htmlspecialchars($data['foto'] ?: 'default.png') ?>" alt="Foto Profil">
    </div>

    <div class="info">
      <strong>Nama:</strong> <?= htmlspecialchars($data['nama']) ?><br>
      <strong>Jenis Kelamin:</strong> <?= htmlspecialchars($data['kelamin']) ?>
    </div>

    <form method="post" enctype="multipart/form-data">
      <label>Email</label>
      <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>

      <label>No. HP</label>
      <input type="text" name="no_hp" value="<?= htmlspecialchars($data['no_hp']) ?>" required>

      <label>Ubah Foto Profil (Opsional)</label>
      <input type="file" name="foto" accept="image/*">

      <button type="submit">Simpan Perubahan</button>
      <a href="dashboarduser.php" class="back-button">← Kembali ke Dashboard</a>
    </form>
  </div>
</body>
</html>
