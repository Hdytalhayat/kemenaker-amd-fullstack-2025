
---

#  Submission: Skill Test – Full Stack Laravel (PetCare+)

Proyek ini merupakan submission untuk **Skill Test – Full Stack Laravel**. Aplikasi yang dibangun adalah sistem manajemen klinik hewan sederhana bernama "PetCare+", yang dirancang untuk memenuhi semua kriteria yang ditetapkan dalam soal.

-   **Durasi Pengerjaan:** 3 Jam
-   **Stack yang Dipilih:** Laravel, MySQL, Bootstrap

## ✅ Checklist Penyelesaian Soal

Berikut adalah rekapitulasi pemenuhan semua requirement dari soal test:

-   **[✔] 1. Halaman Aplikasi:**
    -   `[✔]` Halaman Dashboard
    -   `[✔]` Halaman CRUD Data Hewan
    -   `[✔]` Halaman Data Pemilik
    -   `[✔]` Halaman Data Pemeriksaan (sebagai **Point Plus**)
-   **[✔] 2. Struktur Database & ERD:**
    -   `[✔]` Semua tabel (`owners`, `pets`, `treatments`, `checkups`) dan relasinya telah diimplementasikan menggunakan Laravel Migrations dan Eloquent Models sesuai dengan ERD yang diberikan.
-   **[✔] 3. Aturan Input CRUD Hewan:**
    -   `[✔]` Input hewan menggunakan satu field teks dan dropdown pemilik.
    -   `[✔]` Dropdown pemilik hanya menampilkan data yang nomor teleponnya terverifikasi (`phone_verified_at` tidak NULL).
    -   `[✔]` Sistem berhasil mem-parsing format `NAMA_HEWAN JENIS USIA BERAT`.
-   **[✔] 4. Aturan Pengolahan Data:**
    -   `[✔]` Nama dan jenis hewan disimpan dalam format `UPPERCASE`.
    -   `[✔]` Sistem berhasil mem-parsing berbagai format usia (`2 tahun`, `2thn`, `2TH`).
    -   `[✔]` Sistem berhasil mem-parsing berbagai format berat (`4.5kg`, `4,5 KG`).
    -   `[✔]` Pesan error yang jelas ditampilkan jika format input salah.
-   **[✔] 5. Aturan Kode Registrasi Hewan:**
    -   `[✔]` Kode unik dengan format `HHMMXXXXYYYY` dibuat secara otomatis saat data hewan baru dibuat.
-   **[✔] 6. Validasi Tambahan:**
    -   `[✔]` Hewan dengan nama dan jenis yang sama tidak boleh dimiliki oleh pemilik yang sama (unique constraint komposit).
    -   `[✔]` Kode registrasi hewan dijamin unik.
    -   `[✔]` Input dengan spasi berlebih tetap dapat diproses dengan benar.
    -   `[✔]` Data usia dan berat berhasil dibersihkan dari satuan sebelum disimpan ke database.

## ✨ Fitur Utama & Implementasi

Aplikasi ini mencakup semua fungsionalitas yang diminta dalam soal, yaitu:

### 1. Entri Data Hewan Cerdas
-   Menginput data hewan hanya dengan satu input teks format `NAMA_HEWAN JENIS USIA BERAT`.
-   Sistem secara otomatis memecah, membersihkan, dan memvalidasi input tersebut menjadi data yang terstruktur di database.

### 2. Kode Registrasi Unik Otomatis
-   Setiap hewan yang didaftarkan akan mendapatkan kode registrasi unik secara otomatis dengan format `HHMMXXXXYYYY` (JamMenit-IDOwner-IDHewan).
-   *Contoh*: `140500120003` berarti hewan didaftarkan pukul 14:05, dimiliki oleh `owner_id=12`, dan merupakan data hewan ke-3.

### 3. Validasi Data yang Tangguh
-   Validasi tidak hanya memeriksa data kosong, tetapi juga format, keunikan data komposit (pemilik, nama, jenis hewan), dan aturan bisnis lainnya.

### 4. Manajemen Data (CRUD)
-   **Data Hewan:** Tambah data hewan dengan sistem parsing cerdas.
-   **Data Pemilik:** Menampilkan daftar pemilik.
-   **(Point Plus) Data Pemeriksaan:** Fitur tambahan untuk mencatat riwayat pemeriksaan, menunjukkan pemahaman menyeluruh terhadap relasi database.

## 🛠️ Stack Teknologi yang Digunakan

-   **Backend**: PHP 8.1+, Laravel 10
-   **Frontend**: Bootstrap 5.3, Blade Template Engine
-   **Database**: MySQL
-   **Development Tool**: Composer

*Sesuai dengan brief, stack alternatif seperti PostgreSQL dan Tailwind CSS juga dapat digunakan untuk proyek ini.*

## 🚀 Panduan Instalasi dan Setup

1.  **Clone repository ini:**
    ```bash
    git clone https://github.com/Hdytalhayat/kemenaker-amd-fullstack-2025.git
    cd kemenaker-amd-fullstack-2025
    ```

2.  **Install dependensi Composer:**
    ```bash
    composer install
    ```

3.  **Buat file `.env` dari `.env.example`:**
    ```bash
    cp .env.example .env
    ```

4.  **Konfigurasi Database:**
    Buka file `.env` dan sesuaikan kredensial database Anda (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). Pastikan Anda sudah membuat database kosong untuk proyek ini.

5.  **Generate Application Key:**
    ```bash
    php artisan key:generate
    ```

6.  **Jalankan Migrasi dan Seeder:**
    Perintah ini akan membuat struktur tabel dan mengisi data awal yang diperlukan (pemilik terverifikasi dan jenis perawatan).
    ```bash
    php artisan migrate --seed
    ```

7.  **Jalankan Development Server:**
    ```bash
    php artisan serve
    ```

8.  **Buka Aplikasi:**
    Akses `http://127.0.0.1:8000` di browser Anda.

## 💡 Sorotan Implementasi & Kualitas Kode

Untuk memenuhi kriteria penilaian (kualitas kode, efisiensi, struktur database), beberapa pendekatan spesifik telah diambil:

1.  **Form Request Class (`app/Http/Requests/StorePetRequest.php`)**
    -   **Tujuan**: Memisahkan logika validasi yang kompleks dari Controller.
    -   **Implementasi**: Metode `prepareForValidation()` digunakan untuk melakukan parsing dan cleaning data **sebelum** rules validasi dijalankan. Ini menjaga Controller tetap bersih (`clean code`) dan membuat logika validasi terpusat serta mudah diuji.

2.  **Model Events (`app/Models/Pet.php`)**
    -   **Tujuan**: Mengotomatiskan pembuatan kode registrasi unik.
    -   **Implementasi**: Event `creating` pada model `Pet` digunakan untuk menghasilkan kode registrasi. Pendekatan ini memastikan logika bisnis terikat langsung pada modelnya, sesuai dengan prinsip *fat models, skinny controllers*.

3.  **Eloquent & Eager Loading**
    -   **Tujuan**: Mengelola relasi database secara efisien.
    -   **Implementasi**: Relasi Eloquent (`hasMany`, `belongsTo`) digunakan secara konsisten. Pada halaman daftar, *eager loading* (contoh: `Checkup::with(['pet.owner', 'treatment'])`) diterapkan untuk mencegah masalah performa N+1 query, yang menunjukkan fokus pada **efisiensi**.

---
