<?php
/**
 * WEEK 8: ADMIN DASHBOARD
 * Full access dashboard with all statistics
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
        box-shadow: 0 5px 15px rgba(99, 29, 22, 0.4);
        transition: all 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(196, 69, 54, 0.5);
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
        color: #ffdddd;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .dashboard-section {
        background: rgba(99, 29, 22, 0.15);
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

    .badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-admin {
        background: linear-gradient(135deg, #631d16, #4a1410);
        color: #fff;
    }

    .badge-manager {
        background: linear-gradient(135deg, #9e3a2e, #7a2419);
        color: #fff;
    }

    .badge-staff {
        background: linear-gradient(135deg, #d95b49, #ba4738);
        color: #fff;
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
</style>

<div class="welcome-banner">
    <h1>Selamat Datang, <?= htmlspecialchars($user['nama_lengkap']) ?>!</h1>
    <p>Role: <strong>Administrator</strong> | Akses Penuh Sistem</p>
    <div class="quick-actions">
        <a href="/week9/praktikum/index.php?page=users" class="quick-btn">Kelola User</a>
        <a href="/week9/praktikum/index.php?c=tempat_makan" class="quick-btn">Kelola Tempat Makan</a>
        <a href="/week9/praktikum/index.php?c=menu" class="quick-btn">Kelola Menu</a>
        <a href="/week9/praktikum/index.php?c=rating" class="quick-btn">Kelola Rating</a>
    </div>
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
        <div class="number"><?= $stats['total_users'] ?></div>
        <div class="label">Total Users</div>
    </div>
</div>

<!-- Users by Role -->
<div class="dashboard-section">
    <h2>Users by Role</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Role</th>
                <th>Jumlah</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $totalUsers = $stats['total_users'];
            foreach ($stats['users_by_role'] as $roleData): 
                $percentage = $totalUsers > 0 ? ($roleData['count'] / $totalUsers * 100) : 0;
            ?>
            <tr>
                <td>
                    <span class="badge badge-<?= strtolower($roleData['role']) ?>">
                        <?= ucfirst($roleData['role']) ?>
                    </span>
                </td>
                <td><?= $roleData['count'] ?></td>
                <td><?= number_format($percentage, 1) ?>%</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Recent Users -->
<?php if (!empty($stats['recent_users'])): ?>
<div class="dashboard-section">
    <h2>User Terbaru</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Username</th>
                <th>Nama Lengkap</th>
                <th>Role</th>
                <th>Terdaftar</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($stats['recent_users'] as $recentUser): ?>
            <tr>
                <td><?= htmlspecialchars($recentUser['username']) ?></td>
                <td><?= htmlspecialchars($recentUser['nama_lengkap']) ?></td>
                <td>
                    <span class="badge badge-<?= strtolower($recentUser['role']) ?>">
                        <?= ucfirst($recentUser['role']) ?>
                    </span>
                </td>
                <td>
                    <?php
                    require_once __DIR__ . '/../../app/Helpers/DateHelper.php';
                    echo DateHelper::diffHuman($recentUser['created_at']);
                    ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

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
                <th>Ditambahkan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($stats['recent_tempat_makan'] as $tempat): ?>
            <tr>
                <td><?= htmlspecialchars($tempat['nama_tempat']) ?></td>
                <td><?= htmlspecialchars($tempat['nama_lokasi'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($tempat['telepon']) ?></td>
                <td><?= DateHelper::diffHuman($tempat['created_at']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<!-- Recent Ratings -->
<?php if (!empty($stats['recent_ratings'])): ?>
<div class="dashboard-section">
    <h2>Rating Terbaru</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Tempat Makan</th>
                <th>Nama Reviewer</th>
                <th>Rating</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($stats['recent_ratings'] as $rating): ?>
            <tr>
                <td><?= htmlspecialchars($rating['nama_tempat'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($rating['nama_reviewer']) ?></td>
                <td>
                    <?php for ($i = 0; $i < $rating['nilai_rating']; $i++): ?>⭐<?php endfor; ?>
                    (<?= $rating['nilai_rating'] ?>)
                </td>
                <td><?= DateHelper::format($rating['tanggal_rating'], 'd M Y') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../footer.php'; ?>
