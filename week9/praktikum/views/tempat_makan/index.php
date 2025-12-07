<?php if (isset($flash) && is_array($flash) && isset($flash['type']) && isset($flash['message'])): ?>
	<div class="alert alert-<?= $flash['type'] == 'success' ? 'success' : 'error' ?>">
		<?= htmlspecialchars($flash['message']) ?>
	</div>
<?php endif; ?>

<h2 style="color: #e0e0e0; margin-bottom: 20px;">Data Tempat Makan</h2>

<?php
// Check permission for create
require_once __DIR__ . '/../../app/Middleware/RoleMiddleware.php';
if (RoleMiddleware::canCreate()):
?>
<div class="btn-container">
	<a href="index.php?c=tempat_makan&a=create" class="btn btn-primary">Tambah Tempat Makan</a>
</div>
<?php endif; ?>

<?php if (empty($data)): ?>
	<div class="no-data">
		<h3>Belum ada data tempat makan</h3>
		<?php if (RoleMiddleware::canCreate()): ?>
			<p>Klik tombol "Tambah Tempat Makan" untuk menambah data</p>
		<?php endif; ?>
	</div>
<?php else: ?>
	<table>
		<thead>
			<tr>
				<th>No</th>
				<th>Nama Tempat</th>
				<th>Alamat</th>
				<th>Kecamatan</th>
				<th>Telepon</th>
				<th>Jam Operasional</th>
				<th>Aksi</th>
			</tr>
		</thead>
		<tbody>
			<?php 
			$no = $pagination['offset'] + 1; 
			foreach ($data as $item): 
			?>
			<tr>
				<td><?= $no++ ?></td>
				<td><?= htmlspecialchars($item['nama_tempat']) ?></td>
				<td><?= htmlspecialchars($item['alamat']) ?></td>
				<td><?= htmlspecialchars($item['nama_kecamatan']) ?></td>
				<td><?= htmlspecialchars($item['telepon']) ?></td>
				<td>
					<?= date('H:i', strtotime($item['jam_buka'])) ?> - 
					<?= date('H:i', strtotime($item['jam_tutup'])) ?>
				</td>
				<td>
					<?php if (RoleMiddleware::canEdit()): ?>
						<a href="index.php?c=fasilitas&a=view&id=<?= $item['id'] ?>" class="btn btn-success" title="Kelola Fasilitas">Fasilitas</a>
						<a href="index.php?c=tempat_makan&a=edit&id=<?= $item['id'] ?>" class="btn btn-warning">Edit</a>
					<?php endif; ?>
					
					<?php if (RoleMiddleware::canDelete()): ?>
						<form method="POST" action="index.php?c=tempat_makan&a=delete" style="display: inline;" onsubmit="return confirmDelete(this)">
							<input type="hidden" name="id" value="<?= $item['id'] ?>">
							<input type="hidden" name="reason" class="delete-reason">
							<button type="submit" class="btn btn-danger">Hapus</button>
						</form>
					<?php endif; ?>
				</td>
			</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<!-- Pagination -->
	<?= $paginationHtml ?>
<?php endif; ?>

<!-- WEEK 9: JavaScript untuk confirm delete dengan alasan -->
<script>
function confirmDelete(form) {
	if (!confirm('Yakin ingin menghapus data ini? (akan masuk recycle bin dan menunggu review Manager)')) {
		return false;
	}
	
	const reason = prompt('Alasan penghapusan (opsional):', '');
	if (reason === null) {
		return false;
	}
	
	form.querySelector('.delete-reason').value = reason || 'Tidak ada alasan spesifik';
	return true;
}
</script>
