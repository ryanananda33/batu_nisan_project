<?php
session_start();
require_once 'config/database.php';

// Wajib Login untuk memesan
if(!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_url'] = "pesan.php?id=" . (isset($_GET['id']) ? $_GET['id'] : '');
    header("Location: login.php");
    exit;
}

$db = (new Database())->getConnection();

if(!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$product_id = $_GET['id'];
$stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$product) {
    header("Location: index.php");
    exit;
}

// Proses form pemesanan
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $payment_method = $_POST['payment_method']; // Menangkap metode pembayaran
    
    // 1. Buat Data Pesanan (Order) Utama
    $total_amount = $product['price']; 
    // Menyimpan metode pembayaran ke payment_receipt untuk sementara jika DB belum di alter
    // Di sistem nyata, kita akan menambah kolom payment_method di tabel orders
    $stmt_order = $db->prepare("INSERT INTO orders (user_id, total_amount, status, payment_receipt) VALUES (?, ?, 'pending', ?)");
    $stmt_order->execute([$user_id, $total_amount, $payment_method]);
    $order_id = $db->lastInsertId();
    
    // 2. Simpan Detail Custom Tulisan Nisan (Order Items)
    $custom_name = trim($_POST['custom_name']);
    $custom_born_date = !empty($_POST['custom_born_date']) ? $_POST['custom_born_date'] : null;
    $custom_died_date = !empty($_POST['custom_died_date']) ? $_POST['custom_died_date'] : null;
    $custom_message = trim($_POST['custom_message']);
    
    $stmt_item = $db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, custom_name, custom_born_date, custom_died_date, custom_message) VALUES (?, ?, 1, ?, ?, ?, ?, ?)");
    $stmt_item->execute([$order_id, $product_id, $product['price'], $custom_name, $custom_born_date, $custom_died_date, $custom_message]);
    
    // 3. Redirect ke halaman sukses
    $_SESSION['success_order'] = true;
    $_SESSION['payment_method'] = $payment_method;
    header("Location: sukses.php?order_id=".$order_id);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Pesanan - Berkah Alam Memorial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .font-playfair { font-family: 'Playfair Display', serif; }
        .checkout-card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .product-preview { background: #1a1a1a; color: white; border-radius: 15px 0 0 15px; padding: 40px; }
        .btn-custom { background-color: #d4af37; color: white; border: none; font-weight: 500; }
        .btn-custom:hover { background-color: #c5a028; color: white; }
        @media (max-width: 768px) {
            .product-preview { border-radius: 15px 15px 0 0; }
        }
    </style>
</head>
<body class="py-5">

<div class="container">
    <a href="katalog_pesanan.php" class="text-decoration-none text-muted mb-4 d-inline-block">&larr; Batal & Kembali ke Katalog</a>
    
    <div class="card checkout-card overflow-hidden">
        <div class="row g-0">
            <!-- Sisi Kiri: Preview Produk -->
            <div class="col-md-5 product-preview d-flex flex-column justify-content-center">
                <h3 class="font-playfair text-warning mb-4">Ringkasan Pesanan</h3>
                <div class="text-center bg-dark bg-opacity-50 p-4 rounded mb-4" style="border: 1px dashed rgba(255,255,255,0.2);">
                    <?php if($product['image'] != 'default.jpg' && file_exists('uploads/'.$product['image'])): ?>
                        <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="Img" style="width: 150px; height: 150px; object-fit: cover; border-radius: 10px; margin-bottom: 15px;">
                    <?php else: ?>
                        <i class="text-muted d-block mb-2">Simulasi Bentuk</i>
                    <?php endif; ?>
                    <h5 class="font-playfair fw-bold mt-2"><?php echo htmlspecialchars($product['name']); ?></h5>
                </div>
                <div class="mb-4 text-white-50 small">
                    <p class="mb-1"><strong>Pemesan:</strong> <?php echo htmlspecialchars($_SESSION['name']); ?></p>
                    <p class="mb-1"><strong>Deskripsi:</strong> <?php echo htmlspecialchars($product['description']); ?></p>
                </div>
                <hr class="border-secondary">
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <span class="fs-5 text-white-50">Total Pembayaran</span>
                    <h3 class="font-playfair text-warning mb-0">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></h3>
                </div>
            </div>
            
            <!-- Sisi Kanan: Form Data Custom -->
            <div class="col-md-7 p-4 p-md-5">
                <h4 class="font-playfair fw-bold mb-4">Lengkapi Data Pemesanan</h4>
                
                <form action="pesan.php?id=<?php echo $product_id; ?>" method="post">
                    
                    <h6 class="text-primary fw-bold mb-3 mt-2">1. Data Almarhum/Almarhumah (Untuk Diukir)</h6>
                    <div class="mb-3">
                        <label class="form-label small">Nama yang Diukir (Mendiang)</label>
                        <input type="text" class="form-control border-secondary" name="custom_name" required placeholder="Cth: H. Ahmad bin Fulan">
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label small">Tanggal Lahir (Opsional)</label>
                            <input type="date" class="form-control" name="custom_born_date">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Tanggal Wafat</label>
                            <input type="date" class="form-control" name="custom_died_date" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label small">Pesan Tambahan / Doa di Nisan (Opsional)</label>
                        <textarea class="form-control" name="custom_message" rows="2" placeholder="Cth: Tenang di alam sana, doa kami menyertaimu."></textarea>
                    </div>

                    <h6 class="text-primary fw-bold mb-3 mt-4">2. Pilih Metode Pembayaran</h6>
                    <div class="mb-4">
                        <select class="form-select border-secondary" name="payment_method" required>
                            <option value="">-- Silakan Pilih Bank / E-Wallet --</option>
                            <option value="BCA">Transfer Bank BCA - 1234567890</option>
                            <option value="Mandiri">Transfer Bank Mandiri - 0987654321</option>
                            <option value="GoPay">GoPay - 081234567890</option>
                            <option value="OVO">OVO - 081234567890</option>
                            <option value="Cash">Bayar di Tempat (Cash)</option>
                        </select>
                    </div>
                    
                    <div class="d-grid mt-5">
                        <button type="submit" class="btn btn-custom btn-lg rounded-pill">Konfirmasi & Buat Pesanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
