<?php 
$pageTitle = 'Edit Brand';
include __DIR__ . '/../layouts/header.php'; 
?>

<?php
if(isset($_GET['error'])) {
    echo '<div class="alert alert-error">Gagal mengupdate brand. Silakan coba lagi.</div>';
}
?>

<div class="card">
    <div class="card-header">
        <h2>Edit Brand: <?php echo htmlspecialchars($this->brand->name); ?></h2>
        <a href="index.php?controller=brand&action=index" class="btn btn-secondary">Kembali</a>
    </div>

    <form action="index.php?controller=brand&action=update" method="POST">
        <input type="hidden" name="id" value="<?php echo $this->brand->id; ?>">
        
        <div class="form-group">
            <label for="name">Nama Brand *</label>
            <input type="text" id="name" name="name" class="form-control" required 
                   value="<?php echo htmlspecialchars($this->brand->name); ?>">
        </div>

        <div class="form-group">
            <label for="company">Nama Perusahaan *</label>
            <input type="text" id="company" name="company" class="form-control" required 
                   value="<?php echo htmlspecialchars($this->brand->company); ?>">
        </div>

        <div class="form-group">
            <label for="origin">Asal / Sumber Air *</label>
            <input type="text" id="origin" name="origin" class="form-control" required 
                   value="<?php echo htmlspecialchars($this->brand->origin); ?>">
        </div>

        <div class="form-group">
            <label for="description">Deskripsi *</label>
            <textarea id="description" name="description" class="form-control" required><?php echo htmlspecialchars($this->brand->description); ?></textarea>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Update Brand</button>
            <a href="index.php?controller=brand&action=index" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

