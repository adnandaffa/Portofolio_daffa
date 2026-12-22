<?php
/**
 * Contact Inquiry Endpoint
 * Validates incoming project inquiry data and stores submissions in JSON format.
 */

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'ok' => false,
        'message' => 'Metode permintaan tidak diizinkan. Gunakan POST.',
    ]);
    exit;
}

$rawBody = file_get_contents('php://input');
$payload = json_decode($rawBody, true);

if (!is_array($payload)) {
    $payload = $_POST;
}

$name = trim((string) ($payload['name'] ?? ''));
$contact = trim((string) ($payload['contact'] ?? ''));
$details = trim((string) ($payload['details'] ?? ''));

$errors = [];

if (mb_strlen($name) < 2) {
    $errors['name'] = 'Nama minimal terdiri dari 2 karakter.';
}

if (mb_strlen($contact) < 4) {
    $errors['contact'] = 'Masukkan email atau nomor WhatsApp yang valid.';
}

if (mb_strlen($details) < 10) {
    $errors['details'] = 'Detail proyek minimal 10 karakter agar kebutuhan dapat dipahami.';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
        'ok' => false,
        'message' => 'Periksa kembali data yang Anda masukkan.',
        'errors' => $errors,
    ]);
    exit;
}

$storageDir = __DIR__ . '/../storage';
if (!is_dir($storageDir)) {
    mkdir($storageDir, 0755, true);
}

$storageFile = $storageDir . '/inquiries.json';
$existing = [];

if (file_exists($storageFile)) {
    $decoded = json_decode((string) file_get_contents($storageFile), true);
    if (is_array($decoded)) {
        $existing = $decoded;
    }
}

$entry = [
    'id' => uniqid('inq_', true),
    'name' => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
    'contact' => htmlspecialchars($contact, ENT_QUOTES, 'UTF-8'),
    'details' => htmlspecialchars($details, ENT_QUOTES, 'UTF-8'),
    'created_at' => date('c'),
];

$existing[] = $entry;

$saved = file_put_contents(
    $storageFile,
    json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
    LOCK_EX
);

if ($saved === false) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'message' => 'Gagal menyimpan pesan di server. Silakan coba beberapa saat lagi.',
    ]);
    exit;
}

http_response_code(200);
echo json_encode([
    'ok' => true,
    'message' => 'Pesan proyek berhasil dikirim. Dzaki Adnandaffa akan menghubungi Anda dalam 1x24 jam kerja.',
    'inquiry_id' => $entry['id'],
]);
