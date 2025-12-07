# 📚 DOKUMENTASI WEEK 8 - Ayam Geprek Balikpapan

**Nama**: Muhammad Ikhsyan  
**NIM**: 10241049  
**Tugas**: Week 8 - Authentication & Authorization (RBAC)

---

## 🎯 OVERVIEW TUGAS WEEK 8

Week 8 adalah implementasi lengkap **Authentication & Authorization** dengan fokus pada:
1. **Login System** - Session-based authentication dengan bcrypt
2. **Password Security** - Hash & verification
3. **Middleware Pattern** - Request filtering
4. **Role-Based Access Control (RBAC)** - 3 role berbeda
5. **Multi-Role Dashboard** - Dashboard sesuai permission
6. **User Management** - CRUD users (Admin only)

---

## 📁 STRUKTUR FILE BARU WEEK 8

```
praktikum/
├── app/
│   ├── Session/
│   │   ├── SessionManager.php          [BARU] Handle session operations
│   │   └── SessionGuard.php            [BARU] Protect routes
│   │
│   ├── Middleware/
│   │   ├── Middleware.php              [BARU] Base middleware class
│   │   ├── AuthMiddleware.php          [BARU] Check authentication
│   │   └── RoleMiddleware.php          [BARU] Check permissions
│   │
│   └── (existing) Validators, Helpers, Security, Factories
│
├── models/
│   ├── User.php                        [BARU] User model
│   ├── TempatMakan.php                 [UPDATE] +3 methods statistik
│   ├── Menu.php                        [UPDATE] +1 method statistik
│   └── Rating.php                      [UPDATE] +3 methods statistik
│
├── controllers/
│   ├── AuthController.php              [BARU] Login, logout
│   ├── DashboardController.php         [BARU] Multi-role dashboard
│   ├── UserController.php              [BARU] CRUD users (admin only)
│   ├── TempatMakanController.php       [UPDATE] +middleware & RBAC
│   ├── MenuController.php              [UPDATE] +middleware & RBAC
│   ├── RatingController.php            [UPDATE] +middleware & RBAC
│   └── RestoreController.php           [UPDATE] +middleware & RBAC
│
├── views/
│   ├── header.php                      [UPDATE] Role-based navigation
│   │
│   ├── auth/
│   │   └── login.php                   [BARU] Halaman login
│   │
│   ├── dashboard/
│   │   ├── admin.php                   [BARU] Dashboard admin
│   │   ├── manager.php                 [BARU] Dashboard manager
│   │   └── staff.php                   [BARU] Dashboard staff
│   │
│   └── users/
│       ├── index.php                   [BARU] List users
│       ├── create.php                  [BARU] Form tambah user
│       └── edit.php                    [BARU] Form edit user
│
├── config/
│   └── users_table.sql                 [BARU] Table users + seeder
│
├── index.php                           [UPDATE] +authentication routing
└── README_WEEK8.md                     [BARU] Dokumentasi ini
```

---

## 1️⃣ AUTHENTICATION SYSTEM

### A. **Login & Session Management**

**File**: `app/Session/SessionManager.php`

**Fitur**:
- Start/destroy session
- Set/get session data
- Flash messages
- Session timeout (30 menit)
- User authentication state

**Contoh Penggunaan**:
```php
// Set user session after login
SessionManager::setUser($user);

// Check if authenticated
if (SessionManager::isAuthenticated()) {
    // User sudah login
}

// Get current user
$currentUser = SessionManager::getUser();

// Flash message
SessionManager::flash('success', 'Login berhasil!');
```

### B. **Password Security dengan Bcrypt**

**File**: `models/User.php`

**Hash Password** (saat create user):
```php
password_hash($password, PASSWORD_BCRYPT)
```

**Verify Password** (saat login):
```php
password_verify($inputPassword, $hashedPassword)
```

**Keamanan**:
- ✅ Password TIDAK disimpan plain text
- ✅ Menggunakan algoritma bcrypt (industry standard)
- ✅ Setiap password punya unique salt
- ✅ Tidak bisa di-reverse

---

## 2️⃣ MIDDLEWARE PATTERN

### A. **Authentication Middleware**

**File**: `app/Middleware/AuthMiddleware.php`

**Fungsi**: Cek apakah user sudah login

```php
$authMiddleware = new AuthMiddleware();
$authMiddleware->handle(); // Redirect ke login jika belum login
```

### B. **Role Middleware**

**File**: `app/Middleware/RoleMiddleware.php`

