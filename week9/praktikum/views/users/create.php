<?php
/**
 * WEEK 8: USER MANAGEMENT - CREATE
 * Form tambah user baru (Admin only)
 */

require_once __DIR__ . '/../header.php';
require_once __DIR__ . '/../../app/Session/SessionManager.php';

$old = SessionManager::getFlash('old', []);
$errors = SessionManager::getFlash('errors', []);
?>

<style>
    .page-header {
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid #8b2e24;
    }

    .page-header h2 {
        color: #ffffff;
        font-size: 28px;
        margin: 0 0 10px 0;
    }

    .breadcrumb {
        color: #ffd4cc;
        font-size: 14px;
    }

    .breadcrumb a {
        color: #c44536;
        text-decoration: none;
    }

    .breadcrumb a:hover {
        color: #ffffff;
    }

    .form-container {
        background: rgba(45, 10, 7, 0.5);
        padding: 30px;
        border-radius: 10px;
        border: 1px solid #8b2e24;
        max-width: 800px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #ffd4cc;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .form-group label .required {
        color: #ff6b7a;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        background: rgba(45, 10, 7, 0.6);
        border: 2px solid #8b2e24;
        border-radius: 8px;
        color: #ffffff;
        font-size: 15px;
        transition: all 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: #c44536;
        background: rgba(45, 10, 7, 0.8);
        box-shadow: 0 0 10px rgba(196, 69, 54, 0.3);
    }

    .form-control.error {
        border-color: #dc3545;
    }

    .error-message {
        color: #ff6b7a;
        font-size: 13px;
        margin-top: 5px;
    }

    .form-help {
        color: #ffd4cc;
        font-size: 13px;
        margin-top: 5px;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #8b2e24;
    }

    select.form-control {
        cursor: pointer;
    }
</style>

<div class="page-header">
    <h2>➕ Tambah User Baru</h2>
    <div class="breadcrumb">
        <a href="/week9/praktikum/index.php?page=dashboard">Dashboard</a> / 
        <a href="/week9/praktikum/index.php?page=users">User</a> / 
        Tambah User
    </div>
</div>

<?php if (SessionManager::hasFlash('error')): ?>
    <div class="alert alert-error">
        ✗ <?= SessionManager::getFlash('error') ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <form method="POST" action="/week9/praktikum/index.php?page=users&a=store">
        
        <div class="form-group">
            <label for="username">
                Username <span class="required">*</span>
            </label>
            <input 
                type="text" 
                class="form-control <?= isset($errors['username']) ? 'error' : '' ?>" 
                id="username" 
                name="username" 
                value="<?= htmlspecialchars($old['username'] ?? '') ?>"
                placeholder="Masukkan username"
                required
            >
            <?php if (isset($errors['username'])): ?>
                <div class="error-message"><?= $errors['username'] ?></div>
            <?php endif; ?>
            <div class="form-help">Minimal 4 karakter, hanya huruf dan angka</div>
        </div>

        <div class="form-group">
            <label for="password">
                Password <span class="required">*</span>
            </label>
            <input 
                type="password" 
                class="form-control <?= isset($errors['password']) ? 'error' : '' ?>" 
                id="password" 
                name="password" 
                placeholder="Masukkan password"
                required
            >
            <?php if (isset($errors['password'])): ?>
                <div class="error-message"><?= $errors['password'] ?></div>
            <?php endif; ?>
            <div class="form-help">Minimal 6 karakter</div>
        </div>

        <div class="form-group">
            <label for="password_confirm">
                Konfirmasi Password <span class="required">*</span>
            </label>
            <input 
                type="password" 
                class="form-control <?= isset($errors['password_confirm']) ? 'error' : '' ?>" 
                id="password_confirm" 
                name="password_confirm" 
                placeholder="Ulangi password"
                required
            >
            <?php if (isset($errors['password_confirm'])): ?>
                <div class="error-message"><?= $errors['password_confirm'] ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="nama_lengkap">
                Nama Lengkap <span class="required">*</span>
            </label>
            <input 
                type="text" 
                class="form-control <?= isset($errors['nama_lengkap']) ? 'error' : '' ?>" 
                id="nama_lengkap" 
                name="nama_lengkap" 
                value="<?= htmlspecialchars($old['nama_lengkap'] ?? '') ?>"
                placeholder="Masukkan nama lengkap"
                required
            >
            <?php if (isset($errors['nama_lengkap'])): ?>
                <div class="error-message"><?= $errors['nama_lengkap'] ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">
                Email <span class="required">*</span>
            </label>
            <input 
                type="email" 
                class="form-control <?= isset($errors['email']) ? 'error' : '' ?>" 
                id="email" 
                name="email" 
                value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                placeholder="contoh@email.com"
                required
            >
            <?php if (isset($errors['email'])): ?>
                <div class="error-message"><?= $errors['email'] ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="role">
                Role <span class="required">*</span>
            </label>
            <select 
                class="form-control <?= isset($errors['role']) ? 'error' : '' ?>" 
                id="role" 
                name="role"
                required
            >
                <option value="">-- Pilih Role --</option>
                <option value="admin" <?= ($old['role'] ?? '') === 'admin' ? 'selected' : '' ?>>
                    Admin - Full Access
                </option>
                <option value="manager" <?= ($old['role'] ?? '') === 'manager' ? 'selected' : '' ?>>
                    Manager - Limited Access
                </option>
                <option value="staff" <?= ($old['role'] ?? 'staff') === 'staff' ? 'selected' : '' ?>>
                    Staff - View Only
                </option>
            </select>
            <?php if (isset($errors['role'])): ?>
                <div class="error-message"><?= $errors['role'] ?></div>
            <?php endif; ?>
            <div class="form-help">
                Admin: Full access | Manager: View, Create, Edit | Staff: View only
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                💾 Simpan User
            </button>
            <a href="/week9/praktikum/index.php?page=users" class="btn btn-danger">
                ✖ Batal
            </a>
        </div>

    </form>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
