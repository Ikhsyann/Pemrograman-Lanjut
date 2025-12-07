<?php 
$pageTitle = 'Daftar Brand Mineral Water';
include __DIR__ . '/../layouts/header.php'; 
?>

<?php
// Display messages
if(isset($_GET['message'])) {
    $message = '';
    switch($_GET['message']) {
        case 'created':
            $message = 'Brand berhasil ditambahkan!';
            break;
        case 'updated':
            $message = 'Brand berhasil diupdate!';
            break;
        case 'deleted':
            $message = 'Brand berhasil dihapus!';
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
            $error = 'Brand tidak ditemukan!';
            break;
        case 'deletefailed':
            $error = 'Gagal menghapus brand!';
            break;
    }
    if($error) {
        echo '<div class="alert alert-error">' . $error . '</div>';
    }
}
?>

<div class="card">
    <div class="card-header">
        <h2>Daftar Brand Mineral Water</h2>
        <a href="index.php?controller=brand&action=create" class="btn btn-primary">Tambah Brand</a>
    </div>

    <?php if(empty($brands)): ?>
        <div class="empty-state">
            <h3>Belum ada data brand</h3>
            <p>Klik tombol "Tambah Brand" untuk menambahkan brand baru</p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Brand</th>
                    <th>Perusahaan</th>
                    <th>Asal</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach($brands as $brand): 
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><strong><?php echo htmlspecialchars($brand['name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($brand['company']); ?></td>
                    <td><?php echo htmlspecialchars($brand['origin']); ?></td>
                    <td><?php echo htmlspecialchars(substr($brand['description'], 0, 100)) . '...'; ?></td>
                    <td>
                        <div class="action-links">
                            <a href="index.php?controller=brand&action=edit&id=<?php echo $brand['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="index.php?controller=brand&action=delete&id=<?php echo $brand['id']; ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirmDelete('Yakin ingin menghapus brand <?php echo htmlspecialchars($brand['name']); ?>?')">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

