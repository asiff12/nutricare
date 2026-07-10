# 📋 Panduan Sistem Login & Role-Based Access Control

## 📌 Overview

Sistem ini telah diimplementasikan dengan fitur login dan role-based access control (RBAC) yang membagi user menjadi 2 role:

### **Admin**
Role administrator yang mengurus data master sistem:
- 👥 Data Pasien (CRUD)
- ⚠️ Data Alergi (CRUD)
- 🍳 Resep Makanan (CRUD)
- 🥗 Diet Pasien (CRUD)
- 📋 Aturan Diet (CRUD)

### **User** 
Role regular user yang mengelola rekomendasi menu:
- 📌 Rekomendasi Menu (lihat & regenerate)
- 🔍 Analisis (rekomendasi menu issues)
- 🍴 Kebutuhan Dapur

---

## 🔐 Akun Demo

Berikut adalah akun demo yang sudah tersedia:

### Admin Account
```
Email: admin@example.com
Password: password
Role: admin
```

### User Account
```
Email: user@example.com
Password: password
Role: user
```

---

## 🚀 Cara Menggunakan

### 1. Login ke Sistem
1. Akses aplikasi di `http://localhost:8000`
2. Anda akan diarahkan ke halaman login
3. Masukkan email dan password
4. Klik tombol "Login"

### 2. Dashboard Berdasarkan Role
Setelah login berhasil, Anda akan diarahkan ke dashboard sesuai role:

**Untuk Admin:**
- Ditampilkan menu untuk mengelola data master (Pasien, Alergi, Resep, Diet, Aturan Diet)

**Untuk User:**
- Ditampilkan menu untuk mengelola rekomendasi menu dan analisis

### 3. Navigasi Menu
Sidebar di sebelah kiri menampilkan menu sesuai dengan role user yang login. Klik menu untuk navigasi ke halaman yang diinginkan.

### 4. Logout
Klik tombol "🚪 Logout" di bagian bawah sidebar untuk logout dari sistem.

---

## 🛠️ Struktur Technical

### Database
- **Tabel Users**: Ditambahkan kolom `role` dengan enum (`admin`, `user`)
- **Migration**: `2024_01_01_000000_add_role_to_users_table.php`
- **Seeder**: `UserSeeder.php` (membuat 2 akun demo)

### Controllers
- **AuthController**: Menangani login, logout, dan show login form
  - `showLogin()`: Menampilkan form login
  - `login()`: Memproses login
  - `logout()`: Memproses logout

### Middleware
- **CheckRole**: Custom middleware untuk validasi role pada route
  - Syntax: `Route::middleware('role:admin,user')->group(...)`
  - Multiple roles bisa di-define dengan separator koma

### Routes
Routes diorganisir dalam group berdasarkan authentication dan role:
- **Guest Routes**: Login form dan proses login
- **Protected Routes**: Semua route yang butuh authentication
  - **Admin Routes**: Routes yang hanya accessible oleh admin
  - **User Routes**: Routes yang hanya accessible oleh regular user

### Views
- **resources/views/auth/login.blade.php**: Form login
- **resources/views/layouts/app.blade.php**: Layout utama dengan sidebar role-based

---

## 📝 Membuat User Baru

Untuk membuat user baru, gunakan Artisan command atau tinker:

### Option 1: Menggunakan Tinker
```bash
php artisan tinker
```

Kemudian di dalam tinker:
```php
User::create([
    'name' => 'Nama User',
    'email' => 'user@example.com',
    'password' => bcrypt('password'),
    'role' => 'user' // atau 'admin'
]);
```

### Option 2: Menggunakan Query Builder
```php
DB::table('users')->insert([
    'name' => 'Nama User',
    'email' => 'user@example.com',
    'password' => bcrypt('password'),
    'role' => 'user',
    'created_at' => now(),
    'updated_at' => now(),
]);
```

---

## 🔒 Keamanan

### Password Hashing
Semua password di-hash menggunakan algoritma `bcrypt` dan disimpan aman di database.

### Session Management
- Session disimpan di file (configurable di `.env`)
- Session lifetime: 120 menit (configurable)
- Session token di-regenerate saat login/logout

### CSRF Protection
Semua form dilindungi dengan CSRF token untuk mencegah cross-site request forgery.

---

## 🎨 Customization

### Mengubah Role
Edit file `app/Http/Middleware/CheckRole.php` untuk logic role-checking yang lebih kompleks.

### Menambah Role Baru
1. Ubah enum di migration: `$table->enum('role', ['admin', 'user', 'role_baru'])`
2. Update routes dengan role baru
3. Update sidebar menu di `resources/views/layouts/app.blade.php`

### Mengubah Styling
Styling menggunakan Tailwind CSS. Edit di:
- `resources/views/auth/login.blade.php` (CSS inline untuk login form)
- `resources/views/layouts/app.blade.php` (Tailwind classes untuk layout)

---

## 🐛 Troubleshooting

### "Login gagal"
- Pastikan email dan password benar
- Cek apakah database sudah di-migrate
- Lihat log di `storage/logs/laravel.log`

### "Akses ditolak"
- Pastikan role user sesuai dengan requirement route
- Admin hanya bisa akses admin routes
- User hanya bisa akses user routes

### "Sidebar tidak muncul"
- Pastikan user sudah terautentikasi (login)
- Cek browser console untuk error JavaScript

---

## 📚 File-File Penting

```
app/
  ├─ Http/
  │  ├─ Controllers/
  │  │  └─ AuthController.php          # Controller untuk authentication
  │  ├─ Middleware/
  │  │  ├─ Authenticate.php            # Middleware untuk proteksi route
  │  │  └─ CheckRole.php               # Middleware untuk role checking
  │  └─ Kernel.php                     # Register middleware
  ├─ Models/
  │  └─ User.php                       # Model User dengan role
  │
database/
  ├─ migrations/
  │  └─ 2024_01_01_000000_add_role_to_users_table.php
  └─ seeders/
     └─ UserSeeder.php
     
resources/views/
  ├─ auth/
  │  └─ login.blade.php                # Form login
  └─ layouts/
     └─ app.blade.php                  # Layout dengan sidebar
     
routes/
  └─ web.php                           # Routes dengan auth & role middleware
```

---

## ✅ Checklist Setup

- [x] Migration untuk menambah kolom `role`
- [x] Update User model dengan `role` di fillable
- [x] Buat AuthController untuk login/logout
- [x] Buat CheckRole middleware
- [x] Buat login view
- [x] Update app.blade.php layout
- [x] Update routes dengan auth & role middleware
- [x] Buat UserSeeder dengan 2 akun demo
- [x] Register middleware di Kernel
- [x] Update Authenticate middleware redirect to login

---

## 🎯 Next Steps (Optional Enhancements)

1. **Role Management Dashboard**: Buat halaman untuk admin mengelola users dan roles
2. **Email Verification**: Tambahkan email verification untuk user baru
3. **Password Reset**: Implementasi forgot password functionality
4. **Two-Factor Authentication**: Tambahkan 2FA untuk security tambahan
5. **Audit Logging**: Log semua aktivitas user untuk security
6. **User Profile**: Halaman untuk user mengubah profile dan password mereka

---

**Created**: 2026-04-22  
**Version**: 1.0  
**Last Updated**: 2026-04-22
