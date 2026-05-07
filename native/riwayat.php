<?php
session_start();

// Wajib Login sebagai customer
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header("Location: login.php");
    exit;
}

require_once 'config/database.php';
$db = (new Database())->getConnection();
$user_id = $_SESSION['user_id'];

$msg = "";
$err = "";

// Handle Edit Pesanan
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_order_item_id'])) {
    $item_id = $_POST['edit_order_item_id'];
    $custom_name = trim($_POST['custom_name']);
    $custom_born_date = !empty($_POST['custom_born_date']) ? $_POST['custom_born_date'] : null;
    $custom_died_date = !empty($_POST['custom_died_date']) ? $_POST['custom_died_date'] : null;
    $custom_message = trim($_POST['custom_message']);

    // Verifikasi kepemilikan pesanan dan status masih 'pending'
    $stmt_check = $db->prepare("SELECT o.status FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.id = ? AND o.user_id = ?");
    $stmt_check->execute([$item_id, $user_id]);
    $order = $stmt_check->fetch(PDO::FETCH_ASSOC);

    if($order && $order['status'] == 'pending') {
        $stmt_update = $db->prepare("UPDATE order_items SET custom_name=?, custom_born_date=?, custom_died_date=?, custom_message=? WHERE id=?");
        if($stmt_update->execute([$custom_name, $custom_born_date, $custom_died_date, $custom_message, $item_id])) {
            $msg = "Data ukiran pesanan berhasil diperbarui.";
        }
    } else {
        $err = "Pesanan gagal diperbarui. Status pesanan mungkin sudah diproses oleh Admin.";
    }
}

// Ambil semua pesanan
$query = "
    SELECT o.id as order_id, o.order_date, o.total_amount, o.status, o.payment_receipt, 
           oi.id as item_id, oi.custom_name, oi.custom_born_date, oi.custom_died_date, oi.custom_message, 
           p.name as product_name, p.image 
    FROM orders o 
    JOIN order_items oi ON o.id = oi.order_id 
    LEFT JOIN products p ON oi.product_id = p.id 
    WHERE o.user_id = ? 
    ORDER BY o.order_date DESC
";
$stmt = $db->prepare($query);
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

