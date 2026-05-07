<?php
session_start();

// Proteksi agar halaman ini tidak bisa diakses langsung tanpa lewat proses pemesanan
if(!isset($_SESSION['success_order']) || !isset($_GET['order_id'])) {
    header("Location: index.php");
    exit;
}

$order_id = $_GET['order_id'];

// Hapus session agar jika direfresh tidak memproses ulang / tetap valid secara flow
unset($_SESSION['success_order']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - Berkah Alam Memorial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .success-card { background: white; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); text-align: center; padding: 50px; max-width: 500px; width: 100%; }
        .icon-wrapper { width: 100px; height: 100px; background-color: #e8f5e9; color: #4caf50; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; margin: 0 auto 30px; }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="success-card">
        <div class="icon-wrapper">
            <i class="bi bi-check-lg"></i>
        </div>
        <h2 class="font-playfair fw-bold mb-3">Pesanan Berhasil!</h2>
        <p class="text-muted mb-4">Terima kasih telah mempercayakan pembuatan nisan kepada Berkah Alam Memorial. Pesanan Anda telah masuk ke dalam sistem kami.</p>
        
        <div class="bg-light p-3 rounded mb-4 border border-dashed text-start">
            <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                <span class="text-muted small">Nomor Pesanan:</span>
                <span class="fw-bold text-dark">#ORD-<?php echo str_pad($order_id, 4, "0", STR_PAD_LEFT); ?></span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted small">Metode Pembayaran:</span>
                <span class="fw-bold text-primary"><?php echo isset($_SESSION['payment_method']) ? htmlspecialchars($_SESSION['payment_method']) : 'Transfer Bank'; ?></span>
            </div>
        </div>
        
        <p class="small text-muted mb-4">
            Silakan lakukan pembayaran sesuai metode yang Anda pilih. Anda dapat melihat detail lebih lanjut atau mengunggah bukti transfer di menu "Riwayat Pesanan" (Coming Soon).
        </p>
        
        <a href="index.php" class="btn btn-dark rounded-pill px-4 py-2">Kembali ke Beranda</a>
    </div>
</div>

</body>
</html>
