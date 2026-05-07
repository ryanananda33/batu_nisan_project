<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header("Location: login.php");
    exit;
}

require_once 'config/database.php';
$db = (new Database())->getConnection();
$user_id = $_SESSION['user_id'];

// Hitung statistik pesanan
$stmt1 = $db->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
$stmt1->execute([$user_id]);
$total_orders = $stmt1->fetchColumn();

$stmt2 = $db->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status IN ('pending', 'paid', 'processing')");
$stmt2->execute([$user_id]);
$active_orders = $stmt2->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan - Berkah Alam Memorial</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .font-playfair { font-family: 'Playfair Display', serif; }
        .sidebar-menu .list-group-item.active { background-color: #d4af37; border-color: #d4af37; color: white; }
        .sidebar-menu .list-group-item { color: #495057; font-weight: 500; padding: 12px 20px; transition: 0.2s; }
        .sidebar-menu .list-group-item:hover:not(.active) { background-color: #f1f3f5; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand font-playfair fs-4" href="index.php">Berkah Alam Memorial</a>
  </div>
</nav>

<div class="container py-5">
    <div class="row">
        <!-- Sidebar Dashboard -->
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="p-4 border-bottom text-center bg-white rounded-top-4">
                        <i class="bi bi-person-circle text-secondary" style="font-size: 3.5rem;"></i>
                        <h5 class="fw-bold mt-2 mb-0"><?php echo htmlspecialchars($_SESSION['name']); ?></h5>
                        <span class="badge bg-light text-dark mt-2 border">Akun Pelanggan</span>
                    </div>
                    <div class="list-group list-group-flush rounded-bottom-4 sidebar-menu">
                        <a href="dashboard.php" class="list-group-item list-group-item-action active border-0">
                            <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard Utama
                        </a>
                        <a href="katalog_pesanan.php" class="list-group-item list-group-item-action border-0">
                            <i class="bi bi-cart-plus me-2"></i> Buat Pesanan Baru
                        </a>
                        <a href="riwayat.php" class="list-group-item list-group-item-action border-0">
                            <i class="bi bi-clock-history me-2"></i> Riwayat Pesanan
                        </a>
                        <a href="index.php" class="list-group-item list-group-item-action border-0">
                            <i class="bi bi-shop me-2"></i> Kembali Belanja
                        </a>
                        <a href="logout.php" class="list-group-item list-group-item-action border-0 text-danger mt-3">
                            <i class="bi bi-box-arrow-left me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Konten Utama Dashboard -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="font-playfair fw-bold m-0">Ringkasan Akun Anda</h3>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4" style="background: linear-gradient(135deg, #1a1a1a 0%, #343a40 100%); color: white;">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 mb-1">Pesanan Aktif / Diproses</h6>
                                <h2 class="display-5 fw-bold mb-0 text-warning"><?php echo $active_orders; ?></h2>
                            </div>
                            <i class="bi bi-arrow-repeat text-white-50" style="font-size: 3rem;"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 bg-white">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Riwayat Pesanan</h6>
                                <h2 class="display-5 fw-bold mb-0 text-dark"><?php echo $total_orders; ?></h2>
                            </div>
                            <i class="bi bi-check-circle text-success opacity-50" style="font-size: 3rem;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 text-center border-top border-warning border-4">
                <h5 class="fw-bold mb-3">Selamat Datang di Panel Pelanggan</h5>
                <p class="text-muted mb-4">Melalui dashboard ini, Anda dapat memantau status pembuatan batu nisan yang Anda pesan secara real-time, serta mengedit detail ukiran sebelum pesanan mulai dikerjakan oleh pengrajin kami.</p>
                <a href="riwayat.php" class="btn btn-outline-dark rounded-pill px-4">Lihat Riwayat Pesanan &rarr;</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
