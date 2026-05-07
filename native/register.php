<?php
session_start();

if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require_once 'config/database.php';
$db = (new Database())->getConnection();

$reg_msg = "";
$reg_err = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if($password !== $confirm_password) {
        $reg_err = "Konfirmasi password tidak cocok!";
    } else {
        // Cek apakah email sudah ada
        $stmt_check = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt_check->execute([$email]);
        if($stmt_check->rowCount() > 0) {
            $reg_err = "Email sudah terdaftar! Silakan gunakan email lain atau login.";
        } else {
            // Register user baru sesuai role yang dipilih
            $role = isset($_POST['role']) && $_POST['role'] == 'admin' ? 'admin' : 'customer';
            $hash_pass = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            if($stmt->execute([$name, $email, $hash_pass, $role])) {
                $reg_msg = "Registrasi berhasil sebagai " . strtoupper($role) . "! Silakan login.";
            } else {
                $reg_err = "Terjadi kesalahan sistem saat mendaftar.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Berkah Alam Memorial</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(rgba(26, 26, 26, 0.8), rgba(26, 26, 26, 0.9)), url('https://images.unsplash.com/photo-1598255959981-2292f72dc6ce?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
        }
        .login-card {
            background: #ffffff;
            border: none;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow: hidden;
            width: 100%;
            max-width: 500px;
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
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="login-card">
        <div class="login-header">
            <h2>Berkah Alam Memorial</h2>
            <p class="text-white-50 mt-2 mb-0" style="font-size: 0.9rem;">Buat Akun Pelanggan Baru</p>
        </div>
        <div class="login-body">
            <h4 class="mb-4 fw-bold text-center">Form Registrasi</h4>
            
            <?php if(!empty($reg_err)): ?>
                <div class="alert alert-danger" role="alert"><?php echo $reg_err; ?></div>
            <?php endif; ?>
            
            <?php if(!empty($reg_msg)): ?>
                <div class="alert alert-success" role="alert">
                    <?php echo $reg_msg; ?><br>
                    <a href="login.php" class="fw-bold text-success text-decoration-underline mt-2 d-inline-block">Klik di sini untuk Login</a>
                </div>
            <?php else: ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="name" required placeholder="Masukkan nama Anda">
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Email</label>
                    <input type="email" class="form-control" name="email" required placeholder="Masukkan email aktif">
                </div>
                <div class="mb-3">
                    <label class="form-label">Daftar Sebagai (Role)</label>
                    <select name="role" class="form-select border-secondary">
                        <option value="customer">Customer </option>
                        <option value="admin">Admin </option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required placeholder="Buat password">
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Konfirmasi</label>
                        <input type="password" class="form-control" name="confirm_password" required placeholder="Ulangi password">
                    </div>
                </div>
                <button type="submit" class="btn btn-custom">Daftar Sekarang</button>
            </form>
            
            <?php endif; ?>
            
            <div class="text-center mt-4">
                <p class="text-muted">Sudah punya akun? <a href="login.php" class="text-dark fw-bold">Login di sini</a></p>
                <a href="index.php" class="text-muted text-decoration-none" style="font-size: 0.9rem;">&larr; Kembali ke Katalog</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
