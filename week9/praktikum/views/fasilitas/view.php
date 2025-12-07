<?php if (isset($flash) && is_array($flash) && isset($flash['type']) && isset($flash['message'])): ?>
	<div class="alert alert-<?= $flash['type'] == 'success' ? 'success' : 'error' ?>">
		<?= htmlspecialchars($flash['message']) ?>
	</div>
<?php endif; ?>

<div style="margin-bottom: 20px;">
	<a href="index.php?c=tempat_makan&a=index" class="btn btn-primary">← Kembali ke Daftar</a>
</div>

<h2 style="color: #e0e0e0; margin-bottom: 20px;">
	Fasilitas: <?= htmlspecialchars($tempat['nama_tempat']) ?>
</h2>

<div class="card" style="background: #374151;">
	<p><strong>Alamat:</strong> <?= htmlspecialchars($tempat['alamat']) ?></p>
	<p><strong>Telepon:</strong> <?= htmlspecialchars($tempat['telepon']) ?></p>
</div>

<h3 style="margin-top: 30px; color: #e0e0e0;">Fasilitas Yang Tersedia:</h3>

<?php if (empty($fasilitasTempat)): ?>
	<div class="no-data">
		<p>Belum ada fasilitas yang ditambahkan</p>
	</div>
<?php else: ?>
	<div class="fasilitas-list">
		<?php foreach ($fasilitasTempat as $fas): ?>
			<div class="card" style="flex: 0 1 200px; padding: 15px;">
				<div style="font-size: 2em; text-align: center; margin-bottom: 10px;">
					<?= $fas['icon'] ?>
				</div>
				<h4 style="text-align: center; margin-bottom: 10px;">
					<?= htmlspecialchars($fas['nama_fasilitas']) ?>
				</h4>
				<form method="POST" action="index.php?c=fasilitas&a=remove" style="text-align: center;">
					<input type="hidden" name="id_tempat" value="<?= $tempat['id'] ?>">
					<input type="hidden" name="id_fasilitas" value="<?= $fas['id'] ?>">
					<button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus fasilitas ini?')">
						Hapus
					</button>
				</form>
			</div>
		<?php endforeach; ?>
	</div>
<?php endif; ?>

<hr style="margin: 30px 0;">

<h3 style="color: #e0e0e0;">Tambah Fasilitas:</h3>

<form method="POST" action="index.php?c=fasilitas&a=add" style="max-width: 400px;">
	<input type="hidden" name="id_tempat" value="<?= $tempat['id'] ?>">
	
	<div class="form-group">
		<label>Pilih Fasilitas:</label>
		<select name="id_fasilitas" required>
			<option value="">-- Pilih Fasilitas --</option>
			<?php foreach ($allFasilitas as $fas): ?>
				<?php 
				// Check if already added
				$alreadyAdded = false;
				foreach ($fasilitasTempat as $ft) {
					if ($ft['id'] == $fas['id']) {
						$alreadyAdded = true;
						break;
					}
				}
				?>
				<option value="<?= $fas['id'] ?>" <?= $alreadyAdded ? 'disabled' : '' ?>>
					<?= htmlspecialchars($fas['nama_fasilitas']) ?>
					<?= $alreadyAdded ? '(Sudah ada)' : '' ?>
				</option>
			<?php endforeach; ?>
		</select>
	</div>

	<button type="submit" class="btn btn-success">Tambah Fasilitas</button>
</form>