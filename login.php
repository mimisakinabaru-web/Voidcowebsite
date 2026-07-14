<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM tabel_user WHERE username = '$username'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        // Validasi kecocokan hash password
        if (password_verify($password, $data['password'])) {
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
            
            echo "<script>alert('Akses Diberikan! Selamat datang kembali, " . $data['nama_lengkap'] . "'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Kredensial tidak valid. Password salah!'); window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan di basis data!'); window.location='login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - VOIDCO</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700;900&display=swap');

        :root {
            --bg-dark: #070314;
            --primary-neon: #B14AED;
            --accent-pink: #FF007A;
            --text-main: #F8F9FA;
            --text-dim: #9E8DB3;
        }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: 
                radial-gradient(circle at top right, rgba(255, 0, 122, 0.15), transparent 40%),
                radial-gradient(circle at bottom left, rgba(177, 74, 237, 0.15), transparent 40%);
        }

        .auth-box {
            background: rgba(20, 10, 35, 0.6);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 0, 122, 0.3);
            padding: 40px;
            border-radius: 24px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5), inset 0 0 20px rgba(255, 0, 122, 0.1);
            text-align: center;
        }

        .auth-box h2 {
            margin: 0 0 5px 0;
            font-size: 32px;
            font-weight: 900;
            background: linear-gradient(to right, #fff, var(--accent-pink));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .auth-box p {
            color: var(--text-dim);
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-grup {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-grup label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-main);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-grup input {
            width: 100%;
            padding: 15px;
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 12px;
            font-family: inherit;
            box-sizing: border-box;
            transition: 0.3s;
        }

        .form-grup input:focus {
            outline: none;
            border-color: var(--accent-pink);
            box-shadow: 0 0 15px rgba(255, 0, 122, 0.3);
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(45deg, var(--accent-pink), var(--primary-neon));
            color: white;
            border: none;
            border-radius: 30px;
            font-weight: 900;
            font-family: inherit;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            box-shadow: 0 5px 20px rgba(177, 74, 237, 0.4);
            transform: translateY(-2px);
        }

        .link-bawah {
            display: block;
            margin-top: 25px;
            color: var(--text-dim);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: 0.3s;
        }

        .link-bawah:hover {
            color: var(--accent-pink);
        }
    </style>
</head>
<body>

<div class="auth-box">
    <h2>PORTAL LOGIN</h2>
    <p>Enter your credentials to access.</p>
    
    <form action="" method="POST">
        <div class="form-grup">
            <label>Username</label>
            <input type="text" name="username" required autocomplete="off">
        </div>
        <div class="form-grup">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" name="login" class="btn-submit">Masuk Sistem</button>
    </form>
    
    <a href="register.php" class="link-bawah">Belum bergabung? Daftar di sini &rarr;</a>
    <a href="index.php" class="link-bawah" style="margin-top: 10px; opacity: 0.6;">&larr; Kembali ke Beranda</a>
</div>

</body>
</html>
