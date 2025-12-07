<h2 style="color: #ffffffff; margin-bottom: 20px;">
    <?= isset($data) ? 'Edit Rating' : 'Tambah Rating' ?>
</h2>

<div style="max-width: 600px;">
    <form method="POST" action="index.php?c=rating&a=<?= isset($data) ? 'update' : 'store' ?>">
        <?php 
        // WEEK 7: CSRF Protection
        require_once __DIR__ . '/../../app/Security/Csrf.php';
        echo Csrf::tokenField();
        ?>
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
            <label>Nama Pemberi Rating:</label>
            <input type="text" name="nama_pemberi" 
                   value="<?= htmlspecialchars($old['nama_pemberi'] ?? $data['nama_pemberi'] ?? '') ?>" 
                   placeholder="Contoh: Ikhsyan">
            <?php if (isset($errors['nama_pemberi'])): ?>
                <div class="error-text"><?= $errors['nama_pemberi'] ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Nilai Rating (1-5):</label>
            <select name="nilai_rating">
                <option value="">-- Pilih Rating --</option>
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <option value="<?= $i ?>" 
                        <?= (isset($old['nilai_rating']) && $old['nilai_rating'] == $i) || (isset($data['nilai_rating']) && $data['nilai_rating'] == $i) ? 'selected' : '' ?>>
                        <?= $i ?> - <?= str_repeat('⭐', $i) ?>
                    </option>
                <?php endfor; ?>
            </select>
            <?php if (isset($errors['nilai_rating'])): ?>
                <div class="error-text"><?= $errors['nilai_rating'] ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Komentar:</label>
            <textarea name="komentar" placeholder="Komentar (opsional)"><?= htmlspecialchars($old['komentar'] ?? $data['komentar'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label>Tanggal Rating:</label>
            <input type="date" name="tanggal_rating" 
                   value="<?= htmlspecialchars($old['tanggal_rating'] ?? $data['tanggal_rating'] ?? '') ?>">
            <?php if (isset($errors['tanggal_rating'])): ?>
                <div class="error-text"><?= $errors['tanggal_rating'] ?></div>
            <?php endif; ?>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php?c=rating&a=index" class="btn btn-danger">Batal</a>
        </div>
    </form>
</div>