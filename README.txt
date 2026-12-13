LATIHAN WEB SERVICE & REST API - PHP + PDO + MySQL

ISI PROYEK
- latihan_json.php: latihan JSON (slide latihan JSON).
- api/buku.php: GET, POST, PUT, DELETE, validasi, dan status HTTP.
- api/login.php: login dan penerbitan token Bearer selama 1 jam.
- helpers/auth.php: API key dan verifikasi token.
- models/Buku.php: query database menggunakan PDO prepared statement.
- database.sql: database, tabel, dan 5 data buku.
- curl_examples.txt: contoh pengujian cURL.

CARA MENJALANKAN DI WINDOWS (XAMPP)
1. Ekstrak folder Latihan_Web_Service_REST_API ke:
   C:\\xampp\\htdocs\\
2. Buka XAMPP Control Panel, jalankan Apache dan MySQL.
3. Buka http://localhost/phpmyadmin
4. Pilih tab Import, pilih file database.sql dari folder proyek, lalu klik Import/Go.
5. Periksa config/Database.php. Default XAMPP: user root, password kosong.
6. Buka:
   http://localhost/Latihan_Web_Service_REST_API/seed_user.php
   Ini membuat akun latihan: username admin, password admin123.
7. Setelah berhasil, hapus seed_user.php.
8. Buka latihan JSON:
   http://localhost/Latihan_Web_Service_REST_API/latihan_json.php
9. Uji API dengan Postman atau perintah di curl_examples.txt.

ENDPOINT
- GET    /api/buku.php       -> daftar buku (header X-API-Key: abc123)
- GET    /api/buku.php?id=1  -> detail buku (API key)
- POST   /api/buku.php       -> tambah buku (Bearer token)
- PUT    /api/buku.php?id=1  -> ubah buku (Bearer token)
- DELETE /api/buku.php?id=1  -> hapus buku (Bearer token)
- POST   /api/login.php      -> login untuk memperoleh token

CONTOH AKUN LATIHAN
username: admin
password: admin123

HEADER POSTMAN
Untuk GET:
X-API-Key: abc123

Untuk POST/PUT/DELETE:
Content-Type: application/json
Authorization: Bearer TOKEN_HASIL_LOGIN

CONTOH BODY JSON
{
  "judul": "Pemrograman PHP",
  "penulis": "Dana",
  "tahun": "2024"
}

CATATAN LATIHAN
- API key abc123 dan akun admin di atas hanya untuk praktik lokal, bukan untuk server produksi.
- Endpoint GET memakai API key; POST, PUT, DELETE memakai token Bearer sesuai latihan slide.
- Token berlaku 1 jam. Jika kedaluwarsa, API mengembalikan status 401.
- Latihan konsep, perancangan endpoint, dan skenario pengujian yang bersifat tabel/diagram
  tidak semuanya membutuhkan file PHP tersendiri. Rancangan endpoint ada di README ini,
  sedangkan contoh pengujian ada di curl_examples.txt.
