<h2 style="color: #ffffffff; margin-bottom: 20px;">
    <?= isset($data) ? 'Edit Lokasi' : 'Tambah Lokasi' ?>
</h2>

<div style="max-width: 600px;">
    <form method="POST" action="index.php?c=lokasi&a=<?= isset($data) ? 'update' : 'store' ?>">
        <?php if (isset($data)): ?>
            <input type="hidden" name="id" value="<?= $data['id'] ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label>Nama Kecamatan:</label>
            <input type="text" name="nama_kecamatan" 
                   value="<?= htmlspecialchars($old['nama_kecamatan'] ?? $data['nama_kecamatan'] ?? '') ?>" 
                   placeholder="Contoh: Balikpapan Utara">
            <?php if (isset($errors['nama_kecamatan'])): ?>
                <div class="error-text"><?= $errors['nama_kecamatan'] ?></div>
            <?php endif; ?>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php?c=lokasi&a=index" class="btn btn-danger">Batal</a>
        </div>
    </form>
</div>