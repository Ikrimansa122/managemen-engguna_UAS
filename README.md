# User Management API

Web berbasis API dengan PHP Native dan MySQL.

## Setup

1. **Database**
   - Import `database.sql` ke MySQL database bernama `user_management`.

2. **Konfigurasi**
   - Buka `config/database.php` dan sesuaikan username/password MySQL jika perlu.

3. **Routing**
   - Pastikan module `mod_rewrite` aktif di Apache/Laragon.
   - API diakses melalui `http://localhost/API-Manajemen-Pengguna/api`.

## Endpoints

| Method | Endpoint | Fungsi | Auth |
|--------|----------|-----------|------|
| POST | `/api/login` | Login user & dapatkan token | No |
| POST | `/api/register` | Register user baru | No |
| GET | `/api/users` | Ambil semua user | Yes |
| PUT | `/api/users/{id}` | Update user | Yes |
| DELETE | `/api/users/{id}` | Hapus user | Yes |


## Penggunaan

1. Buka `index.html` untuk Login.
2. Gunakan `dashboard.html` untuk mengelola user.

## Cara Testing dengan Postman

### 1. Register User Baru
- **Method:** `POST`
- **URL:** `http://localhost/API-Manajemen-Pengguna/api/register`
- **Body:** Pilih tab **Body** -> **raw** -> **JSON**
  ```json
  {
      "name": "Tes User",
      "email": "tes@example.com",
      "password": "123"
  }
  ```
- **Send** -> Harusnya dapat response "User was created." 

### 2. Login
- **Method:** `POST`
- **URL:** `http://localhost/API-Manajemen-Pengguna/api/login`
- **Body:** JSON
  ```json
  {
      "email": "tes@example.com",
      "password": "123"
  }
  ```
- **Send** -> Copy **token** dari response JSON.

### 3. Lihat Semua User (Wajib Token)
- **Method:** `GET`
- **URL:** `http://localhost/API-Manajemen-Pengguna/api/users`
- **Auth:**
  - Klik tab **Authorization**
  - Pilih Type: **Bearer Token**
  - Paste token yang didapat dari Login.
- **Send** -> Akan muncul list user.

### 4. Update User (PUT)
- **Method:** `PUT`
- **URL:** `http://localhost/API-Manajemen-Pengguna/api/users/{id}`
  - Ganti `{id}` dengan ID user (misal: `1`).
- **Auth:** Bearer Token (sama seperti GET).
- **Body:** JSON
  ```json
  {
      "name": "Nama Baru",
      "email": "emailbaru@example.com"
  }
  ```
- **Send** -> Response: "User was updated."

### 5. Delete User (DELETE)
- **Method:** `DELETE`
- **URL:** `http://localhost/API-Manajemen-Pengguna/api/users/{id}`
  - Ganti `{id}` dengan ID user.
- **Auth:** Bearer Token.
- **Send** -> Response: "User was deleted."

## Struktur & Fitur Frontend

1. **Halaman Login (`index.html`)**
   - Menggunakan form HTML standar.
   - Mengirim request `POST /api/login` menggunakan Fetch API.
   - Jika sukses, token JWT disimpan di `localStorage` dan redirect ke Dashboard.

2. **Halaman Utama / Dashboard (`dashboard.html`)**
   - Halaman yang dilindungi (Protected Route).
   - Mengecek keberadaan token di `localStorage`. Jika tidak ada, redirect kembali ke Login.
   - Menampilkan tombol Logout untuk menghapus token.

3. **Form Input Data**
   - Terhubung langsung ke API melalui Fetch.
   - Digunakan untuk **Tambah User** (`POST`) dan **Edit User** (`PUT`).
   - Modal Bootstrap digunakan untuk UI form.

4. **Tabel Data API**
   - Data user diambil dari `GET /api/users`.
   - Ditampilkan secara dinamis ke dalam tabel HTML menggunakan JavaScript (manipulasi DOM).
   - Tombol Edit dan Delete tersedia di setiap baris.

5. **Interaksi API (Fetch)**
   - Semua request ke backend menggunakan **Fetch API** (Native JavaScript).
   - Tidak menggunakan library pihak ketiga seperti Axios atau JQuery (AJAX).
   - Menerapkan `async/await` untuk kode yang lebih bersih.

## Tampilan Aplikasi

### Login Page
![Halaman Login](doc/login.png)

### Dashboard
![Dashboard Utama](doc/dashboard.png)

### Tambah/Edit User
![Modal Input User](doc/tambah_user.png)
