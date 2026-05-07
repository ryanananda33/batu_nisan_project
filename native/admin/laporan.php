<?php require_once 'layouts/header.php'; ?>
<?php
require_once '../config/database.php';
$db = (new Database())->getConnection();

// Filter berdasarkan status 'completed' atau semua
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'completed';

if ($filter == 'all') {
    $where = "";
    $title = "Semua Pesanan";
} else {
    $where = "WHERE o.status = 'completed'";
    $title = "Pesanan Selesai / Laporan Penjualan";
}

$query = "
    SELECT o.*, u.name as customer_name 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    $where
    ORDER BY o.order_date DESC
";
$stmt = $db->query($query);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_revenue = 0;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold m-0">Laporan Penjualan</h4>
    <div>
        <a href="laporan.php?filter=completed" class="btn btn-sm <?php echo $filter=='completed'?'btn-primary':'btn-outline-primary'; ?>">Penjualan Selesai</a>
        <a href="laporan.php?filter=all" class="btn btn-sm <?php echo $filter=='all'?'btn-primary':'btn-outline-primary'; ?>">Semua Pesanan</a>
        <button class="btn btn-sm btn-success ms-2" onclick="window.print()"><i class="bi bi-printer me-1"></i> Cetak PDF/Print</button>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4" id="printArea">
    <div class="card-body p-4">
        <div class="text-center mb-4 pb-3 border-bottom">
            <h4 class="fw-bold font-playfair">Laporan Berkah Alam Memorial</h4>
            <p class="text-muted mb-0"><?php echo $title; ?></p>
        </div>
        
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th width="5%">No</th>
                    <th>ID Pesanan</th>
                    <th>Tanggal</th>
                    <th>Nama Pelanggan</th>
                    <th>Status</th>
                    <th class="text-end">Total Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($reports) > 0): ?>
                    <?php 
                    $no = 1;
                    foreach($reports as $r): 
                        if($r['status'] != 'cancelled') {
                            $total_revenue += $r['total_amount'];
                        }
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $no++; ?></td>
                            <td>#ORD-<?php echo str_pad($r['id'], 4, "0", STR_PAD_LEFT); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($r['order_date'])); ?></td>
                            <td><?php echo htmlspecialchars($r['customer_name']); ?></td>
                            <td><?php echo strtoupper($r['status']); ?></td>
                            <td class="text-end fw-bold">Rp <?php echo number_format($r['total_amount'], 0, ',', '.'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center py-3">Tidak ada data untuk laporan ini.</td></tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="table-light fw-bold">
                    <td colspan="5" class="text-end">Total Pendapatan Terhitung (di luar Dibatalkan):</td>
                    <td class="text-end text-success fs-5">Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #printArea, #printArea * {
        visibility: visible;
    }
    #printArea {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .sidebar, .navbar-admin {
        display: none !important;
    }
    .main-wrapper {
        margin-left: 0 !important;
        padding: 0 !important;
    }
}
</style>

<?php require_once 'layouts/footer.php'; ?>
