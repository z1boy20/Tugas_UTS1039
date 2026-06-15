<?php
// Memulai session untuk menyimpan status login
session_start();

// Jika user sudah login sebelumnya, langsung lempar ke index.php
if (isset($_SESSION['sudah_login'])) {
    header('Location: index.php');
    exit;
}

$pesan_error = "";

// Memproses data ketika tombol login ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // --- PENGATURAN AKUN UTS ---
    // Silakan ganti username dan password di bawah ini sesuai keinginanmu
    if ($username === 'admin' && $password === '12345') {
        
        // Set session tanda bahwa user berhasil masuk
        $_SESSION['sudah_login'] = true;
        $_SESSION['username'] = $username;

        // Alihkan ke halaman utama web (index.php)
        header('Location: index.php');
        exit;
    } else {
        $pesan_error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UTS Web</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        }

        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 400px;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-2px);
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-header h2 {
            color: #1a1a1a;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .login-header p {
            color: #8c8c8c;
            font-size: 0.9rem;
            margin-top: 0.4rem;
        }

        .error-message {
            color: #ff3333;
            font-size: 0.85rem;
            margin-bottom: 1rem;
            text-align: center;
            font-weight: 500;
            background-color: #ffe6e6;
            padding: 0.5rem;
            border-radius: 6px;
        }

        .input-group {
            margin-bottom: 1.5rem;
        }

        .input-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #4a4a4a;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .input-group input {
            width: 100%;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            outline: none;
            background-color: #f9fbfd;
            transition: all 0.2s ease;
        }

        .input-group input:focus {
            border-color: #0066ff;
            background-color: #ffffff;
            box-shadow: 0 0 0 4px rgba(0, 102, 255, 0.1);
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 1.5rem;
        }

        .form-actions a {
            color: #0066ff;
            font-size: 0.8rem;
            text-decoration: none;
            font-weight: 500;
        }

        .btn-login {
            width: 100%;
            padding: 0.85rem;
            background-color: #0066ff;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-login:hover {
            background-color: #0052cc;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <h2>Selamat Datang</h2>
            <p>Silakan masuk ke akun UTS Anda</p>
        </div>

        <?php if (!empty($pesan_error)): ?>
            <div class="error-message"><?php echo $pesan_error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" required autocomplete="off">
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="form-actions">
                <a href="#">Lupa Password?</a>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>
    </div>

</body>
</html>