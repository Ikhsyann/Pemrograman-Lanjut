<?php 
$pageTitle = 'Home - Sistem Rekomendasi Mineral Water';
include __DIR__ . '/layouts/header.php'; 
?>

<div class="card">
    <h2 style="color: #2196F3; margin-bottom: 20px; text-align: center;">Selamat Datang</h2>
    <p style="text-align: center; color: #b0b0b0; margin-bottom: 30px;">Kelola data brand dan produk mineral water Indonesia</p>
</div>

<div class="dashboard-cards">
    <div class="dashboard-card">
        <h3>Brands</h3>
        <p>Kelola data brand mineral water</p>
        <a href="index.php?controller=brand&action=index" class="btn btn-primary">Lihat Brands</a>
    </div>

    <div class="dashboard-card">
        <h3>Products</h3>
        <p>Kelola data produk mineral water</p>
        <a href="index.php?controller=product&action=index" class="btn btn-primary">Lihat Products</a>
    </div>
</div>

<?php include __DIR__ . '/layouts/footer.php'; ?>