function getStatusBadge($status) {
    switch($status) {
        case 'pending': return '<span class="badge bg-warning text-dark px-3 py-2">Menunggu Pembayaran</span>';
        case 'paid': return '<span class="badge bg-info text-dark px-3 py-2">Dibayar (Menunggu Diproses)</span>';
        case 'processing': return '<span class="badge bg-primary px-3 py-2">Sedang Diproduksi / Diukir</span>';
        case 'completed': return '<span class="badge bg-success px-3 py-2">Selesai / Dikirim</span>';
        case 'cancelled': return '<span class="badge bg-danger px-3 py-2">Dibatalkan</span>';
        default: return '<span class="badge bg-secondary px-3 py-2">Unknown</span>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Berkah Alam Memorial</title>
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
        
        .order-card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-bottom: 20px; }
        .order-header { background-color: #fff; padding: 15px 20px; border-bottom: 1px solid #f0f0f0; border-radius: 12px 12px 0 0; }
        .order-body { background-color: #fff; padding: 20px; border-radius: 0 0 12px 12px; }
        .product-img { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; }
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
                        <a href="katalog_pesanan.php" class="list-group-item list-group-item-action border-0">
                            <i class="bi bi-cart-plus me-2"></i> Buat Pesanan Baru
                        </a>
                        <a href="riwayat.php" class="list-group-item list-group-item-action active border-0">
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

        <!-- Konten Utama Riwayat -->
        <div class="col-md-9">
            <h3 class="font-playfair fw-bold mb-4">Riwayat Pesanan Anda</h3>

            <?php if(!empty($msg)): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
                    <?php echo $msg; ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if(!empty($err)): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-4" role="alert">
                    <?php echo $err; ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(count($orders) > 0): ?>
                <?php foreach($orders as $o): ?>
                    <div class="card order-card">
                        <div class="order-header d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted small d-block">ID Pesanan: #ORD-<?php echo str_pad($o['order_id'], 4, "0", STR_PAD_LEFT); ?></span>
                                <span class="fw-bold">Tanggal: <?php echo date('d M Y, H:i', strtotime($o['order_date'])); ?></span>
                            </div>
                            <div class="text-end">
                                <?php echo getStatusBadge($o['status']); ?>
                            </div>
                        </div>
                        <div class="order-body">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center text-md-start mb-3 mb-md-0">
                                    <?php if($o['image'] != 'default.jpg' && file_exists('uploads/'.$o['image'])): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($o['image']); ?>" class="product-img" alt="Product">
                                    <?php else: ?>
                                        <div class="bg-light d-inline-flex align-items-center justify-content-center text-muted" style="width: 100px; height: 100px; border-radius: 8px;">IMG</div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-7">
                                    <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($o['product_name']); ?></h5>
                                    <div class="bg-light p-3 rounded" style="border-left: 3px solid #d4af37;">
                                        <p class="mb-1 small"><strong>Diukir untuk:</strong> <?php echo htmlspecialchars($o['custom_name']); ?></p>
                                        <p class="mb-1 small"><strong>Tgl Lahir:</strong> <?php echo $o['custom_born_date'] ? date('d/m/Y', strtotime($o['custom_born_date'])) : '-'; ?> | <strong>Tgl Wafat:</strong> <?php echo $o['custom_died_date'] ? date('d/m/Y', strtotime($o['custom_died_date'])) : '-'; ?></p>
                                        <p class="mb-0 small text-muted font-italic">"<?php echo htmlspecialchars($o['custom_message']); ?>"</p>
                                    </div>
                                    <p class="mt-2 mb-0 small text-muted">Metode Pembayaran: <strong><?php echo htmlspecialchars($o['payment_receipt']); ?></strong></p>
                                </div>
                                <div class="col-md-3 text-md-end mt-3 mt-md-0 border-start ps-md-4">
                                    <p class="text-muted small mb-1">Total Belanja</p>
                                    <h4 class="fw-bold text-success mb-3">Rp <?php echo number_format($o['total_amount'], 0, ',', '.'); ?></h4>
                                    
                                    <?php if($o['status'] == 'pending'): ?>
                                        <button type="button" class="btn btn-outline-warning w-100 mb-2 rounded-pill" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $o['item_id']; ?>">
                                            <i class="bi bi-pencil-square me-1"></i> Edit Ukiran
                                        </button>
                                        <small class="text-muted d-block text-center" style="font-size: 0.75rem;">(Edit sebelum diproses)</small>
                                    <?php elseif($o['status'] == 'processing'): ?>
                                        <div class="alert alert-primary p-2 text-center small mb-0 rounded-3">Sedang dipahat oleh pengrajin.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Edit Pesanan -->
                    <?php if($o['status'] == 'pending'): ?>
                    <div class="modal fade" id="editModal<?php echo $o['item_id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <form class="modal-content border-0 rounded-4 shadow" method="post" action="riwayat.php">
                                <div class="modal-header border-0 pb-0">
                                    <h5 class="modal-title fw-bold">Edit Data Ukiran Nisan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body pt-3">
                                    <div class="alert alert-info py-2 small border-0 bg-info bg-opacity-10 text-info">Perubahan hanya bisa dilakukan sebelum status pesanan diproses oleh admin.</div>
                                    
                                    <input type="hidden" name="edit_order_item_id" value="<?php echo $o['item_id']; ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Nama Almarhum/Almarhumah</label>
                                        <input type="text" class="form-control" name="custom_name" value="<?php echo htmlspecialchars($o['custom_name']); ?>" required>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label class="form-label small fw-bold">Tgl Lahir</label>
                                            <input type="date" class="form-control" name="custom_born_date" value="<?php echo $o['custom_born_date']; ?>">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small fw-bold">Tgl Wafat</label>
                                            <input type="date" class="form-control" name="custom_died_date" value="<?php echo $o['custom_died_date']; ?>" required>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Pesan Tambahan (Opsional)</label>
                                        <textarea class="form-control" name="custom_message" rows="2"><?php echo htmlspecialchars($o['custom_message']); ?></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 pt-0">
                                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-warning rounded-pill px-4">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>

                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5 bg-white rounded-4 shadow-sm border-0">
                    <i class="bi bi-cart-x text-muted" style="font-size: 4rem;"></i>
                    <h4 class="mt-3 text-muted font-playfair">Belum ada pesanan</h4>
                    <p class="text-muted">Anda belum melakukan pemesanan apapun.</p>
                    <a href="katalog_pesanan.php" class="btn btn-dark rounded-pill px-4 mt-2">Mulai Belanja</a>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
