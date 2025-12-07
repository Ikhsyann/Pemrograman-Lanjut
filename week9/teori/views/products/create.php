<?php 
$pageTitle = 'Tambah Produk Baru';
include __DIR__ . '/../layouts/header.php'; 
?>

<?php
if(isset($_GET['error'])) {
    echo '<div class="alert alert-error">Gagal menambahkan produk. Silakan coba lagi.</div>';
}
?>

<div class="card">
    <div class="card-header">
        <h2>Tambah Produk Baru</h2>
        <a href="index.php?controller=product&action=index" class="btn btn-secondary">Kembali</a>
    </div>

    <form action="index.php?controller=product&action=store" method="POST">
        <div class="form-group">
            <label for="brand_id">Brand *</label>
            <select id="brand_id" name="brand_id" class="form-control" required>
                <option value="">-- Pilih Brand --</option>
                <?php foreach($brands as $brand): ?>
                    <option value="<?php echo $brand['id']; ?>"><?php echo htmlspecialchars($brand['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="product_name">Nama Produk *</label>
            <input type="text" id="product_name" name="product_name" class="form-control" required placeholder="Contoh: Aqua Botol Kecil">
        </div>

        <div class="form-group">
            <label for="volume">Volume (ml) *</label>
            <input type="number" id="volume" name="volume" class="form-control" required placeholder="Contoh: 600" min="1">
        </div>

        <div class="form-group">
            <label for="price">Harga (Rp) *</label>
            <input type="number" id="price" name="price" class="form-control" required placeholder="Contoh: 4000" min="0" step="0.01">
        </div>

        <div class="form-group">
            <label for="availability">Ketersediaan *</label>
            <select id="availability" name="availability" class="form-control" required>
                <option value="Available">Available</option>
                <option value="Limited">Limited</option>
                <option value="Out of Stock">Out of Stock</option>
            </select>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Simpan Produk</button>
            <a href="index.php?controller=product&action=index" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