**Fungsi**: Cek role & permissions user

**Permission Matrix**:
| Permission | Admin | Manager | Staff |
|------------|-------|---------|-------|
| view | ✅ | ✅ | ✅ |
| create | ✅ | ✅ | ❌ |
| edit | ✅ | ✅ | ❌ |
| delete | ✅ | ❌ | ❌ |
| manage_users | ✅ | ❌ | ❌ |
| restore | ✅ | ✅ | ❌ |
| force_delete | ✅ | ❌ | ❌ |

**Contoh Penggunaan**:
```php
// Require specific permission
RoleMiddleware::requirePermission('create');

// Check permission
if (RoleMiddleware::canDelete()) {
    // Show delete button
}

// Check role
if (RoleMiddleware::isAdmin()) {
    // Show admin features
}
```

---

## 3️⃣ ROLE-BASED ACCESS CONTROL (RBAC)

### **3 Role Berbeda**:

#### 🔴 **ADMIN** - Full Access
**Permissions**:
- ✅ View semua data
- ✅ Create, Edit, Delete data
- ✅ Manage users (CRUD)
- ✅ Force delete permanent
- ✅ View reports
- ✅ Access restore

**Dashboard**: Full statistics + user management

#### 🟡 **MANAGER** - Operational Access
**Permissions**:
- ✅ View semua data
- ✅ Create & Edit data
- ✅ Access restore
- ✅ View reports
- ❌ Delete data
- ❌ Manage users

**Dashboard**: Operational statistics

#### 🟢 **STAFF** - View Only
**Permissions**:
- ✅ View semua data
- ❌ Create, Edit, Delete
- ❌ Restore data
- ❌ Manage users

**Dashboard**: Basic statistics (read-only)

---

## 4️⃣ IMPLEMENTASI DI CONTROLLERS

### **Pattern yang Digunakan**:

```php
class TempatMakanController extends Controller {
    public function __construct() {
        // 1. Check authentication
        $authMiddleware = new AuthMiddleware();
        $authMiddleware->handle();
        
        // Initialize models...
    }
    
    public function index() {
        // 2. Check permission
        RoleMiddleware::requirePermission('view');
        
        // Logic...
    }
    
    public function create() {
        // Manager & Admin only
        RoleMiddleware::requirePermission('create');
        
        // Logic...
    }
    
    public function delete() {
        // Admin only
        RoleMiddleware::requirePermission('delete');
        
        // Logic...
    }
}
```

### **Controllers yang Sudah Diupdate**:
- ✅ `TempatMakanController.php`
- ✅ `MenuController.php`
- ✅ `RatingController.php`
- ✅ `RestoreController.php` (Manager & Admin only)
- ✅ `UserController.php` (Admin only)

---

## 5️⃣ MULTI-ROLE DASHBOARD

### **Dashboard Admin** (`views/dashboard/admin.php`)
**Fitur**:
- 📊 Total tempat makan, menu, rating, users
- 👥 Users by role breakdown
- 🆕 Recent users
- 🍗 Recent tempat makan
- ⭐ Recent ratings
- 🔗 Quick actions: Manage users, tempat makan, menu, rating

### **Dashboard Manager** (`views/dashboard/manager.php`)
**Fitur**:
- 📊 Total tempat makan, menu, average rating
- 📍 Distribusi per lokasi
- 🍗 Recent tempat makan
- ⭐ Recent ratings
- ⚠️ Info: Tidak bisa delete & manage users

### **Dashboard Staff** (`views/dashboard/staff.php`)
**Fitur**:
- 📊 Basic statistics
- 🍗 Recent tempat makan
- ⭐ Recent reviews
- 👁️ View-only badge
- ℹ️ Info: Hanya bisa view data

---

## 6️⃣ USER MANAGEMENT (Admin Only)

### **Fitur**:
- ✅ List all users dengan status
- ✅ Create user baru
- ✅ Edit user (termasuk change password)
- ✅ Nonaktifkan user (soft delete)
- ✅ Aktivasi user
- ✅ Role assignment

### **Views**:
- `views/users/index.php` - List users
- `views/users/create.php` - Form tambah user
- `views/users/edit.php` - Form edit user

**Validasi**:
- Username: minimal 4 karakter, alphanumeric
- Password: minimal 6 karakter
- Email: format valid
- Role: admin, manager, atau staff

---

## 7️⃣ NAVIGATION ROLE-BASED

### **File**: `views/header.php`

