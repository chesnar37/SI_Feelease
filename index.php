<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'psikolog') {
        header('Location: psikolog/dashboard.php');
        exit();
    } else if ($_SESSION['role'] == 'pasien') {
        header('Location: pasien/dashboard.php');
        exit();
    } else if ($_SESSION['role'] == 'admin') {
        header('Location: admin/dashboard.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Welcome - Aplikasi Konseling Hijau</title>

  <!-- Import Font Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #d4f9d4, #b6e8b6);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .wrapper {
      background: #ffffff;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      display: flex;
      flex-direction: row;
      width: 90%;
      max-width: 900px;
      border-radius: 20px;
      overflow: hidden;
    }

    .image-side {
      flex: 1;
      background-color: #e4fbe4;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px;
    }

    .image-side img {
      max-width: 100%;
      max-height: 350px;
      object-fit: contain;
    }

    .content-side {
      flex: 1;
      padding: 40px;
      background: #f9fff9;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .content-side h2 {
      font-size: 28px;
      color: #2c6e2c;
      margin-bottom: 15px;
    }

    .content-side p {
      color: #4e684e;
      margin-bottom: 30px;
      font-size: 15px;
    }

    .buttons a {
      display: inline-block;
      text-decoration: none;
      background: #4caf50;
      color: white;
      padding: 12px 24px;
      border-radius: 8px;
      margin-right: 10px;
      font-weight: 600;
      transition: background 0.3s ease;
    }

    .buttons a:hover {
      background: #388e3c;
    }

    @media (max-width: 768px) {
      .wrapper {
        flex-direction: column;
      }
      .image-side {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

<div class="wrapper">
  <div class="image-side">
    <!-- GANTI GAMBAR DI SINI -->
    <!-- Contoh: <img src="img/konseling.png" alt="Ilustrasi Konseling"> -->
    <p style="text-align: center; color: #4caf50;"><img src="img/feelease.png" alt="Ilustrasi Konseling"></p>
  </div>
  <div class="content-side">
    <h2>Selamat Datang 🌿</h2>
    <p>Temukan psikolog terbaik dan atur sesi konsultasi dengan mudah, aman, dan terpercaya.</p>
    <div class="buttons">
      <a href="login.php">Login</a>
      <a href="register.php">Register</a>
    </div>
  </div>
</div>

</body>
</html>
