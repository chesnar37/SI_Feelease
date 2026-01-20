<?php
session_start();
include '../koneksi.php';

// Proteksi pasien
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'pasien') {
    header('Location: ../index.php');
    exit();
}

// Ambil daftar psikolog + email
$psikologs = $conn->query("SELECT p.*, u.email FROM psikolog_profile p JOIN users u ON p.user_id = u.id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pasien</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-green: #4caf50;
            --light-green: #e8f5e9;
            --border-color: #c8e6c9;
            --text-dark: #2e7d32;
            --text-light: #555;
            --card-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f3fdf3;
            padding: 40px 20px;
            color: var(--text-dark);
            margin: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .btn {
            display: inline-block;
            background-color: var(--primary-green);
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background-color: #388e3c;
        }

        .psikolog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }

        .card {
            background-color: #fff;
            padding: 24px;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .card img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 12px;
            background-color: #d0f0d0;
            border: 2px solid #a5d6a7;
        }

        .card h4 {
            margin: 8px 0 4px;
            font-size: 18px;
            color: var(--text-dark);
        }

        .card p {
            margin: 4px 0;
            font-size: 14px;
            color: var(--text-light);
        }

        .card a {
            margin-top: 12px;
            display: inline-block;
            background-color: var(--primary-green);
            color: #fff;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .card a:hover {
            background-color: #2e7d32;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
        }

        .footer a {
            color: #c62828;
            text-decoration: none;
            font-weight: 500;
        }

        .footer a:hover {
            text-decoration: underline;
        }
        .profile-avatar {
        position: fixed;
        top: 20px;
        right: 20px;
        cursor: pointer;
        z-index: 999;
            }

        .profile-avatar img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 2px solid #4caf50;
            object-fit: cover;
        }

        .profile-menu {
            position: absolute;
            top: 58px;
            right: 0;
            background-color: white;
            border: 1px solid #c8e6c9;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            padding: 10px 0;
            display: none;
            min-width: 160px;
        }

        .profile-menu a {
            display: block;
            padding: 10px 16px;
            font-size: 14px;
            color: #2e7d32;
            text-decoration: none;
        }

        .profile-menu a:hover {
            background-color: #e8f5e9;
        }

    </style>
</head>
<body>
<?php
// Ambil data pasien untuk avatar
$pasien = $conn->query("SELECT p.foto FROM pasien p WHERE p.user_id = {$_SESSION['user_id']}")->fetch_assoc();
$fotoPasien = !empty($pasien['foto']) && file_exists("../assets/foto_pasien/" . $pasien['foto'])
    ? "../assets/foto_pasien/" . $pasien['foto']
    : "../assets/default-avatar.png";
?>

<div class="profile-avatar" onclick="toggleProfileMenu()">
    <img src="<?= htmlspecialchars($fotoPasien) ?>" alt="Avatar Pasien">
    <div class="profile-menu" id="profileMenu">
        <a href="edit_profil.php">✏️ Edit Profile</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>
</div>

<div class="header">
    <h2>Halo, Pasien 👋</h2>
    <a href="riwayat.php" class="btn">Lihat Riwayat Booking</a>
</div>

<div class="psikolog-grid">
    <?php while ($psikolog = $psikologs->fetch_assoc()) {
        $fotoPath = !empty($psikolog['foto']) && file_exists("../assets/foto_psikolog/" . $psikolog['foto']) 
            ? "../assets/foto_psikolog/" . $psikolog['foto'] 
            : "../assets/default-avatar.png";
    ?>
        <div class="card">
            <img src="<?= htmlspecialchars($fotoPath) ?>" alt="Foto <?= htmlspecialchars($psikolog['nama']) ?>">
            <h4><?= htmlspecialchars($psikolog['nama']) ?></h4>
            <p><strong>Spesialisasi:</strong> <?= htmlspecialchars($psikolog['spesialisasi']) ?></p>
            <p><strong>Harga:</strong> Rp<?= number_format($psikolog['harga'], 0, ',', '.') ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($psikolog['email']) ?></p>
            <a href="booking_form.php?id=<?= $psikolog['id'] ?>">Lihat Jadwal</a>
        </div>
    <?php } ?>
</div>
<script>
function toggleProfileMenu() {
    const menu = document.getElementById('profileMenu');
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
}

window.onclick = function(event) {
    const menu = document.getElementById('profileMenu');
    const avatar = document.querySelector('.profile-avatar');
    if (!avatar.contains(event.target)) {
        menu.style.display = 'none';
    }
}
</script>

</body>
</html>
