<?php if (isset($flash) && is_array($flash) && isset($flash['type']) && isset($flash['message'])): ?>
	<div class="alert alert-<?= $flash['type'] == 'success' ? 'success' : 'error' ?>">
		<?= htmlspecialchars($flash['message']) ?>
	</div>
<?php endif; ?>

<h2 style="color: #e0e0e0; margin-bottom: 20px;">Data Rating</h2>

<?php
// Check permission for create
require_once __DIR__ . '/../../app/Middleware/RoleMiddleware.php';
if (RoleMiddleware::canCreate()):
?>
<div class="btn-container">
	<a href="index.php?c=rating&a=create" class="btn btn-primary">Tambah Rating</a>
</div>
<?php endif; ?>

<?php if (empty($data)): ?>
	<div class="no-data">
		<h3>Belum ada data rating</h3>
		<?php if (RoleMiddleware::canCreate()): ?>
			<p>Klik tombol "Tambah Rating" untuk menambah data</p>
		<?php endif; ?>
	</div>
<?php else: ?>
	<table>
		<thead>
			<tr>
				<th>No</th>
				<th>Tempat Makan</th>
				<th>Nama Pemberi</th>
				<th>Rating</th>
				<th>Komentar</th>
				<th>Tanggal</th>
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
				<td><?= htmlspecialchars($item['nama_pemberi']) ?></td>
				<td>
					<span class="rating-stars">
						<?= str_repeat('★', $item['nilai_rating']) ?>
					</span>
					(<?= $item['nilai_rating'] ?>)
				</td>
				<td><?= htmlspecialchars($item['komentar'] ?? '-') ?></td>
				<td><?= date('d/m/Y', strtotime($item['tanggal_rating'])) ?></td>
				<td>
					<?php if (RoleMiddleware::canEdit()): ?>
						<a href="index.php?c=rating&a=edit&id=<?= $item['id'] ?>" class="btn btn-warning">Edit</a>
					<?php endif; ?>
					
					<?php if (RoleMiddleware::canDelete()): ?>
						<form method="POST" action="index.php?c=rating&a=delete" style="display: inline;">
							<input type="hidden" name="id" value="<?= $item['id'] ?>">
							<button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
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