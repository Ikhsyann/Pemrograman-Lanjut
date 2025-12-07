<?php if (isset($flash) && is_array($flash) && isset($flash['type']) && isset($flash['message'])): ?>
    <div class="alert alert-<?= $flash['type'] == 'success' ? 'success' : 'error' ?>">
        <?= htmlspecialchars($flash['message']) ?>
    </div>
<?php endif; ?>

<h2 style="color: #ffffffff; margin-bottom: 20px;">Data Lokasi</h2>

<div class="btn-container">
    <a href="index.php?c=lokasi&a=create" class="btn btn-primary">+ Tambah Lokasi</a>
</div>

<?php if (empty($data)): ?>
    <div class="no-data">
        <h3>Belum ada data lokasi</h3>
        <p>Klik tombol "Tambah Lokasi" untuk menambah data</p>
    </div>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kecamatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($data as $item): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($item['nama_kecamatan']) ?></td>
                <td>
                    <a href="index.php?c=lokasi&a=edit&id=<?= $item['id'] ?>" class="btn btn-warning">Edit</a>
                    <form method="POST" action="index.php?c=lokasi&a=delete" style="display: inline;">
                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>