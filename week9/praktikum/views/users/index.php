<?php
/**
 * WEEK 8: USER MANAGEMENT - INDEX
 * List all users (Admin only)
 */

require_once __DIR__ . '/../header.php';
require_once __DIR__ . '/../../app/Session/SessionManager.php';
?>

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid #8b2e24;
    }

    .page-header h2 {
        color: #ffffff;
        font-size: 28px;
        margin: 0;
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
        background: rgba(45, 10, 7, 0.5);
        border-radius: 10px;
        overflow: hidden;
    }

    .users-table thead {
        background: linear-gradient(135deg, #9e3a2e, #631d16);
    }

    .users-table th {
        padding: 15px;
        text-align: left;
        color: #ffffff;
        font-weight: 600;
        border-bottom: 2px solid #8b2e24;
    }

    .users-table td {
        padding: 15px;
        color: #ffd4cc;
        border-bottom: 1px solid #4a1410;
    }

    .users-table tr:hover {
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

    .badge-active {
        background: linear-gradient(135deg, #ff5353ff, #966464ff);
        color: #fff;
    }

    .badge-inactive {
        background: linear-gradient(135deg, #6c757d, #5a6268);
        color: #fff;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 13px;
        border-radius: 5px;
    }

    .btn-icon {
        padding: 6px 10px;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #79a8dc;
    }

    .empty-state-icon {
        font-size: 64px;
        margin-bottom: 20px;
    }
</style>

<div class="page-header">
    <h2> Manajemen User</h2>
    <a href="/week9/praktikum/index.php?page=users&a=create" class="btn btn-primary">
         Tambah User
    </a>
</div>

<?php
// Display flash messages
if (SessionManager::hasFlash('success')): ?>
    <div class="alert alert-success">
        ✓ <?= SessionManager::getFlash('success') ?>
    </div>
<?php endif; ?>

<?php if (SessionManager::hasFlash('error')): ?>
    <div class="alert alert-error">
        ✗ <?= SessionManager::getFlash('error') ?>
    </div>
<?php endif; ?>

<?php if (empty($users)): ?>
    <div class="empty-state">
        <div class="empty-state-icon">👤</div>
        <h3>Belum ada user</h3>
        <p>Klik tombol "Tambah User" untuk menambahkan user baru</p>
    </div>
<?php else: ?>
    <table class="users-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Last Login</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            require_once __DIR__ . '/../../app/Helpers/DateHelper.php';
            foreach ($users as $user): 
            ?>
            <tr>
                <td><?= $user['id_user'] ?></td>
                <td><strong><?= htmlspecialchars($user['username']) ?></strong></td>
                <td><?= htmlspecialchars($user['nama_lengkap']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td>
                    <span class="badge badge-<?= strtolower($user['role']) ?>">
                        <?= ucfirst($user['role']) ?>
                    </span>
                </td>
                <td>
                    <span class="badge badge-<?= $user['is_active'] ? 'active' : 'inactive' ?>">
                        <?= $user['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                    </span>
                </td>
                <td>
                    <?php 
                    if ($user['last_login']) {
                        echo DateHelper::diffHuman($user['last_login']);
                    } else {
                        echo '<span style="color: #ff0000ff;">Belum pernah login</span>';
                    }
                    ?>
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="/week9/praktikum/index.php?page=users&a=edit&id=<?= $user['id_user'] ?>" 
                           class="btn btn-warning btn-sm">
                             Edit
                        </a>
                        
                        <?php if ($user['is_active']): ?>
                            <form method="POST" 
                                  action="/week9/praktikum/index.php?page=users&a=delete" 
                                  style="display: inline;"
                                  onsubmit="return confirm('Yakin ingin menonaktifkan user ini?')">
                                <input type="hidden" name="id" value="<?= $user['id_user'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">
                                     Nonaktifkan
                                </button>
                            </form>
                        <?php else: ?>
                            <form method="POST" 
                                  action="/week9/praktikum/index.php?page=users&a=activate" 
                                  style="display: inline;">
                                <input type="hidden" name="id" value="<?= $user['id_user'] ?>">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    ✓ Aktifkan
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require_once __DIR__ . '/../footer.php'; ?>
