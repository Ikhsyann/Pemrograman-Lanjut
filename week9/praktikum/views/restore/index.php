<?php if (isset($flash) && is_array($flash) && isset($flash['type']) && isset($flash['message'])): ?>
	<div class="alert alert-<?= $flash['type'] == 'success' ? 'success' : 'error' ?>">
		<?= htmlspecialchars($flash['message']) ?>
	</div>
<?php endif; ?>

<div class="container" style="padding: 20px;">

<h2 style="margin-bottom: 20px;"> Recycle Bin - Restore Data Terhapus</h2>

<!-- Auto-delete info -->
<div style="margin-bottom: 20px; padding: 10px; background: rgba(244, 67, 54, 0.2); border-left: 4px solid #f44336; border-radius: 5px;">
	<strong>Info:</strong> Data di bawah ini adalah tempat makan yang sudah dihapus (soft delete). Anda bisa memulihkan atau menghapus permanen. Data yang lebih dari 30 hari akan otomatis dihapus permanen.
</div>

<?php
// WEEK 9: Get current user and pending count
require_once __DIR__ . '/../../app/Session/SessionManager.php';
require_once __DIR__ . '/../../models/TempatMakan.php';

$currentUser = SessionManager::getUser();
$tempatMakanModel = new TempatMakan();
$pendingCount = $tempatMakanModel->countPendingReviews();
?>

<!-- WEEK 7: Bulk Actions Buttons -->
<?php if (!empty($data)): ?>
<div style="margin-bottom: 20px; display: flex; gap: 10px; align-items: center; justify-content: space-between;">
	<div style="display: flex; gap: 10px; align-items: center;">
		<button type="button" onclick="selectAll()" class="btn btn-primary" style="padding: 8px 15px;">
			 Pilih Semua
		</button>
		
		<?php 
		// WEEK 9: STRICT MODE - Bulk Restore hanya untuk data APPROVED (Admin only)
		$userRole = $currentUser['role'] ?? '';
		if ($userRole === 'admin'): 
		?>
			<button type="button" onclick="bulkRestore()" class="btn btn-success" style="padding: 8px 15px;" title="Hanya untuk data APPROVED">
				 Pulihkan Terpilih (Approved)
			</button>
			<button type="button" onclick="bulkDelete()" class="btn btn-danger" style="padding: 8px 15px;" title="HAPUS PERMANEN - hanya untuk data APPROVED">
				 Hapus Permanen Terpilih
			</button>
		<?php else: ?>
			<button disabled class="btn" style="padding: 8px 15px; background: #666; cursor: not-allowed; opacity: 0.5;" title="Bulk actions hanya untuk Admin. Manager gunakan 'Review Pending' untuk memproses data.">
				 Bulk Actions (Admin Only)
			</button>
		<?php endif; ?>
		
		<span id="selectedCount" style="color: #fbbf24; margin-left: 10px;"></span>
	</div>
	
	<!-- WEEK 9: Review Pending Button (Manager/Admin only) - Moved here -->
	<?php if ($currentUser && in_array($currentUser['role'], ['manager', 'admin']) && $pendingCount > 0): ?>
		<a href="index.php?c=restore&a=pendingDeletes" 
		   style="display: inline-block; padding: 10px 20px; background: linear-gradient(135deg, #ffc107, #e0a800); color: #000; font-weight: 700; text-decoration: none; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.3); font-size: 1em;">
			 Review Pending
			<span style="background: #dc3545; color: #fff; padding: 4px 10px; border-radius: 12px; font-size: 0.85em; margin-left: 5px; font-weight: 700;">
				<?= $pendingCount ?>
			</span>
		</a>
	<?php endif; ?>
</div>

<!-- Info Box untuk Manager -->
<?php 
$userRole = $currentUser['role'] ?? '';
if ($userRole === 'manager'): 
?>
<div style="margin-bottom: 20px; padding: 12px; background: rgba(255, 193, 7, 0.2); border-left: 4px solid #ffc107; border-radius: 5px;">
	<strong style="color: #ffc107;">Info untuk Manager:</strong>
	<ul style="margin: 5px 0 0 20px; color: #fbbf24;">
		<li>Data <strong>PENDING</strong>: Klik tombol <strong>"Review Pending"</strong> untuk Approve/Reject</li>
		<li>Jika <strong>Reject</strong> → Data otomatis di-restore ke Tempat Makan</li>
		<li>Jika <strong>Approve</strong> → Admin yang akan hapus permanen atau restore</li>
	</ul>