**Fitur Baru**:
- 👤 User info box (nama, role, logout button)
- 🏠 Dashboard link
- 🔐 Role-based menu visibility
- 🚪 Logout button dengan confirmasi

**Menu Visibility**:
```
🏠 Dashboard       - Semua role
🍗 Tempat Makan    - Semua role
📋 Menu            - Semua role
⭐ Rating          - Semua role
♻️ Restore         - Manager & Admin only
👥 Users           - Admin only
```

---

## 📥 INSTALASI

### **1. Import Database**

```sql
-- Jalankan di phpMyAdmin atau MySQL:
SOURCE config/users_table.sql;
```

**Atau manual**:
1. Buka phpMyAdmin
2. Pilih database `ayam_geprek_balikpapan`
3. Import file `config/users_table.sql`

### **2. Test Credentials**

```
🔴 Admin:
Username: admin
Password: 1

🟡 Manager:
Username: manager
Password: 1

🟢 Staff:
Username: staff
Password: 1
```

### **3. Akses Aplikasi**

```
http://localhost/week9/praktikum/index.php?page=login
```

---

## 🧪 TESTING GUIDE

### **Test 1: Login & Authentication**
1. Akses login page
2. Login dengan user admin (admin/1)
3. ✅ Harus redirect ke dashboard admin
4. ✅ Header menampilkan info user
5. ✅ Navigation menu sesuai role

### **Test 2: Permission - Staff (View Only)**
1. Login sebagai staff (staff/1)
2. ✅ Bisa lihat tempat makan, menu, rating
3. ❌ TIDAK ada button "Tambah"
4. ❌ TIDAK ada button "Edit" & "Hapus"
5. ❌ TIDAK ada menu "Restore"
6. ❌ TIDAK ada menu "Users"

### **Test 3: Permission - Manager (Create & Edit)**
1. Login sebagai manager (manager/1)
2. ✅ Bisa lihat, tambah, edit data
3. ✅ Ada menu "Restore"
4. ❌ TIDAK ada button "Hapus"
5. ❌ TIDAK ada menu "Users"

### **Test 4: Permission - Admin (Full Access)**
1. Login sebagai admin (admin/1)
2. ✅ Bisa lihat, tambah, edit, hapus
3. ✅ Ada menu "Restore"
4. ✅ Ada menu "Users"
5. ✅ Bisa force delete di restore
6. ✅ Bisa manage users

### **Test 5: User Management (Admin Only)**
1. Login sebagai admin
2. Klik menu "Users"
3. ✅ Lihat list users
4. ✅ Tambah user baru dengan role staff
5. ✅ Edit user (ubah nama, role)
6. ✅ Nonaktifkan user
7. ✅ Aktifkan user kembali

### **Test 6: Session Timeout**
1. Login ke aplikasi
2. Tunggu 30 menit (atau ubah timeout di code)
3. ✅ Harus otomatis logout
4. ✅ Redirect ke login dengan pesan error

### **Test 7: Direct URL Access (Security)**
1. Login sebagai staff
2. Coba akses URL: `index.php?page=users`
3. ✅ Harus redirect dengan error "Tidak punya akses"
4. Coba akses URL: `index.php?c=restore&a=index`
5. ✅ Harus redirect dengan error "Tidak punya akses"

### **Test 8: Logout**
1. Login dengan user apapun
2. Klik button "Logout" di header
3. ✅ Confirm dialog muncul
4. ✅ Redirect ke login page
5. ✅ Flash message "Berhasil logout"
6. Coba akses URL protected
7. ✅ Redirect ke login

---

## 🔐 SECURITY FEATURES

### **1. Password Security**
- ✅ Bcrypt hashing (tidak reversible)
- ✅ Unique salt per password
- ✅ Cost factor 10 (recommended)

### **2. Session Security**
- ✅ Session regeneration setelah login
- ✅ Session timeout (30 menit)
- ✅ Session validation di setiap request

### **3. Authorization**
- ✅ Middleware pattern
- ✅ Permission checking di backend
- ✅ UI hiding berdasarkan role
- ✅ Double validation (UI + backend)

### **4. CSRF Protection**
- ✅ CSRF token di form (Week 7)
- ✅ Token verification di controller

### **5. Input Sanitization**
- ✅ Sanitizer helper (Week 7)
- ✅ Validator class (Week 7)
- ✅ XSS prevention

---

## 🆚 PERBEDAAN WEEK 7 vs WEEK 8

