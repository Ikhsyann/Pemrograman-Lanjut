<h2 style="color: #ffffffff; margin-bottom: 20px;">
    <?= isset($data) ? 'Edit Level Pedas' : 'Tambah Level Pedas' ?>
</h2>

<div style="max-width: 600px;">
    <form method="POST" action="index.php?c=level_pedas&a=<?= isset($data) ? 'update' : 'store' ?>">
        <?php if (isset($data)): ?>
            <input type="hidden" name="id" value="<?= $data['id'] ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label>Nama Level:</label>
            <input type="text" name="nama_level" 
                   value="<?= htmlspecialchars($old['nama_level'] ?? $data['nama_level'] ?? '') ?>" 
                   placeholder="Contoh: Level 3">
            <?php if (isset($errors['nama_level'])): ?>
                <div class="error-text"><?= $errors['nama_level'] ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Deskripsi:</label>
            <input type="text" name="deskripsi" 
                   value="<?= htmlspecialchars($old['deskripsi'] ?? $data['deskripsi'] ?? '') ?>" 
                   placeholder="Contoh: Pedas Sedang">
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php?c=level_pedas&a=index" class="btn btn-danger">Batal</a>
        </div>
    </form>
</div>