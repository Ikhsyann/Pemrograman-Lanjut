<h2 style="color: #2c3e50; margin-bottom: 20px;">
	<?= isset($data) ? '✏️ Edit Tempat Makan' : '➕ Tambah Tempat Makan' ?>
</h2>

<div style="max-width: 800px;">
	<form method="POST" action="index.php?c=tempat_makan&a=<?= isset($data) ? 'update' : 'store' ?>">
		<?php 
		// WEEK 7: CSRF Protection
		require_once __DIR__ . '/../../app/Security/Csrf.php';
		echo Csrf::tokenField();
		?>
		<?php if (isset($data)): ?>
			<input type="hidden" name="id" value="<?= $data['id'] ?>">
		<?php endif; ?>
        
		<div class="form-group">
			<label>Nama Tempat: <span style="color: red;">*</span></label>
			<input type="text" name="nama_tempat" 
				   value="<?= htmlspecialchars($old['nama_tempat'] ?? $data['nama_tempat'] ?? '') ?>" 
				   placeholder="Contoh: Geprek Bensu Balikpapan">
			<?php if (isset($errors['nama_tempat'])): ?>
				<div class="error-text"><?= $errors['nama_tempat'] ?></div>
			<?php endif; ?>
			<small style="color: #7f8c8d;">Minimal 3 karakter</small>
		</div>

		<div class="form-group">
			<label>Alamat: <span style="color: red;">*</span></label>
			<textarea name="alamat" placeholder="Contoh: Jl. Jenderal Sudirman No.45, Klandasan Ilir"><?= htmlspecialchars($old['alamat'] ?? $data['alamat'] ?? '') ?></textarea>
			<?php if (isset($errors['alamat'])): ?>
				<div class="error-text"><?= $errors['alamat'] ?></div>
			<?php endif; ?>
		</div>

		<div class="form-group">
			<label>Kecamatan: <span style="color: red;">*</span></label>
			<select name="id_lokasi">
				<option value="">-- Pilih Kecamatan --</option>
				<?php foreach ($lokasiList as $lok): ?>
					<option value="<?= $lok['id'] ?>" 
						<?= (isset($old['id_lokasi']) && $old['id_lokasi'] == $lok['id']) || (isset($data['id_lokasi']) && $data['id_lokasi'] == $lok['id']) ? 'selected' : '' ?>>
						<?= htmlspecialchars($lok['nama_kecamatan']) ?>
					</option>
				<?php endforeach; ?>
			</select>
			<?php if (isset($errors['id_lokasi'])): ?>
				<div class="error-text"><?= $errors['id_lokasi'] ?></div>
			<?php endif; ?>
		</div>

		<div class="form-group">
			<label>Telepon: <span style="color: red;">*</span></label>
			<input type="text" name="telepon" 
				   value="<?= htmlspecialchars($old['telepon'] ?? $data['telepon'] ?? '') ?>" 
				   placeholder="Contoh: 0542123456">
			<?php if (isset($errors['telepon'])): ?>
				<div class="error-text"><?= $errors['telepon'] ?></div>
			<?php endif; ?>
			<small style="color: #7f8c8d;">
				⚠️ Harus angka saja, dimulai dengan kode area Balikpapan (0542), panjang 10-15 digit
			</small>
		</div>

		<div class="form-group">
			<label>Jam Buka: <span style="color: red;">*</span></label>
			<input type="time" name="jam_buka" 
				   value="<?= htmlspecialchars($old['jam_buka'] ?? $data['jam_buka'] ?? '') ?>">
			<?php if (isset($errors['jam_buka'])): ?>
				<div class="error-text"><?= $errors['jam_buka'] ?></div>
			<?php endif; ?>
			<small style="color: #7f8c8d;">Format: HH:MM (contoh: 09:00)</small>
		</div>

		<div class="form-group">
			<label>Jam Tutup: <span style="color: red;">*</span></label>
			<input type="time" name="jam_tutup" 
				   value="<?= htmlspecialchars($old['jam_tutup'] ?? $data['jam_tutup'] ?? '') ?>">
			<?php if (isset($errors['jam_tutup'])): ?>
				<div class="error-text"><?= $errors['jam_tutup'] ?></div>
			<?php endif; ?>
			<small style="color: #7f8c8d;">Format: HH:MM (contoh: 21:00), harus lebih besar dari jam buka</small>
		</div>

		<div class="form-group">
			<label>Fasilitas:</label>
			<div class="checkbox-group">
				<?php foreach ($fasilitasList as $fas): ?>
					<label>
						<input type="checkbox" 
							   name="fasilitas[]" 
							   value="<?= $fas['id'] ?>"
							   <?= in_array($fas['id'], $selectedFasilitas) ? 'checked' : '' ?>>
						<span><?= $fas['icon'] ?> <?= htmlspecialchars($fas['nama_fasilitas']) ?></span>
					</label>
				<?php endforeach; ?>
			</div>
		</div>

		<div style="display: flex; gap: 10px; margin-top: 30px;">
			<button type="submit" class="btn btn-primary">💾 Simpan</button>
			<a href="index.php?c=tempat_makan&a=index" class="btn btn-danger">❌ Batal</a>
		</div>
	</form>
</div>