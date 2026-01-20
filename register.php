<?php
include 'koneksi.php';

$alert = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email      = $_POST['email'];
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama       = $_POST['nama'];
    $no_hp      = $_POST['no_hp'];
    $kelamin    = $_POST['kelamin'];

    // Validasi email harus @gmail.com
    if (!preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/', $email)) {
        $alert = '<div class="alert error">Email harus menggunakan domain @gmail.com</div>';
    } else {
        $check = $conn->query("SELECT * FROM users WHERE email='$email'");
        if ($check->num_rows == 0) {
            // Simpan ke tabel users
            $conn->query("INSERT INTO users (email, password, role) VALUES ('$email', '$password', 'pasien')");
            $user_id = $conn->insert_id;

            // Simpan ke tabel pasien
            $conn->query("INSERT INTO pasien (user_id, nama, no_hp, kelamin, email) VALUES ($user_id, '$nama', '$no_hp', '$kelamin', '$email')");

            $alert = '<div class="alert success">Registrasi berhasil! Silakan <a href="login.php">Login di sini</a>.</div>';
        } else {
            $alert = '<div class="alert error">Email sudah terdaftar. Silakan gunakan email lain.</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #d4f9d4, #b6e8b6);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 500px;
        }

        h2 {
            text-align: center;
            color: #2c6e2c;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
            color: #4e684e;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #cde8cd;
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
            margin-top: 25px;
            cursor: pointer;
            font-weight: 600;
        }

        button:hover {
            background-color: #388e3c;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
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

        .alert a {
            color: #2e7d32;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Register Pasien</h2>
        <?php if (!empty($alert)) echo $alert; ?>
        <form method="post">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>

            <label>No. HP</label>
            <input type="text" name="no_hp" required>

            <label>Jenis Kelamin</label>
            <select name="kelamin" required>
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Rather not to Say">Rather not to Say</option>
            </select>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>

