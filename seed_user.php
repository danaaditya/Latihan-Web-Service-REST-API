<?php
// Jalankan sekali melalui browser: http://localhost/Latihan_Web_Service_REST_API/seed_user.php
// Setelah berhasil, hapus file ini atau batasi aksesnya.
require_once __DIR__ . '/config/Database.php';

try {
    $pdo = (new Database())->connect();
    $username = 'admin';
    $password = 'admin123';
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        'INSERT INTO users (username, password) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE password = VALUES(password)'
    );
    $stmt->execute([$username, $hash]);

    echo 'User latihan berhasil dibuat.<br>';
    echo 'Username: admin<br>Password: admin123<br>';
    echo 'Hapus file seed_user.php setelah digunakan.';
} catch (PDOException $e) {
    echo 'Gagal: periksa apakah database sudah di-import.';
}
