<?php
/**
 * WEEK 8: STAFF DASHBOARD
 * View-only access - cannot create, edit, or delete
 */

require_once __DIR__ . '/../header.php';
?>

<style>
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: linear-gradient(135deg, #9e3a2e 0%, #631d16 100%);
        padding: 25px;
        border-radius: 12px;
        border: 2px solid #c44536;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        transition: all 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(196, 69, 54, 0.3);
        border-color: #d95b49;
    }

    .stat-card .icon {
        font-size: 40px;
        margin-bottom: 10px;
    }

    .stat-card .number {
        font-size: 36px;
        font-weight: bold;
        color: #ffffff;
        margin: 10px 0;
    }

    .stat-card .label {
        font-size: 14px;
        color: #ffd4cc;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .dashboard-section {
        background: rgba(99, 29, 22, 0.3);
        padding: 25px;
        border-radius: 12px;
        margin-bottom: 25px;
        border: 1px solid #8b2e24;
    }

    .dashboard-section h2 {
        color: #ffd4cc;
        margin-bottom: 20px;
        font-size: 24px;
        border-bottom: 2px solid #8b2e24;
        padding-bottom: 10px;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    .table th {
        background: #631d16;
        color: #ffffff;
        padding: 12px;
        text-align: left;
        border: 1px solid #8b2e24;
        font-weight: 600;
    }

    .table td {
        padding: 12px;
        border: 1px solid #4a1410;
        color: #ffd4cc;
    }

    .table tr:hover {
        background: rgba(99, 29, 22, 0.2);
    }

    .welcome-banner {
        background: linear-gradient(135deg, #9e3a2e 0%, #631d16 100%);
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 30px;
        text-align: center;
        border: 2px solid #8b2e24;
        box-shadow: 0 5px 20px rgba(255, 7, 7, 0.3);
    }

    .welcome-banner h1 {
        color: #ffffffff;
        font-size: 32px;
        margin-bottom: 10px;
    }

    .welcome-banner p {
        color: #ffffffff;
        font-size: 16px;
        font-weight: 600;
    }

    .quick-actions {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 20px;
        justify-content: center;
    }

    .quick-btn {
        padding: 12px 24px;
        background: linear-gradient(135deg, #631d16, #4a1410);
        color: #fff;
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.3s;
        border: 1px solid #8b2e24;
        font-weight: 600;
    }

    .quick-btn:hover {
        background: linear-gradient(135deg, #9e3a2e, #631d16);
        box-shadow: 0 5px 15px rgba(99, 29, 22, 0.4);
        transform: translateY(-2px);
    }

    .permission-note {
        background: rgba(40, 167, 69, 0.1);
        border: 1px solid #28a745;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        color: #7dff8f;
    }

    .permission-note strong {
        color: #34ce57;
    }

    .view-only-badge {
        display: inline-block;
        padding: 5px 15px;
        background: rgba(40, 167, 69, 0.2);
        border: 1px solid #28a745;
        border-radius: 20px;
        color: #7dff8f;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-left: 10px;
    }
</style>

<div class="welcome-banner">
    <h1>Selamat Datang, <?= htmlspecialchars($user['nama_lengkap']) ?>!</h1>
    <p>Role: <strong>Staff</strong> <span class="view-only-badge">View Only</span></p>
    <div class="quick-actions">
        <a href="/week9/praktikum/index.php?c=tempat_makan" class="quick-btn">Lihat Tempat Makan</a>
        <a href="/week9/praktikum/index.php?c=menu" class="quick-btn">Lihat Menu</a>
        <a href="/week9/praktikum/index.php?c=rating" class="quick-btn">Lihat Rating</a>
    </div>
</div>

<div class="permission-note">
    <strong>Info Akses:</strong> Sebagai Staff, Anda hanya dapat <strong>melihat data</strong>. 
    Untuk menambah, mengedit, atau menghapus data, silakan hubungi Manager atau Admin.
</div>

<!-- Statistics Cards -->
<div class="dashboard-grid">
    <div class="stat-card">
        <div class="number"><?= $stats['total_tempat_makan'] ?></div>
        <div class="label">Total Tempat Makan</div>
    </div>

    <div class="stat-card">
        <div class="number"><?= $stats['total_menu'] ?></div>
        <div class="label">Total Menu</div>
    </div>

    <div class="stat-card">
        <div class="number"><?= number_format($stats['avg_rating'], 1) ?></div>
        <div class="label">Rata-rata Rating</div>
    </div>

    <div class="stat-card">
        <div class="number"><?= $stats['total_rating'] ?></div>
        <div class="label">Total Review</div>
    </div>
</div>

<!-- Recent Tempat Makan -->
<?php if (!empty($stats['recent_tempat_makan'])): ?>
<div class="dashboard-section">
    <h2>Tempat Makan Terbaru</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Nama Tempat</th>
                <th>Lokasi</th>
                <th>Telepon</th>
                <th>Alamat</th>
                <th>Jam Operasional</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($stats['recent_tempat_makan'] as $tempat): ?>
            <tr>
                <td><strong><?= htmlspecialchars($tempat['nama_tempat']) ?></strong></td>
                <td><?= htmlspecialchars($tempat['nama_lokasi'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($tempat['telepon']) ?></td>
                <td><?= htmlspecialchars($tempat['alamat']) ?></td>
                <td><?= $tempat['jam_buka'] ?> - <?= $tempat['jam_tutup'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<!-- Recent Ratings -->
<?php if (!empty($stats['recent_ratings'])): ?>
<div class="dashboard-section">
    <h2>Review Terbaru</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Tempat Makan</th>
                <th>Reviewer</th>
                <th>Rating</th>
                <th>Komentar</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            require_once __DIR__ . '/../../app/Helpers/DateHelper.php';
            foreach ($stats['recent_ratings'] as $rating): 
            ?>
            <tr>
                <td><strong><?= htmlspecialchars($rating['nama_tempat'] ?? 'N/A') ?></strong></td>
                <td><?= htmlspecialchars($rating['nama_reviewer']) ?></td>
                <td>
                    <?php for ($i = 0; $i < $rating['nilai_rating']; $i++): ?>⭐<?php endfor; ?>
                    (<?= $rating['nilai_rating'] ?>/5)
                </td>
                <td><?= htmlspecialchars($rating['komentar'] ?? '-') ?></td>
                <td><?= DateHelper::format($rating['tanggal_rating'], 'd M Y') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../footer.php'; ?>