| Feature | Week 7 | Week 8 |
|---------|--------|--------|
| **Login System** | ❌ Tidak ada | ✅ Session-based |
| **Users** | ❌ Tidak ada | ✅ Multi-role |
| **Authentication** | ❌ Public access | ✅ Protected routes |
| **Authorization** | ❌ Semua bisa apa saja | ✅ RBAC |
| **Dashboard** | ❌ Home page biasa | ✅ 3 dashboard berbeda |
| **Navigation** | ✅ Static menu | ✅ Role-based menu |
| **User Management** | ❌ Tidak ada | ✅ CRUD users |
| **Middleware** | ❌ Tidak ada | ✅ Auth & Role |

---

## 📊 STATISTIK KODE

### **File Baru**: 16 files
- 3 Session files
- 3 Middleware files
- 3 Controller files
- 1 Model file
- 5 View files
- 1 SQL file

### **File Diupdate**: 8 files
- 4 Controllers (TempatMakan, Menu, Rating, Restore)
- 3 Models (TempatMakan, Menu, Rating)
- 1 View (header.php)

### **Total Lines of Code**: ~3,500 lines

---

## 🎯 FITUR UNGGULAN WEEK 8

### **1. Complete Authentication System** ⭐⭐⭐⭐⭐
- Login dengan bcrypt
- Session management
- Session timeout
- Password security

### **2. Role-Based Access Control** ⭐⭐⭐⭐⭐
- 3 role dengan permission berbeda
- Permission matrix lengkap
- UI & backend validation

### **3. Middleware Pattern** ⭐⭐⭐⭐⭐
- Clean architecture
- Reusable components
- Easy to maintain

### **4. Multi-Role Dashboard** ⭐⭐⭐⭐⭐
- Dashboard sesuai role
- Statistics per role
- Role-specific actions

### **5. User Management** ⭐⭐⭐⭐
- CRUD complete
- Role assignment
- User activation

---

## 🚀 CARA PENGGUNAAN

### **Login**
```
1. Akses: index.php?page=login
2. Masukkan username & password
3. Klik "Login"
4. Redirect ke dashboard sesuai role
```

### **Logout**
```
1. Klik button "Logout" di header
2. Confirm logout
3. Redirect ke login page
```

### **Manage Users (Admin Only)**
```
1. Login sebagai admin
2. Klik menu "Users"
3. Klik "Tambah User"
4. Isi form & pilih role
5. Klik "Simpan User"
```

### **Edit User (Admin Only)**
```
1. Di halaman users
2. Klik button "Edit" pada user
3. Ubah data user
4. Password opsional (kosongkan jika tidak ubah)
5. Klik "Update User"
```

---

## 📝 CHECKLIST TUGAS WEEK 8

### **Database & Model** ✅
- [x] Tabel users dengan bcrypt password
- [x] Model User.php lengkap
- [x] Seeder 3 role

### **Authentication** ✅
- [x] Halaman login
- [x] AuthController (login, logout)
- [x] Password hashing
- [x] Session management
- [x] Session timeout

### **Middleware** ✅
- [x] Base Middleware class
- [x] AuthMiddleware (cek login)
- [x] RoleMiddleware (cek permission)
- [x] Implementasi di routes

### **RBAC** ✅
- [x] 3 role berbeda
- [x] Permission matrix
- [x] UI hide/show berdasarkan role
- [x] Backend validation

### **Multi-Role Dashboard** ✅
- [x] Dashboard admin
- [x] Dashboard manager
- [x] Dashboard staff
- [x] Statistics per role

### **User Management** ✅
- [x] CRUD users (admin only)
- [x] Create user
- [x] Edit user
- [x] Activate/deactivate user

### **Navigation** ✅
- [x] Role-based menu
- [x] User info display
- [x] Logout button

### **Security** ✅
- [x] Bcrypt password
- [x] Session regeneration
- [x] Permission checking
- [x] CSRF protection (Week 7)

---

## 🏆 KESIMPULAN

Week 8 berhasil mengimplementasikan **complete authentication & authorization system** dengan:

✅ **Security**: Password bcrypt, session management, RBAC  
✅ **Architecture**: Middleware pattern, clean code  
✅ **User Experience**: Multi-role dashboard, role-based UI  
✅ **Maintainability**: Reusable components, documented code  

**Aplikasi sekarang production-ready** dengan sistem keamanan yang baik! 🎉

---

**© 2024 Muhammad Ikhsyan - Week 8 Authentication & Authorization**
