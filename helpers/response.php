<?php
function sendResponse(int $status, $data = null): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function getJsonBody(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if ($raw === '' || $raw === false) return [];
    if (!is_array($data)) sendResponse(400, ['error' => 'Body JSON tidak valid']);
    return $data;
}
