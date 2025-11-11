# Instruksi Setup Aplikasi Absensi Siswa

## ✅ Yang Sudah Dibuat

### 1. Halaman Login
- ✅ Controller untuk login/logout sudah dibuat
- ✅ View login sudah dibuat dan siap untuk di-customize dengan template Anda
- ✅ Routes untuk authentication sudah diatur

**File yang dibuat:**
- `app/Http/Controllers/Auth/LoginController.php`
- `resources/views/auth/login.blade.php`
- `resources/views/layouts/app.blade.php` (layout untuk halaman login)

### 2. Dashboard
- ✅ Dashboard controller dan view sudah dibuat
- ✅ Layout dashboard dengan navbar sudah siap

**File yang dibuat:**
- `app/Http/Controllers/DashboardController.php`
- `resources/views/dashboard/index.blade.php`
- `resources/views/layouts/dashboard.blade.php` (layout untuk halaman dashboard)

### 3. Struktur CRUD
- ✅ Base CRUD Controller sudah dibuat (bisa di-extend untuk 3 CRUD)
- ✅ Template views untuk CRUD sudah dibuat
- ✅ Siap untuk diisi dengan struktur database yang akan Anda kirim

**File yang dibuat:**
- `app/Http/Controllers/BaseCrudController.php`
- `app/Http/Controllers/ExampleCrudController.php` (contoh penggunaan)
- `resources/views/crud/index.blade.php`
- `resources/views/crud/create.blade.php`
- `resources/views/crud/edit.blade.php`
- `resources/views/crud/show.blade.php`

## 📋 Langkah Selanjutnya

### 1. Pasang Template
Setelah Anda mengirimkan template:

1. **Copy file CSS template** ke folder:
   - `public/css/` atau `resources/css/`

2. **Copy file JS template** ke folder:
   - `public/js/` atau `resources/js/`

3. **Edit file layout** untuk menambahkan CSS/JS template:
   
   **Untuk halaman login** (`resources/views/layouts/app.blade.php`):
   ```blade
   @push('styles')
       <link rel="stylesheet" href="{{ asset('css/nama-template.css') }}">
   @endpush
   ```
   
   **Untuk halaman dashboard** (`resources/views/layouts/dashboard.blade.php`):
   ```blade
   @push('styles')
       <link rel="stylesheet" href="{{ asset('css/nama-template.css') }}">
   @endpush
   ```

### 2. Setup Database untuk 3 CRUD
Setelah Anda mengirimkan struktur database MySQL:

1. **Saya akan membuat:**
   - Migration files untuk setiap tabel
   - Controller untuk setiap CRUD (extend dari BaseCrudController)
   - Views untuk setiap CRUD (index, create, edit, show)
   - Routes untuk setiap CRUD

2. **Anda hanya perlu:**
   - Konfigurasi database di file `.env`
   - Jalankan `php artisan migrate`
   - CRUD sudah siap digunakan!

## 🔧 Konfigurasi Database

Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=username
DB_PASSWORD=password
```

## 🚀 Cara Menjalankan

1. **Install dependencies** (jika belum):
   ```bash
   composer install
   npm install
   ```

2. **Setup environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Jalankan migration** (setelah database dikonfigurasi):
   ```bash
   php artisan migrate
   ```

4. **Buat user untuk login**:
   ```bash
   php artisan tinker
   ```
   Lalu ketik:
   ```php
   \App\Models\User::create([
       'name' => 'Admin',
       'email' => 'admin@example.com',
       'password' => bcrypt('password123')
   ]);
   ```

5. **Jalankan server**:
   ```bash
   php artisan serve
   ```

6. **Akses aplikasi**:
   - Login: `http://localhost:8000/login`
   - Email: `admin@example.com`
   - Password: `password123`

## 📝 Catatan

- Semua halaman sudah dilindungi dengan authentication
- Base CRUD Controller menggunakan Query Builder
- Template views sudah siap dan mudah di-customize
- Setelah template dan database dikirim, saya akan langsung membuat 3 CRUD lengkap

## 📁 Struktur File Penting

```
app/Http/Controllers/
├── Auth/
│   └── LoginController.php          # Controller untuk login/logout
├── DashboardController.php          # Controller untuk dashboard
├── BaseCrudController.php           # Base controller untuk CRUD
└── ExampleCrudController.php        # Contoh penggunaan BaseCrudController

resources/views/
├── layouts/
│   ├── app.blade.php                # Layout untuk halaman public (login)
│   └── dashboard.blade.php        # Layout untuk halaman dashboard
├── auth/
│   └── login.blade.php             # Halaman login
├── dashboard/
│   └── index.blade.php             # Halaman dashboard
└── crud/
    ├── index.blade.php             # Template list data
    ├── create.blade.php            # Template form tambah
    ├── edit.blade.php              # Template form edit
    └── show.blade.php              # Template detail data

routes/
└── web.php                         # Routes aplikasi
```

---

**Siap untuk menerima template dan struktur database!** 🎉

