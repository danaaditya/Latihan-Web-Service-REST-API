<?php
header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../helpers/response.php';

try {
    $pdo = (new Database())->connect();
    $body = getJsonBody();

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$body['username'] ?? '']);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($body['password'] ?? '', $user['password'])) {
        sendResponse(401, ['error' => 'Login gagal']);
    }

    $token = bin2hex(random_bytes(32));
    $save = $pdo->prepare(
        'INSERT INTO api_tokens (token, user_id, expired_at)
         VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))'
    );
    $save->execute([$token, $user['id']]);

    sendResponse(200, ['token' => $token, 'berlaku' => '1 jam']);
} catch (PDOException $e) {
    sendResponse(500, ['error' => 'Terjadi kesalahan pada basis data']);
}
