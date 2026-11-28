# SIAKAD UKRI — Sistem Informasi Akademik Terpadu

**SIAKAD UKRI** adalah aplikasi portal akademik terpadu berbasis **Laravel 13 + Inertia.js + Vue 3 + Tailwind CSS v4** untuk **Universitas Kebangsaan Republik Indonesia (UKRI)**. Sistem ini dirancang dengan arsitektur **10-Role RBAC (Role-Based Access Control)**, dukungan **Multi-Role Switcher**, **Data Scoping**, **Presensi QR Code Real-Time**, **Manajemen Akun & Biodata Terpadu**, serta **REST API Gateway** untuk integrasi dengan LMS UKRI.

---

## Daftar Fitur Utama

### 1. Sistem Multi-Role & Hak Akses (10 Peran)
Setiap peran memiliki tampilan dashboard, menu sidebar, dan kewenangan operasional sesuai tupoksinya:

| Kode Role | Nama Peran | Tupoksi & Fitur Utama |
|---|---|---|
| `superadmin` | **Super Admin (UPT IT)** | Manajemen Akun & Biodata Lengkap (Create, Edit, Soft-Delete, Restore), Impersonate User, Override Unlock (Nilai/KRS/Periode), Audit Logs |
| `akademik` | **Admin Akademik (BAAK)** | Aktivasi/Tutup Periode Akademik, Koreksi Presensi Mahasiswa (wajib alasan & tercatat di Audit Log), Penguncian Nilai Kelas |
| `admin_siakad` | **Admin SIAKAD (Puskom)** | Monitoring API Gateway & Integrasi LMS UKRI, Pengelolaan Tiket Helpdesk SIAKAD |
| `tu` | **Tata Usaha (TU)** | Layanan Surat Akademik & Ekspor Nilai dengan **Data Scoping 2-Level** (tingkat Fakultas atau Program Studi) |
| `keuangan` | **Bagian Keuangan** | Pengelolaan Tagihan Mahasiswa, Verifikasi Pembayaran dengan penerbitan kuitansi otomatis, Validasi Dispensasi |
| `admin_wr2` | **Admin WR II (Keuangan & Umum)** | Persetujuan Dispensasi Tunggakan & Monitoring Tunggakan Mahasiswa |
| `admin_wr3` | **Admin WR III (Kemahasiswaan)** | Pencarian & Monitoring Profil Mahasiswa, Status Akademik, dan Kemahasiswaan |
| `dosen` | **Dosen Pengampu & Wali** | Dashboard Mengajar, Pembuatan Sesi Pertemuan & **QR Code Presensi Dinamis**, Input & Finalisasi Nilai, Penunjukan Asisten Dosen |
| `asisten_dosen` | **Asisten Dosen (Asdos)** | Input Draft Nilai Kelas Asistensi (berbasis penugasan aktif dari Dosen) |
| `mahasiswa` | **Mahasiswa** | Dashboard Akademik, Formulir Biodata Lengkap, KRS & Perwalian, Jadwal Kuliah, Kehadiran & Scan QR, KHS, DHS, Kartu Ujian, Pengajuan Cuti, Perjanjian & Riwayat Pembayaran |

### 2. Fitur Unggulan
- **Manajemen Akun & Biodata Terpadu (4 Tab)**: Superadmin dapat membuat dan mengedit data user beserta biodata lengkap (*Akun & Peran*, *Biodata & Akademik*, *Alamat & Domisili*, *Orang Tua & Sekolah Asal*) yang tersinkronisasi otomatis ke profil mahasiswa dan halaman Biodata.
- **Presensi Perkuliahan Berbasis QR Code**: Dosen menghasilkan QR Code unik per pertemuan (menggunakan library `qrcode`), sedangkan Mahasiswa dapat memindai/menginput token presensi secara langsung.
- **Multi-Role Switcher & Impersonation**: Pengguna dengan lebih dari satu peran dapat berpindah peran aktif tanpa logout; Superadmin dapat melakukan *impersonate* untuk investigasi kendala pengguna dengan jejak audit wajib.
- **Audit Trail Terpusat**: Setiap aksi sensitif (pembuatan/perubahan akun, impersonate, koreksi presensi, override unlock, verifikasi pembayaran) dicatat di `audit_logs`.
- **REST API Gateway (`/api/v1/...`)**: Endpoint terproteksi `X-API-KEY` / Bearer Token untuk sinkronisasi kelas, roster perwalian, KRS mahasiswa, persetujuan perwalian, dan sinkronisasi nilai dari LMS UKRI.

