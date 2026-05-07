<?php require_once 'layouts/header.php'; ?>
<?php
require_once '../config/database.php';
$db = (new Database())->getConnection();

// Mengambil data statistik dasar
$total_products = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_orders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();

// Menghitung total pendapatan (hanya dari pesanan yang tidak di-cancel)
$total_revenue_query = $db->query("SELECT SUM(total_amount) FROM orders WHERE status != 'cancelled'")->fetchColumn();
$total_revenue = $total_revenue_query ? $total_revenue_query : 0;

$pending_orders = $db->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
?>

<!-- Statistik Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-muted text-uppercase mb-0" style="font-size: 0.8rem; font-weight: 600;">Total Produk</h6>
                    <div class="p-2 bg-primary bg-opacity-10 rounded text-primary">
                        <i class="bi bi-box-seam fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-0"><?php echo $total_products; ?></h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card bg-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-muted text-uppercase mb-0" style="font-size: 0.8rem; font-weight: 600;">Pesanan Baru (Pending)</h6>
                    <div class="p-2 bg-warning bg-opacity-10 rounded text-warning">
                        <i class="bi bi-cart-plus fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-0"><?php echo $pending_orders; ?></h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card bg-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-muted text-uppercase mb-0" style="font-size: 0.8rem; font-weight: 600;">Total Pesanan</h6>
                    <div class="p-2 bg-info bg-opacity-10 rounded text-info">
                        <i class="bi bi-receipt fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-0"><?php echo $total_orders; ?></h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card bg-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-muted text-uppercase mb-0" style="font-size: 0.8rem; font-weight: 600;">Pendapatan Kotor</h6>
                    <div class="p-2 bg-success bg-opacity-10 rounded text-success">
                        <i class="bi bi-cash-coin fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-0 text-success">Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- Welcome Message / Info Card -->
<div class="card border-0 shadow-sm rounded-4 mt-2">
    <div class="card-body p-5 text-center">
        <div class="mb-4 text-warning">
            <i class="bi bi-stars" style="font-size: 3rem;"></i>
        </div>
        <h4 class="fw-bold mb-3 font-playfair">Selamat Datang di Panel Admin Berkah Alam Memorial</h4>
        <p class="text-muted mb-4 mx-auto" style="max-width: 600px;">
            Sistem informasi penjualan batu nisan berbasis web. Melalui dashboard ini Anda dapat mengelola katalog produk, memantau detail pesanan beserta request custom ukiran pelanggan, serta memantau status pembayaran.
        </p>
        <p class="mb-0 text-muted" style="font-size: 0.9rem;">
            Gunakan navigasi menu di sebelah kiri untuk mengelola sistem.
        </p>
    </div>
</div>

<?php require_once 'layouts/footer.php'; ?>
