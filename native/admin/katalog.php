<?php require_once 'layouts/header.php'; ?>
<?php
require_once '../config/database.php';
$db = (new Database())->getConnection();

// Notifikasi
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';

// Handle Hapus Produk
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Ambil info gambar lama untuk dihapus filenya
    $stmtImg = $db->prepare("SELECT image FROM products WHERE id = ?");
    $stmtImg->execute([$id]);
    $imgData = $stmtImg->fetch(PDO::FETCH_ASSOC);
    if($imgData && $imgData['image'] != 'default.jpg' && file_exists('../uploads/'.$imgData['image'])) {
        unlink('../uploads/'.$imgData['image']);
    }

    $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
    if($stmt->execute([$id])) {
        echo "<script>window.location.href='katalog.php?msg=deleted';</script>";
        exit;
    }
}

// Handle Tambah / Edit Produk dengan Upload File
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    
    $image = !empty($_POST['old_image']) ? $_POST['old_image'] : 'default.jpg'; 
    
    // Proses Upload Gambar Asli
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/";
        // Buat folder jika belum ada
        if(!file_exists($target_dir)) { 
            mkdir($target_dir, 0777, true); 
        }
        
        $file_ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        // Validasi ekstensi
        $allowed = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        if(in_array($file_ext, $allowed)) {
            $new_filename = uniqid() . '.' . $file_ext;
            $target_file = $target_dir . $new_filename;
            
            if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image = $new_filename;
            }
        }
    }

    if(!empty($_POST['product_id'])) {
        // Update
        $stmt = $db->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, image=? WHERE id=?");
        $stmt->execute([$name, $description, $price, $stock, $image, $_POST['product_id']]);
        echo "<script>window.location.href='katalog.php?msg=updated';</script>";
    } else {
        // Insert
        $stmt = $db->prepare("INSERT INTO products (name, description, price, stock, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $price, $stock, $image]);
        echo "<script>window.location.href='katalog.php?msg=added';</script>";
    }
    exit;
}

// Ambil semua produk
$stmt = $db->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold m-0">Kelola Katalog Produk</h4>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal" onclick="resetForm()">
        <i class="bi bi-plus-lg me-1"></i> Tambah Produk
    </button>
</div>

<?php if($msg == 'added'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">Produk berhasil ditambahkan! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php elseif($msg == 'updated'): ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">Produk berhasil diperbarui! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php elseif($msg == 'deleted'): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">Produk telah dihapus! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Foto Asli</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($products) > 0): ?>
                        <?php foreach($products as $p): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-muted">#<?php echo $p['id']; ?></td>
                                <td>
                                    <?php if($p['image'] != 'default.jpg' && file_exists('../uploads/'.$p['image'])): ?>
                                        <img src="../uploads/<?php echo htmlspecialchars($p['image']); ?>" alt="Img" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                                    <?php else: ?>
                                        <div class="bg-light rounded text-center text-muted" style="width: 50px; height: 50px; line-height: 50px; font-size: 0.7rem;">IMG</div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($p['name']); ?></div>
                                    <div class="text-muted small text-truncate" style="max-width: 250px;"><?php echo htmlspecialchars($p['description']); ?></div>
                                </td>
                                <td class="fw-bold text-success">Rp <?php echo number_format($p['price'], 0, ',', '.'); ?></td>
                                <td><?php echo $p['stock']; ?> unit</td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-secondary me-1" 
                                            onclick='editProduct(<?php echo json_encode($p); ?>)'>
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="katalog.php?delete=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center py-4">Belum ada data produk.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Form Produk dengan File Upload -->
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog">
        <!-- Tambahkan enctype="multipart/form-data" -->
        <form class="modal-content" method="post" action="katalog.php" enctype="multipart/form-data">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="modalTitle">Tambah Produk Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="product_id" id="product_id">
                <input type="hidden" name="old_image" id="old_image">
                
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" class="form-control" name="name" id="name" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" class="form-control" name="price" id="price" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" class="form-control" name="stock" id="stock" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Upload Foto Asli</label>
                    <input type="file" class="form-control" name="image" id="image" accept="image/*">
                    <small class="text-muted" id="fileHelp">Kosongkan jika tidak ingin mengubah gambar.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" name="description" id="description" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function resetForm() {
    document.getElementById('modalTitle').innerText = 'Tambah Produk Baru';
    document.getElementById('product_id').value = '';
    document.getElementById('name').value = '';
    document.getElementById('price').value = '';
    document.getElementById('stock').value = '';
    document.getElementById('old_image').value = '';
    document.getElementById('image').value = '';
    document.getElementById('description').value = '';
    document.getElementById('fileHelp').innerText = 'Pilih file foto batu nisan (jpg/png).';
}

function editProduct(product) {
    document.getElementById('modalTitle').innerText = 'Edit Produk';
    document.getElementById('product_id').value = product.id;
    document.getElementById('name').value = product.name;
    document.getElementById('price').value = product.price;
    document.getElementById('stock').value = product.stock;
    document.getElementById('old_image').value = product.image;
    document.getElementById('description').value = product.description;
    document.getElementById('image').value = ''; // Reset input file
    document.getElementById('fileHelp').innerText = 'Biarkan kosong jika tidak ingin ganti gambar asli.';
    
    var myModal = new bootstrap.Modal(document.getElementById('productModal'));
    myModal.show();
}
</script>

<?php require_once 'layouts/footer.php'; ?>
