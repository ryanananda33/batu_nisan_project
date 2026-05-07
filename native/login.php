<?php
session_start();

// Jika sudah login, redirect sesuai role
if(isset($_SESSION['user_id'])) {
    if($_SESSION['role'] == 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

require_once 'config/database.php';
require_once 'models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$login_err = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user->email = $_POST['email'];
    $user->password = $_POST['password'];
    
    if($user->login()) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['name'] = $user->name;
        $_SESSION['role'] = $user->role;
        
        if($user->role == 'admin') {
            header("Location: admin/index.php");
        } else {
            if(isset($_SESSION['redirect_url'])) {
                $url = $_SESSION['redirect_url'];
                unset($_SESSION['redirect_url']);
                header("Location: " . $url);
            } else {
                header("Location: index.php");
            }
        }
        exit;
    } else {
        $login_err = "Email atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Berkah Alam Memorial</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(rgba(26, 26, 26, 0.8), rgba(26, 26, 26, 0.9)), url('https://images.unsplash.com/photo-1598255959981-2292f72dc6ce?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #ffffff;
            border: none;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow: hidden;
            width: 100%;
            max-width: 450px;
        }
        .login-header {
            background: #1a1a1a;
            color: #d4af37; /* Gold */
            padding: 30px;
            text-align: center;
        }
        .login-header h2 {
            font-family: 'Playfair Display', serif;
            margin: 0;
            font-weight: 700;
        }
        .login-body {
            padding: 40px 30px;
        }
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #d4af37;
        }
        .btn-custom {
            background-color: #d4af37;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: 500;
            width: 100%;
            transition: 0.3s;
        }
        .btn-custom:hover {
            background-color: #c5a028;
        }
        .back-link {
            color: #6c757d;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-block;
            margin-top: 20px;
        }
        .back-link:hover {
            color: #1a1a1a;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="login-card">
        <div class="login-header">
            <h2>Berkah Alam Memorial</h2>
            <p class="text-white-50 mt-2 mb-0" style="font-size: 0.9rem;">Sistem Manajemen Pemesanan</p>
        </div>
        <div class="login-body">
            <h4 class="mb-4 fw-bold text-center">Silakan Login</h4>
            
            <?php if(!empty($login_err)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $login_err; ?>
                </div>
            <?php endif; ?>

          

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" class="form-control" id="email" name="email" required placeholder="Masukkan email Anda">
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required placeholder="Masukkan password">
                </div>
                <button type="submit" class="btn btn-custom">Masuk ke Sistem</button>
            </form>
            <div class="text-center mt-4">
                <p class="text-muted mb-2">Belum punya akun? <a href="register.php" class="text-dark fw-bold">Daftar sekarang</a></p>
                <a href="index.php" class="back-link">&larr; Kembali ke Katalog</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
