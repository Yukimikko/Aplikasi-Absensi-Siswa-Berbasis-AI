# Panduan Setup CRUD Operations

## Struktur yang Sudah Dibuat

### 1. Authentication
- ✅ LoginController (`app/Http/Controllers/Auth/LoginController.php`)
- ✅ Login View (`resources/views/auth/login.blade.php`)
- ✅ Routes untuk login/logout sudah diatur di `routes/web.php`

### 2. Layout Templates
- ✅ Base Layout (`resources/views/layouts/app.blade.php`) - untuk halaman public
- ✅ Dashboard Layout (`resources/views/layouts/dashboard.blade.php`) - untuk halaman yang memerlukan auth

### 3. CRUD Base Structure
- ✅ BaseCrudController (`app/Http/Controllers/BaseCrudController.php`)
- ✅ CRUD View Templates (`resources/views/crud/`)

## Cara Menambahkan Template

1. **Copy file CSS template Anda** ke folder `public/css/` atau `resources/css/`
2. **Copy file JS template Anda** ke folder `public/js/` atau `resources/js/`
3. **Edit file layout** untuk menambahkan link CSS/JS:
   - `resources/views/layouts/app.blade.php` (untuk halaman login)
   - `resources/views/layouts/dashboard.blade.php` (untuk halaman dashboard)

   Tambahkan di section `@stack('styles')` dan `@stack('scripts')`:
   ```blade
   @push('styles')
       <link rel="stylesheet" href="{{ asset('css/template.css') }}">
   @endpush
   
   @push('scripts')
       <script src="{{ asset('js/template.js') }}"></script>
   @endpush
   ```

## Cara Membuat CRUD untuk Database

Setelah Anda mengirimkan struktur database MySQL, ikuti langkah berikut:

### Langkah 1: Buat Migration
```bash
php artisan make:migration create_nama_tabel_table
```

### Langkah 2: Buat Controller
Buat file baru di `app/Http/Controllers/`, contoh: `NamaTabelController.php`

```php
<?php

namespace App\Http\Controllers;

class NamaTabelController extends BaseCrudController
{
    public function __construct()
    {
        parent::__construct();
        
        $this->tableName = 'nama_tabel';
        $this->viewPath = 'crud.nama_tabel';
        $this->routeName = 'nama_tabel';
        $this->fillable = ['field1', 'field2', 'field3']; // sesuaikan dengan kolom tabel
    }

    protected function getValidationRules($id = null)
    {
        return [
            'field1' => 'required|string|max:255',
            'field2' => 'required|email',
            'field3' => 'nullable|numeric',
        ];
    }
}
```

### Langkah 3: Buat Views
Buat folder `resources/views/crud/nama_tabel/` dan buat file:
- `index.blade.php` - untuk list data
- `create.blade.php` - untuk form tambah data
- `edit.blade.php` - untuk form edit data
- `show.blade.php` - untuk detail data

Contoh `index.blade.php`:
```blade
@extends('crud.index')

@section('crud-title', 'Nama Tabel')
@section('create-route', route('nama_tabel.create'))
@section('index-route', route('nama_tabel.index'))

@section('table-headers')
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">ID</th>
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">Field 1</th>
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">Field 2</th>
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">Field 3</th>
@endsection

@section('table-rows')
    <td style="padding: 1rem;">{{ $item->id }}</td>
    <td style="padding: 1rem;">{{ $item->field1 }}</td>
    <td style="padding: 1rem;">{{ $item->field2 }}</td>
    <td style="padding: 1rem;">{{ $item->field3 }}</td>
@endsection
```

### Langkah 4: Tambahkan Routes
Edit `routes/web.php`, tambahkan di dalam `Route::middleware('auth')->group()`:
```php
Route::resource('nama_tabel', NamaTabelController::class);
```

## Testing

1. **Setup database**: Pastikan `.env` sudah dikonfigurasi dengan database MySQL Anda
2. **Run migration**: `php artisan migrate`
3. **Buat user untuk login**: 
   ```bash
   php artisan tinker
   ```
   Lalu jalankan:
   ```php
   \App\Models\User::create([
       'name' => 'Admin',
       'email' => 'admin@example.com',
       'password' => bcrypt('password123')
   ]);
   ```
4. **Jalankan server**: `php artisan serve`
5. **Akses**: `http://localhost:8000/login`

## Catatan

- Semua halaman CRUD sudah dilindungi dengan middleware `auth`
- BaseCrudController menggunakan Query Builder (DB facade), bukan Eloquent
- Jika ingin menggunakan Eloquent, bisa dibuat Model terlebih dahulu
- Template CSS/JS bisa ditambahkan sesuai kebutuhan

