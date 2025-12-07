<?php 
$pageTitle = 'Daftar Produk Mineral Water';
include __DIR__ . '/../layouts/header.php'; 
?>

<?php
// Display messages
if(isset($_GET['message'])) {
    $message = '';
    switch($_GET['message']) {
        case 'created':
            $message = 'Produk berhasil ditambahkan!';
            break;
        case 'updated':
            $message = 'Produk berhasil diupdate!';
            break;
        case 'deleted':
            $message = 'Produk berhasil dihapus!';
            break;
    }
    if($message) {
        echo '<div class="alert alert-success">' . $message . '</div>';
    }
}

if(isset($_GET['error'])) {
    $error = '';
    switch($_GET['error']) {
        case 'notfound':
            $error = 'Produk tidak ditemukan!';
            break;
        case 'deletefailed':
            $error = 'Gagal menghapus produk!';
            break;
    }
    if($error) {
        echo '<div class="alert alert-error">' . $error . '</div>';
    }
}
?>

<div class="card">
    <div class="card-header">
        <h2>Daftar Produk Mineral Water</h2>
        <a href="index.php?controller=product&action=create" class="btn btn-primary">Tambah Produk</a>
    </div>

    <?php if(empty($products)): ?>
        <div class="empty-state">
            <h3>Belum ada data produk</h3>
            <p>Klik tombol "Tambah Produk" untuk menambahkan produk baru</p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Brand</th>
                    <th>Nama Produk</th>
                    <th>Volume</th>
                    <th>Harga</th>
                    <th>Ketersediaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach($products as $product): 
                    // Determine badge color based on availability
                    $badge_class = 'badge-success';
                    if($product['availability'] == 'Limited') {
                        $badge_class = 'badge-warning';
                    } elseif($product['availability'] == 'Out of Stock') {
                        $badge_class = 'badge-danger';
                    }
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><strong><?php echo htmlspecialchars($product['brand_name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                    <td><?php echo number_format($product['volume']); ?> ml</td>
                    <td>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                    <td><span class="badge <?php echo $badge_class; ?>"><?php echo $product['availability']; ?></span></td>
                    <td>
                        <div class="action-links">
                            <a href="index.php?controller=product&action=edit&id=<?php echo $product['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="index.php?controller=product&action=delete&id=<?php echo $product['id']; ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirmDelete('Yakin ingin menghapus produk <?php echo htmlspecialchars($product['product_name']); ?>?')">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

