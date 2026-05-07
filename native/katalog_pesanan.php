<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header("Location: login.php");
    exit;
}

require_once 'config/database.php';
require_once 'models/Product.php';
$db = (new Database())->getConnection();

$product = new Product($db);
$stmt = $product->readAll();
$num = $stmt->rowCount();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pesanan Baru - Berkah Alam Memorial</title>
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
        
        /* Product Card Styles */
        .product-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            overflow: hidden;
            background: #fff;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .product-img {
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid #f0f0f0;
        }
        .btn-custom {
            background-color: #d4af37;
            color: #fff;
            border: none;
            border-radius: 30px;
            padding: 8px 20px;
            font-weight: 500;
        }
        .btn-custom:hover {
            background-color: #c5a028;
            color: #fff;
        }
        .price-tag {
            color: #d4af37;
            font-weight: 700;
            font-size: 1.1rem;
        }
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
                        <a href="dashboard.php" class="list-group-item list-group-item-action border-0">
                            <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard Utama
                        </a>
                        <a href="katalog_pesanan.php" class="list-group-item list-group-item-action active border-0">
                            <i class="bi bi-cart-plus me-2"></i> Buat Pesanan Baru
                        </a>
                        <a href="riwayat.php" class="list-group-item list-group-item-action border-0">
                            <i class="bi bi-clock-history me-2"></i> Riwayat Pesanan
                        </a>
                        <a href="index.php" class="list-group-item list-group-item-action border-0">
                            <i class="bi bi-shop me-2"></i> Lihat Halaman Depan
                        </a>
                        <a href="logout.php" class="list-group-item list-group-item-action border-0 text-danger mt-3">
                            <i class="bi bi-box-arrow-left me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Konten Utama: Katalog Pesanan -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="font-playfair fw-bold m-0">Pilih Model Batu Nisan</h3>
            </div>

            <div class="row g-4 mb-5">
                <?php
                if($num > 0) {
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                        extract($row);
                        ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card product-card h-100">
                                <div class="product-img p-0 overflow-hidden">
                                    <img src="uploads/<?php echo htmlspecialchars($image); ?>" onerror="this.src='https://images.unsplash.com/photo-1558500200-e17f0ec68b1a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'" class="w-100 h-100 object-fit-cover" alt="<?php echo htmlspecialchars($name); ?>">
                                </div>
                                <div class="card-body d-flex flex-column p-3">
                                    <h5 class="card-title font-playfair fw-bold mb-2"><?php echo htmlspecialchars($name); ?></h5>
                                    <p class="card-text text-muted flex-grow-1" style="font-size: 0.85rem; line-height: 1.5;"><?php echo htmlspecialchars(substr($description, 0, 80)) . '...'; ?></p>
                                    <hr class="my-2 text-muted opacity-25">
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <span class="price-tag">Rp <?php echo number_format($price, 0, ',', '.'); ?></span>
                                        <a href="pesan.php?id=<?php echo $id; ?>" class="btn btn-custom">Pilih Ini</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='col-12 text-center py-5'>
                            <div class='alert alert-warning d-inline-block'>Belum ada produk yang tersedia.</div>
                          </div>";
                }
                ?>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
