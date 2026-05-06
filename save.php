<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$body = json_decode(file_get_contents('php://input'), true);

if (!$body || ($body['token'] ?? '') !== '122337') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$content = $body['content'] ?? '';

if (strpos($content, '<!DOCTYPE html>') === false || strpos($content, 'SD_S') === false) {
    echo json_encode(['error' => 'Ungültiger Inhalt']);
    exit;
}

if (file_put_contents('index.html', $content) !== false) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['error' => 'Datei konnte nicht gespeichert werden (Schreibrechte prüfen)']);
}
?>
