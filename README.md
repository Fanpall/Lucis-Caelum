# ⚔️ Quest Manager — Lucis Caelum

Aplikasi web berbasis Laravel untuk mengelola papan misi (*Quest Board*), pengajuan dan persetujuan quest anggota guild, kuota pemain (*maksimal 4 pemain per misi*), serta manajemen member dan admin guild **Lucis Caelum**.

---

## 🛠️ Persyaratan Sistem

Sebelum memulai instalasi, pastikan perangkatmu sudah terpasang:

* **PHP** >= 8.2
* **Composer**
* **SQLite** (aktif secara default) atau **MySQL / MariaDB**
* **Git**

---

## 🚀 Langkah Instalasi Lokal

1. **Clone Repository**

   ```bash
   git clone https://github.com/Fanpall/Lucis-Caelum.git
   cd Lucis-Caelum
   ```

2. **Install Dependensi PHP**

   ```bash
   composer install
   ```

3. **Salin File Konfigurasi Environment**

   ```bash
   cp .env.example .env
   ```

4. **Generate Application Key**

   ```bash
   php artisan key:generate
   ```

5. **Siapkan Database (SQLite)** Buat file database SQLite kosong terlebih dahulu:

   ```bash
   touch database/database.sqlite
   ```

   *(Pastikan di file `.env` baris `DB_CONNECTION=sqlite` aktif. Jika menggunakan MySQL, sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`).*

6. **Atur Zona Waktu & Akun Super Admin di `.env`** Buka file `.env` lalu tambahkan/sesuaikan konfigurasi berikut agar pencatatan waktu sesuai WIB dan akun Super Admin aktif:

   ```env
   APP_TIMEZONE=Asia/Jakarta
   
   ADMIN_USERNAME=admin
   ADMIN_PASSWORD=password123
   ```

   *(Ganti `ADMIN_USERNAME` dan `ADMIN_PASSWORD` sesuai kebutuhan).*

7. **Jalankan Migrasi Database**

   ```bash
   php artisan migrate
   ```

8. **Jalankan Server Lokal**

   ```bash
   php artisan serve
   ```

   Buka browser dan akses **`http://127.0.0.1:8000`**.

---

## 👥 Alur Penggunaan Singkat

* **Member Guild:** Daftar/login menggunakan IGN, wajib menyelesaikan **QS Mingguan** sebelum pengajuan quest disetujui Admin, lalu klik **Ajukan Ambil Quest** pada misi yang slotnya masih tersedia.
* **Admin & Super Admin:** Login untuk menyetujui/menolak pengajuan quest, memverifikasi quest selesai, membuat/mengedit misi (dengan kuota 1–4 pemain), serta mengelola peran atau menghapus akun member (khusus Super Admin).
* **Mode Guest:** Pengunjung dapat melihat daftar quest aktif tanpa perlu login.