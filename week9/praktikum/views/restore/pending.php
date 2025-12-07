<?php
/**
 * WEEK 9: PENDING DELETE REVIEW (Manager Only)
 * Halaman untuk Manager mereview permintaan hapus dari Staff
 */
require_once __DIR__ . '/../header.php';
?>

<style>
	.status-badge {
		display: inline-block;
		padding: 5px 12px;
		border-radius: 15px;
		font-size: 12px;
		font-weight: 600;
	}
	
	.status-pending {
		background: linear-gradient(135deg, #ffc107, #e0a800);
		color: #000;
	}
	
	.review-note {
		background: rgba(99, 29, 22, 0.1);
		padding: 10px;
		border-left: 3px solid #c44536;
		margin-top: 5px;
		font-size: 0.9em;
		color: #ffd4cc;
	}
</style>

<?php if (isset($flash) && is_array($flash) && isset($flash['type']) && isset($flash['message'])): ?>
	<div class="alert alert-<?= $flash['type'] == 'success' ? 'success' : 'error' ?>">
		<?= htmlspecialchars($flash['message']) ?>
	</div>
<?php endif; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
	<h2 style="color: #e0e0e0; margin: 0;">📋 Review Permintaan Hapus (Manager)</h2>
	<a href="index.php?c=restore&a=index" 
	   style="display: inline-block; padding: 10px 20px; background: linear-gradient(135deg, #631d16, #8b2e23); color: #fff; font-weight: 600; text-decoration: none; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.3); transition: all 0.3s ease;">
		← Kembali ke Recycle Bin
	</a>
</div>

<div style="background: #684a4aff; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #ffc107;">
	<strong style="color: #ffc107;"> Info Manager :</strong> Di halaman ini Anda dapat mereview permintaan penghapusan data dari Staff.
	<ul style="margin-top: 10px; color: #e0e0e0;">
		<li><strong style="color: #28a745;"> Approve</strong> : Menyetujui penghapusan. Admin yang akan menghapus permanen atau restore jika ada kesalahan.</li>
		<li><strong style="color: #dc3545;"> Reject</strong> : Menolak penghapusan. <strong>Data akan otomatis dikembalikan</strong> ke Tempat Makan.</li>
	</ul>
	<div style="background: rgba(255, 7, 7, 0.2); padding: 10px; border-radius: 5px; margin-top: 10px;">
		<strong style="color: #ffc107;">STRICT  MODE:</strong> Setelah Approve, hanya <strong>Admin</strong> yang bisa menghapus permanen atau restore data (jika salah approve).
	</div>
</div>

<?php if (empty($data)): ?>
	<div class="no-data">
		<h3>Tidak ada permintaan pending</h3>
		<p>Semua permintaan sudah direview</p>
	</div>
<?php else: ?>
	<table>
		<thead>
			<tr>
				<th>No</th>
				<th>Nama Tempat</th>
				<th>Alamat</th>
				<th>Kecamatan</th>
				<th>Dihapus Oleh</th>
				<th>Alasan Hapus</th>
				<th>Waktu Hapus</th>
				<th>Status</th>
				<th>Aksi Manager</th>
			</tr>
		</thead>
		<tbody>
			<?php 
			$no = 1; 
			require_once __DIR__ . '/../../app/Helpers/DateHelper.php';
			foreach ($data as $item): 
			?>
			<tr>
				<td><?= $no++ ?></td>
				<td><strong><?= htmlspecialchars($item['nama_tempat']) ?></strong></td>
				<td><?= htmlspecialchars($item['alamat']) ?></td>
				<td><?= htmlspecialchars($item['nama_kecamatan']) ?></td>
				<td>
					<strong><?= htmlspecialchars($item['deleted_by_username'] ?? 'Unknown') ?></strong>
					<br>
					<small style="color: #fbbf24;">
						(<?= htmlspecialchars($item['deleted_by_role'] ?? 'staff') ?>)
					</small>
				</td>
				<td>
					<?php if (!empty($item['delete_reason'])): ?>
						<div class="review-note">
							<?= htmlspecialchars($item['delete_reason']) ?>
						</div>
					<?php else: ?>
						<em style="color: #888;">Tidak ada alasan</em>
					<?php endif; ?>
				</td>
				<td>
					<?= DateHelper::format($item['deleted_at'], 'd M Y H:i') ?>
					<br><small style="color: #fbbf24;">(<?= DateHelper::diffHuman($item['deleted_at']) ?>)</small>
				</td>
				<td style="text-align: center;">
					<span class="status-badge status-pending"> Pending Review</span>
				</td>
				<td>
					<form method="POST" action="index.php?c=restore&a=reviewDelete" style="display: inline;">
						<input type="hidden" name="id" value="<?= $item['id'] ?>">
						<input type="hidden" name="action" value="approve">
						<button type="submit" class="btn btn-success" style="padding: 5px 10px; font-size: 0.85em; margin: 2px;" 
								onclick="return confirm('Setujui permintaan hapus? Admin akan bisa menghapus data ini secara permanen.')">
							 Approve
						</button>
					</form>
					<form method="POST" action="index.php?c=restore&a=reviewDelete" style="display: inline;">
						<input type="hidden" name="id" value="<?= $item['id'] ?>">
						<input type="hidden" name="action" value="reject">
						<button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.85em; margin: 2px;" 
								onclick="return confirm('Tolak permintaan hapus? Data akan dipulihkan kembali.')">
							 Reject & Restore
						</button>
					</form>
				</td>
			</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
<?php endif; ?>

<?php require_once __DIR__ . '/../footer.php'; ?>
