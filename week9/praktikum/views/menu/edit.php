<h2 style="color: #ffffffff; margin-bottom: 20px;">
    <?= isset($data) ? 'Edit Menu' : 'Tambah Menu' ?>
</h2>

<div style="max-width: 600px;">
    <form method="POST" action="index.php?c=menu&a=<?= isset($data) ? 'update' : 'store' ?>">
        <?php if (isset($data)): ?>
            <input type="hidden" name="id" value="<?= $data['id'] ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label>Tempat Makan:</label>
            <select name="id_tempat">
                <option value="">-- Pilih Tempat Makan --</option>
                <?php foreach ($tempatList as $tempat): ?>
                    <option value="<?= $tempat['id'] ?>" 
                        <?= (isset($old['id_tempat']) && $old['id_tempat'] == $tempat['id']) || (isset($data['id_tempat']) && $data['id_tempat'] == $tempat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($tempat['nama_tempat']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['id_tempat'])): ?>
                <div class="error-text"><?= $errors['id_tempat'] ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Nama Menu:</label>
            <input type="text" name="nama_menu" 
                   value="<?= htmlspecialchars($old['nama_menu'] ?? $data['nama_menu'] ?? '') ?>" 
                   placeholder="Contoh: Geprek Original">
            <?php if (isset($errors['nama_menu'])): ?>
                <div class="error-text"><?= $errors['nama_menu'] ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Harga (Rp):</label>
            <input type="number" name="harga" 
                   value="<?= htmlspecialchars($old['harga'] ?? $data['harga'] ?? '') ?>" 
                   placeholder="15000">
            <?php if (isset($errors['harga'])): ?>
                <div class="error-text"><?= $errors['harga'] ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Level Pedas:</label>
            <select name="id_level_pedas">
                <option value="">-- Pilih Level Pedas --</option>
                <?php foreach ($levelList as $level): ?>
                    <option value="<?= $level['id'] ?>" 
                        <?= (isset($old['id_level_pedas']) && $old['id_level_pedas'] == $level['id']) || (isset($data['id_level_pedas']) && $data['id_level_pedas'] == $level['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($level['nama_level']) ?> - <?= htmlspecialchars($level['deskripsi']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['id_level_pedas'])): ?>
                <div class="error-text"><?= $errors['id_level_pedas'] ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Deskripsi:</label>
            <textarea name="deskripsi" placeholder="Deskripsi menu (opsional)"><?= htmlspecialchars($old['deskripsi'] ?? $data['deskripsi'] ?? '') ?></textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php?c=menu&a=index" class="btn btn-danger">Batal</a>
        </div>
    </form>
</div>