---

## Tangkapan Layar (Screenshots)

### Halaman Login Multi-Role & Akun Demo
![Halaman Login](docs/screenshots/01-login.png)

---

## Teknologi yang Digunakan

- **Backend**: PHP 8.3+, Laravel 13, Inertia.js Laravel v3, Ziggy
- **Frontend**: Vue 3, `@inertiajs/vue3`, Tailwind CSS v4, Vite 8, `qrcode`
- **Database**: PostgreSQL (produksi/Docker) / SQLite (pengujian)
- **Containerization**: Docker (`Dockerfile` + PHP/Nginx)
- **Testing & Code Style**: PHPUnit 12, Laravel Pint

---

## Panduan Instalasi & Menjalankan

### 1. Clone Repository
```bash
git clone https://github.com/ikhsanoctav/SIAKAD.git
cd SIAKAD
```

### 2. Instalasi Dependensi & Konfigurasi
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env` (PostgreSQL atau SQLite), lalu jalankan migrasi, seeder, dan build frontend:
```bash
php artisan migrate --seed
npm run build
```

### 3. Menjalankan Server Lokal
```bash
php artisan serve
```
Atau dengan mode pengembangan lengkap:
```bash
composer run dev
```

---

## Akun Demo (`SiakadDatabaseSeeder`)

Password default untuk seluruh akun demo adalah `password`:

| Role | Username / NPM / NIP | Keterangan |
|---|---|---|
| Super Admin | `superadmin` | Pengelola akun, override, audit logs |
| Admin Akademik | `akademik` | BAAK (periode, koreksi presensi, kunci nilai) |
| Admin SIAKAD | `admin` | Puskom (API Gateway & Helpdesk) |
| Tata Usaha (Fakultas) | `tu` | Scope tingkat Fakultas |
| Tata Usaha (Prodi IF) | `tu_if` | Scope Program Studi Teknik Informatika |
| Tata Usaha (Prodi SI) | `tu_si` | Scope Program Studi Sistem Informasi |
| Bagian Keuangan | `keuangan` | Tagihan, verifikasi pembayaran, validasi dispensasi |
| Admin WR II | `wr2` | Keputusan dispensasi & tunggakan |
| Admin WR III | `wr3` | Kemahasiswaan & pencarian mahasiswa |
| Dosen | `198503122010121002` | Pengajar, QR presensi, penilaian |
| Asisten Dosen | `asdos` | Draft nilai kelas asistensi |
| Mahasiswa | `20241320009` | Portal mahasiswa (KRS, Jadwal, KHS, Biodata, QR) |
| Mahasiswa (Utama) | `2210631170000` | Akun mahasiswa tambahan |

---

## REST API Gateway (`/api/v1`)

| Method | Endpoint | Autentikasi | Deskripsi |
|---|---|---|---|
| `GET` | `/api/v1/health` | Publik | Healthcheck API Gateway |
| `GET` | `/api/v1/classes` | `X-API-KEY` | Daftar kelas perkuliahan |
| `GET` | `/api/v1/classes/{classId}/roster` | `X-API-KEY` | Daftar peserta kelas |
| `GET` | `/api/v1/students/{npm}/krs` | `X-API-KEY` | Data KRS mahasiswa |
| `POST` | `/api/v1/perwalian/approve` | `X-API-KEY` | Persetujuan perwalian |
| `POST` | `/api/v1/grades/sync` | `X-API-KEY` | Sinkronisasi nilai dari LMS UKRI |

---

## Pengujian

Jalankan seluruh test suite PHPUnit:
```bash
php artisan test --compact
```

---

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
