# Instalasi Template Nova Bootstrap 5

## Langkah 1: Ekstrak File Template

1. **Tempatkan file `Nova-Bootstrap5_beta1-1.0.0.zip`** di folder root project (`absensi_siswa`)

2. **Ekstrak file zip**:
   - Klik kanan pada file → Extract All
   - Atau gunakan PowerShell: `Expand-Archive -Path "Nova-Bootstrap5_beta1-1.0.0.zip" -DestinationPath "."`

## Langkah 2: Copy File Template ke Folder Assets

Setelah diekstrak, copy file-file berikut ke folder yang sudah disiapkan:

### File CSS
Copy semua file `.css` dari folder template ke:
```
public/assets/css/
```

File yang biasanya ada:
- `bootstrap.min.css` atau `bootstrap.css`
- `app.css` atau `style.css`
- `nova.css` (jika ada)
- File CSS lainnya dari template

### File JavaScript
Copy semua file `.js` dari folder template ke:
```
public/assets/js/
```

File yang biasanya ada:
- `bootstrap.bundle.min.js` atau `bootstrap.bundle.js`
- `jquery.min.js` (jika diperlukan)
- `app.js` atau `main.js`
- `nova.js` (jika ada)

### File Images/Assets
Copy folder `images`, `img`, atau `assets` dari template ke:
```
public/assets/img/
```

### File Vendor (jika ada)
Copy folder `vendor` atau library lainnya ke:
```
public/assets/vendor/
```

## Langkah 3: Struktur Folder Setelah Copy

```
public/
└── assets/
    ├── css/          ← File CSS template di sini
    ├── js/           ← File JavaScript template di sini
    ├── img/          ← Gambar/icon template di sini
    └── vendor/       ← Library vendor (jika ada)
```

## Langkah 4: Update Layout (Otomatis)

Setelah file template di-copy, saya akan mengupdate semua layout untuk menggunakan template Bootstrap 5.

## Catatan Penting

- Pastikan semua path file sudah benar
- Jika template menggunakan CDN, kita bisa tetap menggunakan CDN atau copy file lokal
- Template Bootstrap 5 biasanya memerlukan:
  - Bootstrap CSS & JS
  - jQuery (jika diperlukan)
  - File custom CSS/JS dari template

---

**Setelah Anda mengekstrak dan menempatkan file template di folder `public/assets/`, beri tahu saya dan saya akan mengupdate semua layout untuk menggunakan template tersebut.**

