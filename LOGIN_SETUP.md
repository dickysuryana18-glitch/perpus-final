# Panduan Setup Halaman Login Sistem Perpustakaan

## 📋 Daftar File yang Telah Dibuat

### 1. **Migration**
- `database/migrations/2024_01_01_000005_create_admins_table.php` - Membuat tabel admins

### 2. **Model**
- `app/Models/Admin.php` - Model Admin

### 3. **Controller**
- `app/Http/Controllers/AuthController.php` - Handle login, register, dan logout

### 4. **Middleware**
- `app/Http/Middleware/CheckAdminAuth.php` - Middleware untuk proteksi halaman

### 5. **Views**
- `resources/views/auth/login.blade.php` - Halaman login (minimalis & modern)
- `resources/views/auth/register.blade.php` - Halaman tambah admin baru

### 6. **Seeder**
- `database/seeders/AdminSeeder.php` - Seeder untuk membuat admin default

## 🚀 Langkah-Langkah Setup

### Step 1: Jalankan Migration
```bash
php artisan migrate
```

### Step 2: Jalankan Seeder
```bash
php artisan db:seed
```

Atau jalankan seeder tertentu:
```bash
php artisan db:seed --class=AdminSeeder
```

### Step 3: Akses Aplikasi
Buka browser dan kunjungi: `http://localhost/perpus-final/login`

## 🔐 Kredensial Login Default

Setelah menjalankan seeder, gunakan kredensial berikut untuk login:

- **Email:** `admin@perpustakaan.com`
- **Password:** `admin123`

## 📝 Fitur Halaman Login

✅ **Design Minimalis & Modern**
- Gradient background yang menarik
- Animasi smooth pada load
- Responsive design (mobile-friendly)

✅ **Validasi Form**
- Email format validation
- Password minimal 6 karakter
- Error messages yang user-friendly

✅ **Authentication**
- Session-based authentication
- Middleware protection untuk semua halaman (kecuali login & register)
- Logout functionality

✅ **Manajemen Admin**
- Halaman login
- Halaman register untuk menambah admin baru
- Database integration

## 🔄 Workflow Aplikasi

### User Baru:
1. Klik "Tambah Admin Baru" di halaman login
2. Isi form dengan data lengkap
3. Klik "Tambah Admin"
4. Login dengan akun baru yang telah dibuat

### User Existing:
1. Input email dan password
2. Klik "Login"
3. Akan redirect ke dashboard jika berhasil
4. Jika gagal, akan menampilkan pesan error

## 📱 UI/UX Features

- ✨ Gradient purple background
- 📦 Card-based design
- ⚡ Smooth animations
- 🎨 Modern color scheme
- 📱 Mobile responsive
- ⌨️ Keyboard friendly
- 🚫 Form validation feedback
- 💾 Loading state pada button

## 🛠️ Customization

### Mengubah Warna Gradient
Edit file `resources/views/auth/login.blade.php` dan `register.blade.php`:
```css
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
```

Ganti warna sesuai keinginan Anda.

### Mengubah Kredensial Default
Edit file `database/seeders/AdminSeeder.php`:
```php
Admin::firstOrCreate(
    ['email' => 'admin@perpustakaan.com'],  // Ganti email
    [
        'nama' => 'Admin Perpustakaan',     // Ganti nama
        'password' => Hash::make('admin123'), // Ganti password
    ]
);
```

## 🔒 Security Notes

- Password disimpan dengan di-hash menggunakan bcrypt
- CSRF protection aktif pada semua form
- Session-based authentication
- Middleware proteksi untuk semua protected routes

## 📚 Routes yang Tersedia

| Method | Route | Nama | Keterangan |
|--------|-------|------|-----------|
| GET | `/login` | login | Tampil halaman login |
| POST | `/login` | - | Proses login |
| GET | `/register` | register | Tampil halaman tambah admin |
| POST | `/register` | - | Proses tambah admin |
| GET | `/` | dashboard | Dashboard (protected) |
| POST | `/logout` | logout | Logout |

## ❓ Troubleshooting

### Error: "SQLSTATE[42S02]: Table 'perpus.admins' doesn't exist"
**Solusi:** Jalankan `php artisan migrate`

### Error: "Anda harus login terlebih dahulu"
**Solusi:** Akses `/login` terlebih dahulu, bukan langsung ke dashboard

### Email sudah terdaftar
**Solusi:** Gunakan email yang berbeda atau cek di database

## 📞 Support

Jika ada pertanyaan atau masalah, pastikan:
1. Database sudah ter-konfigurasi dengan benar
2. Migration sudah dijalankan
3. Seeder sudah dijalankan
4. Server Laravel sedang berjalan

---
**Selamat menggunakan Sistem Perpustakaan! 📚**
