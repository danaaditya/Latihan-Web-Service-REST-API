<?php
header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../helpers/response.php';
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../models/Buku.php';

try {
    $pdo = (new Database())->connect();
    $buku = new Buku($pdo);
    $method = $_SERVER['REQUEST_METHOD'];
    $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
    $body = getJsonBody();

    // Latihan autentikasi: GET menggunakan API key.
    if ($method === 'GET') {
        authApiKey();

        if ($id === null) sendResponse(200, $buku->semua());

        $row = $buku->cari($id);
        if (!$row) sendResponse(404, ['error' => 'Buku tidak ditemukan']);
        sendResponse(200, $row);
    }

    // Latihan autentikasi: POST, PUT, DELETE menggunakan Bearer token.
    if (in_array($method, ['POST', 'PUT', 'DELETE'], true)) {
        authToken($pdo);
    }

    if ($method === 'POST') {
        foreach (['judul', 'penulis', 'tahun'] as $field) {
            if (!isset($body[$field]) || trim((string)$body[$field]) === '') {
                sendResponse(400, ['error' => "$field wajib diisi"]);
            }
        }
        if (!preg_match('/^\\d{4}$/', (string)$body['tahun'])) {
            sendResponse(422, ['error' => 'Tahun harus berupa 4 digit angka']);
        }

        $newId = $buku->tambah($body);
        sendResponse(201, ['id' => $newId, 'pesan' => 'Buku berhasil ditambahkan']);
    }

    if ($method === 'PUT') {
        if (!$id || !$buku->cari($id)) {
            sendResponse(404, ['error' => 'Buku tidak ditemukan']);
        }
        foreach (['judul', 'penulis', 'tahun'] as $field) {
            if (!isset($body[$field]) || trim((string)$body[$field]) === '') {
                sendResponse(400, ['error' => "$field wajib diisi"]);
            }
        }
        if (!preg_match('/^\\d{4}$/', (string)$body['tahun'])) {
            sendResponse(422, ['error' => 'Tahun harus berupa 4 digit angka']);
        }
        $buku->ubah($id, $body);
        sendResponse(200, ['pesan' => 'Buku berhasil diubah']);
    }

    if ($method === 'DELETE') {
        if (!$id || !$buku->cari($id)) {
            sendResponse(404, ['error' => 'Buku tidak ditemukan']);
        }
        $buku->hapus($id);
        sendResponse(200, ['pesan' => 'Buku berhasil dihapus']);
    }

    sendResponse(405, ['error' => 'Method tidak diizinkan']);
} catch (PDOException $e) {
    sendResponse(500, ['error' => 'Terjadi kesalahan pada basis data']);
} catch (Throwable $e) {
    sendResponse(500, ['error' => 'Terjadi kesalahan pada server']);
}
