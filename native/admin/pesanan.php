<?php require_once 'layouts/header.php'; ?>
<?php
require_once '../config/database.php';
$db = (new Database())->getConnection();

$msg = isset($_GET['msg']) ? $_GET['msg'] : '';

// Update Status Pesanan
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id'])) {
    $status = $_POST['status'];
    $order_id = $_POST['order_id'];
    $stmt = $db->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->execute([$status, $order_id]);
    echo "<script>window.location.href='pesanan.php?msg=status_updated';</script>";
    exit;
}

// Handle Hapus Pesanan
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $db->prepare("DELETE FROM orders WHERE id = ?");
    if($stmt->execute([$id])) {
        echo "<script>window.location.href='pesanan.php?msg=deleted';</script>";
        exit;
    }
}

// Ambil semua pesanan dengan data customer dan item pesanan
$query = "
    SELECT o.*, u.name as customer_name, u.email as customer_email 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    ORDER BY o.order_date DESC
";
$stmt = $db->query($query);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

function getStatusBadge($status) {
    switch($status) {
        case 'pending': return '<span class="badge bg-warning text-dark">Pending</span>';
        case 'paid': return '<span class="badge bg-info text-dark">Dibayar</span>';
        case 'processing': return '<span class="badge bg-primary">Diproses (Dibuat)</span>';
        case 'completed': return '<span class="badge bg-success">Selesai / Dikirim</span>';
        case 'cancelled': return '<span class="badge bg-danger">Dibatalkan</span>';
        default: return '<span class="badge bg-secondary">Unknown</span>';
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold m-0">Kelola Pesanan Masuk</h4>
</div>

<?php if($msg == 'status_updated'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Status pesanan berhasil diperbarui! <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php elseif($msg == 'deleted'): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        Data pesanan telah dihapus secara permanen! <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID Pesanan</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($orders) > 0): ?>
                        <?php foreach($orders as $o): ?>
                            <tr>
                                <td class="ps-4 fw-bold">#ORD-<?php echo str_pad($o['id'], 4, "0", STR_PAD_LEFT); ?></td>
                                <td class="text-muted"><?php echo date('d M Y, H:i', strtotime($o['order_date'])); ?></td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($o['customer_name'] ?? 'Unknown'); ?></div>
                                    <div class="small text-muted"><?php echo htmlspecialchars($o['customer_email'] ?? '-'); ?></div>
                                </td>
                                <td class="fw-bold">Rp <?php echo number_format($o['total_amount'], 0, ',', '.'); ?></td>
                                <td><?php echo getStatusBadge($o['status']); ?></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-dark me-1" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $o['id']; ?>">
                                        Detail & Status
                                    </button>
                                    <a href="pesanan.php?delete=<?php echo $o['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus pesanan ini secara permanen?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center py-4">Belum ada pesanan masuk.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal ditempatkan di LUAR table agar layout HTML tidak rusak -->
<?php foreach($orders as $o): ?>
<div class="modal fade" id="detailModal<?php echo $o['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Detail Pesanan #ORD-<?php echo str_pad($o['id'], 4, "0", STR_PAD_LEFT); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Informasi Pelanggan</h6>
                        <p class="mb-0 fw-bold"><?php echo htmlspecialchars($o['customer_name'] ?? 'Unknown'); ?></p>
                        <p class="mb-0 text-muted"><?php echo htmlspecialchars($o['customer_email'] ?? '-'); ?></p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6 class="text-muted mb-1">Waktu Pesanan</h6>
                        <p class="mb-0 fw-bold"><?php echo date('d F Y, H:i', strtotime($o['order_date'])); ?></p>
                    </div>
                </div>

                <h6 class="fw-bold border-bottom pb-2 mb-3">Item Pesanan (Custom Ukiran)</h6>
                <?php
                // Ambil order items untuk pesanan ini
                $item_stmt = $db->prepare("SELECT oi.*, p.name as product_name FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                $item_stmt->execute([$o['id']]);
                $items = $item_stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach($items as $item):
                ?>
                <div class="bg-light p-3 rounded mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-bold text-primary"><?php echo htmlspecialchars($item['product_name'] ?? 'Produk Dihapus'); ?> (x<?php echo $item['quantity']; ?>)</span>
                        <span class="fw-bold">Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></span>
                    </div>
                    
                    <div class="ps-3 border-start border-3 border-warning mt-2">
                        <div class="small text-muted mb-1">Detail Ukiran Nisan:</div>
                        <table class="table table-sm table-borderless mb-0">
                            <tr><td width="120" class="text-muted">Nama Almarhum</td><td>: <strong><?php echo htmlspecialchars($item['custom_name'] ?? '-'); ?></strong></td></tr>
                            <tr><td class="text-muted">Lahir</td><td>: <?php echo $item['custom_born_date'] ? date('d M Y', strtotime($item['custom_born_date'])) : '-'; ?></td></tr>
                            <tr><td class="text-muted">Wafat</td><td>: <?php echo $item['custom_died_date'] ? date('d M Y', strtotime($item['custom_died_date'])) : '-'; ?></td></tr>
                            <tr><td class="text-muted">Pesan/Doa</td><td>: <i>"<?php echo htmlspecialchars($item['custom_message'] ?? '-'); ?>"</i></td></tr>
                        </table>
                    </div>
                </div>
                <?php endforeach; ?>

                <div class="d-flex justify-content-between border-top pt-3 mt-3">
                    <h5 class="fw-bold">Total Pembayaran</h5>
                    <h5 class="fw-bold text-success">Rp <?php echo number_format($o['total_amount'], 0, ',', '.'); ?></h5>
                </div>
                
                <!-- Form Update Status -->
                <div class="bg-dark text-white p-3 rounded mt-4">
                    <h6 class="mb-3">Update Status Pesanan</h6>
                    <form method="post" action="pesanan.php" class="d-flex align-items-center">
                        <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                        <select name="status" class="form-select me-3" style="max-width: 250px;">
                            <option value="pending" <?php echo $o['status']=='pending'?'selected':''; ?>>Pending</option>
                            <option value="paid" <?php echo $o['status']=='paid'?'selected':''; ?>>Dibayar (Menunggu Proses)</option>
                            <option value="processing" <?php echo $o['status']=='processing'?'selected':''; ?>>Diproses (Sedang Dibuat)</option>
                            <option value="completed" <?php echo $o['status']=='completed'?'selected':''; ?>>Selesai / Dikirim</option>
                            <option value="cancelled" <?php echo $o['status']=='cancelled'?'selected':''; ?>>Dibatalkan</option>
                        </select>
                        <button type="submit" class="btn btn-warning">Update</button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php require_once 'layouts/footer.php'; ?>
