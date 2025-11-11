# Instruksi Pemasangan Template Nova Bootstrap 5

## Langkah 1: Ekstrak File Template

1. **Tempatkan file `Nova-Bootstrap5_beta1-1.0.0.zip`** di direktori project (root folder `absensi_siswa`)

2. **Ekstrak file zip** tersebut. Anda bisa:
   - Klik kanan pada file zip → Extract All
   - Atau gunakan command: `unzip Nova-Bootstrap5_beta1-1.0.0.zip`

## Langkah 2: Copy File Template

Setelah diekstrak, copy file-file berikut:

### CSS Files
- Copy semua file `.css` dari folder template ke: `public/assets/css/`
- Biasanya ada file seperti: `bootstrap.min.css`, `app.css`, `style.css`, dll

### JavaScript Files  
- Copy semua file `.js` dari folder template ke: `public/assets/js/`
- Biasanya ada file seperti: `bootstrap.bundle.min.js`, `app.js`, `jquery.min.js`, dll

### Images/Assets
- Copy folder `images` atau `img` dari template ke: `public/assets/img/`

### Vendor Files (jika ada)
- Copy folder `vendor` atau library lainnya ke: `public/assets/vendor/`

## Langkah 3: Struktur Folder yang Diperlukan

```
public/
├── assets/
│   ├── css/          (file CSS template)
│   ├── js/           (file JavaScript template)
│   ├── img/          (gambar/icon template)
│   └── vendor/       (library vendor jika ada)
```

## Langkah 4: Update Layout

Setelah file template di-copy, saya akan mengupdate layout untuk menggunakan template tersebut.

## Catatan

- Pastikan semua path file CSS/JS sudah benar
- Jika template menggunakan CDN, kita bisa tetap menggunakan CDN atau copy file lokal
- Template Bootstrap 5 biasanya menggunakan file:
  - `bootstrap.min.css` atau `bootstrap.css`
  - `bootstrap.bundle.min.js` atau `bootstrap.bundle.js`
  - `jquery.min.js` (jika diperlukan)

---

**Setelah Anda mengekstrak dan menempatkan file template, beri tahu saya dan saya akan mengupdate layout untuk menggunakan template tersebut.**

