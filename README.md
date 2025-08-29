# Sistem Manajemen Memo

Sistem Manajemen Memo adalah aplikasi web berbasis Laravel yang dirancang untuk mengelola workflow dokumen dan memo dalam organisasi dengan hierarki persetujuan bertingkat.

## Fitur Utama

- **Manajemen Multi-Role**: Sistem mendukung berbagai peran pengguna (AO, Survey, MA, MB, MO, Admin, GM, Super Admin)
- **Workflow Bertingkat**: Alur kerja dokumen yang terstruktur dari AO hingga GM
- **Upload File**: Kemampuan upload dan manajemen file dokumen
- **Multi-Cabang**: Dukungan untuk multiple cabang dengan scope data yang terpisah
- **Admin Panel**: Interface admin yang user-friendly menggunakan Filament
- **Export Data**: Fitur export data menggunakan Laravel Excel
- **PDF Generation**: Kemampuan generate PDF menggunakan mPDF
- **Role-based Access Control**: Kontrol akses berbasis peran menggunakan Spatie Permission

## Hierarki Workflow

Sistem ini mengimplementasikan workflow dokumen dengan hierarki sebagai berikut:

1. **AO (Account Officer)** - Input data nasabah dan pembiayaan
2. **Survey** - Melakukan survey berdasarkan data AO
3. **MA (Marketing Assistant)** - Memproses hasil survey
4. **MB (Marketing Branch)** - Review dan approval tingkat cabang
5. **MO (Marketing Officer)** - Review tingkat marketing
6. **Admin** - Administrasi dan koordinasi
7. **GM (General Manager)** - Approval final

## Teknologi yang Digunakan

- **Framework**: Laravel 11.x
- **PHP**: ^8.2
- **Admin Panel**: Filament 3.x
- **Database**: SQLite (default) / MySQL / PostgreSQL
- **File Processing**: Laravel Excel, mPDF, PhpSpreadsheet
- **Authentication**: Laravel Sanctum dengan Spatie Permission
- **Frontend**: Blade Templates dengan Tailwind CSS

## Instalasi

### Persyaratan Sistem

- PHP >= 8.2
- Composer
- Node.js & NPM
- Database (SQLite/MySQL/PostgreSQL)

### Langkah Instalasi

1. Clone repository
```bash
git clone <repository-url>
cd memo
```

2. Install dependencies
```bash
composer install
npm install
```

3. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```

4. Konfigurasi database di file `.env`
```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite
```

5. Jalankan migrasi dan seeder
```bash
php artisan migrate
php artisan db:seed
```

6. Build assets
```bash
npm run build
```

7. Jalankan aplikasi
```bash
php artisan serve
```

Aplikasi akan dapat diakses di `http://localhost:8000`
Admin panel dapat diakses di `http://localhost:8000/admin`

## Konfigurasi

### Setup Roles dan Permissions

Sistem menggunakan Spatie Permission untuk manajemen role. Roles yang tersedia:
- `superadmin` - Akses penuh ke semua fitur
- `admin` - Manajemen data admin
- `gm` - General Manager access
- `mo` - Marketing Officer access
- `mb` - Marketing Branch access
- `ma` - Marketing Assistant access
- `survey` - Survey access
- `ao` - Account Officer access

### Multi-Cabang

Setiap model menggunakan `CabangScope` untuk memfilter data berdasarkan cabang user yang login.

## Penggunaan

### Login

1. Akses `/admin/login`
2. Gunakan kredensial yang telah dibuat
3. Sistem akan redirect ke dashboard sesuai role

### Workflow Dokumen

1. **AO** membuat data nasabah baru
2. **Survey** melakukan survey berdasarkan data AO
3. **MA** memproses hasil survey
4. **MB** melakukan review tingkat cabang
5. **MO** melakukan review marketing
6. **Admin** koordinasi administrasi
7. **GM** memberikan approval final

### Upload File

Setiap tahap workflow mendukung upload file pendukung yang disimpan dalam storage Laravel.

## API Documentation

Aplikasi ini menggunakan Filament sebagai admin panel utama. Untuk integrasi API, dapat dikembangkan menggunakan Laravel Sanctum.

## Testing

Jalankan test suite:
```bash
php artisan test
```

## Deployment

### Production Setup

1. Set environment ke production
```env
APP_ENV=production
APP_DEBUG=false
```

2. Optimize aplikasi
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

3. Setup web server (Apache/Nginx)
4. Konfigurasi database production
5. Setup backup otomatis

## Kontribusi

Untuk berkontribusi pada project ini:

1. Fork repository
2. Buat feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## Lisensi

Project ini menggunakan lisensi MIT. Lihat file `LICENSE` untuk detail lengkap.

## Support

Untuk support dan pertanyaan:
- Buat issue di GitHub repository
- Hubungi tim development

## Changelog

### v1.0.0
- Initial release
- Implementasi workflow dasar AO -> GM
- Admin panel dengan Filament
- Multi-role authentication
- File upload dan management
- Export ke Excel dan PDF

---

**Dikembangkan dengan ❤️ menggunakan Laravel & Filament**
