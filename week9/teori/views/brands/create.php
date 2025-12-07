<?php 
$pageTitle = 'Tambah Brand Baru';
include __DIR__ . '/../layouts/header.php'; 
?>

<?php
if(isset($_GET['error'])) {
    echo '<div class="alert alert-error">Gagal menambahkan brand. Silakan coba lagi.</div>';
}
?>

<div class="card">
    <div class="card-header">
        <h2>Tambah Brand Baru</h2>
        <a href="index.php?controller=brand&action=index" class="btn btn-secondary">Kembali</a>
    </div>

    <form action="index.php?controller=brand&action=store" method="POST">
        <div class="form-group">
            <label for="name">Nama Brand *</label>
            <input type="text" id="name" name="name" class="form-control" required placeholder="Contoh: Aqua, Le Minerale">
        </div>

        <div class="form-group">
            <label for="company">Nama Perusahaan *</label>
            <input type="text" id="company" name="company" class="form-control" required placeholder="Contoh: Danone Indonesia">
        </div>

        <div class="form-group">
            <label for="origin">Asal / Sumber Air *</label>
            <input type="text" id="origin" name="origin" class="form-control" required placeholder="Contoh: Gunung Salak, Jawa Barat">
        </div>

        <div class="form-group">
            <label for="description">Deskripsi *</label>
            <textarea id="description" name="description" class="form-control" required placeholder="Deskripsi singkat tentang brand ini..."></textarea>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Simpan Brand</button>
            <a href="index.php?controller=brand&action=index" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

