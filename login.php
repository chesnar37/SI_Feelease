<?php
session_start();
include 'koneksi.php';

$passwordError = '';
$emailValue = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $emailValue = htmlspecialchars($email);

    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header('Location: admin/dashboardadmin.php');
                exit();
            } elseif ($user['role'] == 'psikolog') {
                header('Location: psikolog/dashboardpsi.php');
                exit();
            } elseif ($user['role'] == 'pasien') {
                header('Location: pasien/dashboarduser.php');
                exit();
            } else {
                $passwordError = 'Role tidak dikenali.';
            }
        } else {
            $passwordError = 'Password salah.';
        }
    } else {
        $passwordError = 'Email tidak ditemukan.';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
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
            max-width: 450px;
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

        input {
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

        p {
            text-align: center;
            margin-top: 15px;
        }

        a {
            color: #2c6e2c;
            text-decoration: none;
            font-weight: 600;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .alert.error {
            background-color: #fdecea;
            color: #c62828;
            border: 1px solid #e57373;
        }
        .input-error {
            margin-top: 6px;
            color: #c62828;
            font-size: 16px;
        }

    </style>
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <?php if (!empty($alert)) echo $alert; ?>
        <form method="post">
            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <?php if (!empty($passwordError)): ?>
            <div class="input-error"><?= $passwordError ?></div>
            <?php endif; ?>

            <button type="submit">Login</button>
        </form>
        <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
</body>
</html>