</div>
<?php endif; ?>
<?php endif; ?>

<?php if (empty($data)): ?>
	<div class="no-data">
		<h3>Tidak ada data yang dihapus</h3>
		<p>Semua data tempat makan masih aktif</p>
	</div>
<?php else: ?>
	<table>
		<thead>
			<tr>
				<th style="width: 50px;">
					<input type="checkbox" id="checkAll" onchange="toggleCheckAll()">
				</th>
				<th>No</th>
				<th>Nama Tempat</th>
				<th>Alamat</th>
				<th>Kecamatan</th>
				<th>Telepon</th>
				<th>Status Review</th>
				<th>Dihapus Oleh</th>
				<th>Reviewed By</th>
				<th>Dihapus Pada</th>
				<th>Aksi</th>
			</tr>
		</thead>
		<tbody>
			<?php 
			$no = 1; 
			require_once __DIR__ . '/../../app/Helpers/DateHelper.php';
			foreach ($data as $item): 
			?>
			<tr>
				<td>
					<input type="checkbox" class="item-checkbox" value="<?= $item['id'] ?>" onchange="updateSelectedCount()">
				</td>
				<td><?= $no++ ?></td>
				<td><?= htmlspecialchars($item['nama_tempat']) ?></td>
				<td><?= htmlspecialchars($item['alamat']) ?></td>
				<td><?= htmlspecialchars($item['nama_kecamatan']) ?></td>
				<td><?= htmlspecialchars($item['telepon']) ?></td>
				<td style="text-align: center;">
					<?php 
					$status = $item['review_status'] ?? 'pending';
					if ($status === 'pending'): 
					?>
						<span style="background: linear-gradient(135deg, #ffc107, #e0a800); color: #000; padding: 4px 10px; border-radius: 12px; font-size: 0.8em; font-weight: 600; display: inline-block; white-space: nowrap;">
							 Pending
						</span>
					<?php elseif ($status === 'approved'): ?>
						<span style="background: linear-gradient(135deg, #28a745, #218838); color: #fff; padding: 4px 10px; border-radius: 12px; font-size: 0.8em; font-weight: 600; display: inline-block; white-space: nowrap;">
							 Approved
						</span>
					<?php elseif ($status === 'rejected'): ?>
						<span style="background: linear-gradient(135deg, #dc3545, #c82333); color: #fff; padding: 4px 10px; border-radius: 12px; font-size: 0.8em; font-weight: 600; display: inline-block; white-space: nowrap;">
							 Rejected
						</span>
					<?php endif; ?>
				</td>
				<td>
					<strong><?= htmlspecialchars($item['deleted_by_username'] ?? 'Unknown') ?></strong>
				</td>
				<td style="text-align: center;">
					<?php if (!empty($item['reviewed_by_username'])): ?>
						<span style="background: rgba(40, 167, 69, 0.2); padding: 4px 10px; border-radius: 8px; font-weight: 600; color: #28a745; display: inline-block;">
							👤 <?= htmlspecialchars($item['reviewed_by_username']) ?>
						</span>
					<?php else: ?>
						<span style="color: #888; font-style: italic; font-size: 0.85em;">-</span>
					<?php endif; ?>
				</td>
				<td>
					<?= DateHelper::format($item['deleted_at'], 'd F Y H:i') ?>
					<br><small style="color: #fbbf24;">(<?= DateHelper::diffHuman($item['deleted_at']) ?>)</small>
				</td>
				<td>
					<?php 
					// WEEK 9: STRICT MODE - Restore Logic
					$status = $item['review_status'] ?? 'pending';
					$userRole = $currentUser['role'] ?? '';
					
					if ($status === 'pending'): 
						// PENDING: Manager/Admin harus review dulu (Approve/Reject), tidak bisa langsung restore
					?>
						<button disabled class="btn" style="padding: 5px 10px; font-size: 0.85em; background: #666; cursor: not-allowed; opacity: 0.5;" title="Data pending harus direview dulu (Approve/Reject). Klik 'Review Pending' untuk memproses.">
							Pending Review
						</button>
						<br><small style="color: #fbbf24; font-size: 0.75em;">Harus direview</small>
					
					<?php elseif ($status === 'approved'): ?>
						<!-- APPROVED: Admin bisa restore (jika salah approve) atau force delete -->
						<?php if ($userRole === 'admin'): ?>
							<form method="POST" action="index.php?c=restore&a=restore" style="display: inline;">
								<input type="hidden" name="id" value="<?= $item['id'] ?>">
								<button type="submit" class="btn btn-success" style="padding: 5px 10px; font-size: 0.85em;" onclick="return confirm('Restore data yang sudah diapprove?\n\nData akan dikembalikan ke Tempat Makan.')">
									↩️ Restore
								</button>
							</form>
							<form method="POST" action="index.php?c=restore&a=permanentDelete" style="display: inline;">
								<input type="hidden" name="id" value="<?= $item['id'] ?>">
								<button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.85em;" onclick="return confirm('PERHATIAN!\n\nData akan dihapus PERMANEN dan tidak bisa dikembalikan.\n\nYakin?')">
									 Hapus Permanen
								</button>
							</form>
						<?php else: ?>
							<!-- Manager tidak bisa aksi pada data approved, hanya Admin -->
							<button disabled class="btn" style="padding: 5px 10px; font-size: 0.85em; background: #666; cursor: not-allowed; opacity: 0.5;" title="Hanya Admin yang bisa menghapus permanen atau restore data approved">
								 Admin Only
							</button>
						<?php endif; ?>
					
					<?php else: ?>
						<!-- Status lainnya (rejected, dll) - seharusnya tidak muncul di sini -->
						<span style="color: #888; font-style: italic;">-</span>
					<?php endif; ?>
				</td>
			</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<!-- WEEK 7: JavaScript for Bulk Actions -->
	<script>
		function toggleCheckAll() {
			const checkAll = document.getElementById('checkAll');
			const checkboxes = document.querySelectorAll('.item-checkbox');
			checkboxes.forEach(checkbox => {
				checkbox.checked = checkAll.checked;
			});
			updateSelectedCount();
		}

		function selectAll() {
			document.getElementById('checkAll').checked = true;
			toggleCheckAll();
		}

		function updateSelectedCount() {
			const checkboxes = document.querySelectorAll('.item-checkbox:checked');
			const count = checkboxes.length;
			const countEl = document.getElementById('selectedCount');
			
			if (count > 0) {
				countEl.textContent = `${count} data dipilih`;
			} else {
				countEl.textContent = '';
			}
		}

		function getSelectedIds() {
			const checkboxes = document.querySelectorAll('.item-checkbox:checked');
			const ids = [];
			checkboxes.forEach(checkbox => {
				ids.push(checkbox.value);
			});
			return ids;
		}

		function bulkRestore() {
			const ids = getSelectedIds();
			
			if (ids.length === 0) {
				alert('Pilih minimal 1 data untuk dipulihkan!');
				return;
			}

			if (!confirm(`Yakin ingin memulihkan ${ids.length} data terpilih?`)) {
				return;
			}

			// Create form and submit
			const form = document.createElement('form');
			form.method = 'POST';
			form.action = 'index.php?c=restore&a=bulkRestore';

			ids.forEach(id => {
				const input = document.createElement('input');
				input.type = 'hidden';
				input.name = 'ids[]';
				input.value = id;
				form.appendChild(input);
			});

			document.body.appendChild(form);
			form.submit();
		}

		function bulkDelete() {
			const ids = getSelectedIds();
			
			if (ids.length === 0) {
				alert('Pilih minimal 1 data untuk dihapus!');
				return;
			}

			if (!confirm(`⚠️ PERHATIAN!\n\n${ids.length} data akan dihapus PERMANEN dan tidak bisa dikembalikan.\n\nYakin ingin melanjutkan?`)) {
				return;
			}

			// Create form and submit
			const form = document.createElement('form');
			form.method = 'POST';
			form.action = 'index.php?c=restore&a=bulkDelete';

			ids.forEach(id => {
				const input = document.createElement('input');
				input.type = 'hidden';
				input.name = 'ids[]';
				input.value = id;
				form.appendChild(input);
			});

			document.body.appendChild(form);
			form.submit();
		}
	</script>
<?php endif; ?>