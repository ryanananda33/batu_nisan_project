<?php
session_start();
// Proteksi halaman admin, harus login dan role admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Berkah Alam Memorial</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f4f6f9; 
            overflow-x: hidden;
        }
        
        /* Sidebar Styles */
        .sidebar { 
            min-height: 100vh; 
            background-color: #1e2125; /* Dark premium background */
            color: white; 
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            z-index: 1000;
        }
        .sidebar .brand { 
            font-family: 'Playfair Display', serif; 
            font-size: 1.5rem; 
            color: #d4af37; /* Gold */
            padding: 25px 20px; 
            text-align: center; 
            border-bottom: 1px solid rgba(255,255,255,0.1); 
            margin-bottom: 20px; 
            letter-spacing: 1px;
        }
        .sidebar-menu a { 
            color: #adb5bd; 
            text-decoration: none; 
            padding: 12px 20px; 
            display: block; 
            border-radius: 8px; 
            margin: 0 10px 5px 10px;
            transition: all 0.3s;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active { 
            background-color: rgba(255,255,255,0.1); 
            color: #fff; 
        }
        .sidebar-menu a i {
            margin-right: 10px;
            font-size: 1.1rem;
        }
        
        /* Main Content Styles */
        .main-wrapper { 
            margin-left: 250px; /* Same as sidebar width */
            padding: 20px; 
            min-height: 100vh;
        }
        .navbar-admin { 
            background-color: white; 
            box-shadow: 0 2px 10px rgba(0,0,0,.03); 
            padding: 15px 25px; 
            border-radius: 12px; 
            margin-bottom: 25px; 
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .page-title {
            font-weight: 600;
            color: #2b2b2b;
            margin: 0;
        }
        
        /* Cards */
        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar d-none d-md-block">
    <div class="brand">Berkah Alam Admin</div>
    <div class="sidebar-menu">
        <a href="index.php"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
        <a href="katalog.php"><i class="bi bi-box-seam"></i> Kelola Produk</a>
        <a href="pesanan.php"><i class="bi bi-cart-check"></i> Kelola Pesanan</a>
        <a href="laporan.php"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
        <hr style="border-color: rgba(255,255,255,0.1); margin: 20px 15px;">
        <a href="../index.php"><i class="bi bi-globe"></i> Lihat Website</a>
        <a href="../logout.php" class="text-danger mt-2"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </div>
</div>

<!-- Main Wrapper -->
<div class="main-wrapper">
    <!-- Top Navbar -->
    <div class="navbar-admin">
        <h4 class="page-title">Dashboard Overview</h4>
        <div class="user-info d-flex align-items-center">
            <span class="me-3 text-muted">Halo, <strong class="text-dark"><?php echo htmlspecialchars($_SESSION['name']); ?></strong></span>
            <i class="bi bi-person-circle fs-3 text-secondary"></i>
        </div>
    </div>
