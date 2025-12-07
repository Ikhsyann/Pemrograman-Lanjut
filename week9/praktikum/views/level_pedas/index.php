<?php if (isset($flash) && is_array($flash) && isset($flash['type']) && isset($flash['message'])): ?>
    <div class="alert alert-<?= $flash['type'] == 'success' ? 'success' : 'error' ?>">
        <?= htmlspecialchars($flash['message']) ?>
    </div>
<?php endif; ?>

<h2 style="color: #ffffffff; margin-bottom: 20px;">Data Level Pedas</h2>

<div class="btn-container">
    <a href="index.php?c=level_pedas&a=create" class="btn btn-primary">+ Tambah Level Pedas</a>
</div>

<?php if (empty($data)): ?>
    <div class="no-data">
        <h3>Belum ada data level pedas</h3>
        <p>Klik tombol "Tambah Level Pedas" untuk menambah data</p>
    </div>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Level</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($data as $item): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($item['nama_level']) ?></td>
                <td><?= htmlspecialchars($item['deskripsi'] ?? '-') ?></td>
                <td>
                    <a href="index.php?c=level_pedas&a=edit&id=<?= $item['id'] ?>" class="btn btn-warning">Edit</a>
                    <form method="POST" action="index.php?c=level_pedas&a=delete" style="display: inline;">
                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>