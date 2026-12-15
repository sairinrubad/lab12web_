<?php
/**
 * REST API Artikel - Praktikum 12
 *   GET    /api/artikel.php          -> daftar artikel (publik)
 *   GET    /api/artikel.php?id=5     -> satu artikel (publik)
 *   POST   /api/artikel.php          -> tambah artikel   (login + CSRF)
 *   PUT    /api/artikel.php?id=5     -> ganti artikel    (login + CSRF)
 *   PATCH  /api/artikel.php?id=5     -> ubah sebagian    (login + CSRF)
 *   DELETE /api/artikel.php?id=5     -> hapus artikel    (login + CSRF)
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function respond(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

$method  = $_SERVER['REQUEST_METHOD'];
$allowed = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

if (!in_array($method, $allowed, true)) {
    header('Allow: ' . implode(', ', $allowed));
    respond(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

try {
    // ---------- GET (publik) ----------
    if ($method === 'GET') {
        $db = new Database();
        if (isset($_GET['id'])) {
            $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
            if (!$id || $id < 1) {
                respond(400, ['success' => false, 'message' => 'ID tidak valid']);
            }
            $row = $db->getArticle($id);
            if (!$row) {
                respond(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
            }
            respond(200, ['success' => true, 'data' => $row]);
        }
        respond(200, ['success' => true, 'data' => $db->getAllArticles()]);
    }

    // ---------- Method tulis: autentikasi + CSRF ----------
    if (!isset($_SESSION['user'])) {
        respond(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    }
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        respond(403, ['success' => false, 'message' => 'Token CSRF tidak valid']);
    }

    $db    = new Database();
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        $input = [];
    }

    // ---------- POST ----------
    if ($method === 'POST') {
        $judul = trim((string) ($input['judul'] ?? ''));
        $isi   = trim((string) ($input['isi'] ?? ''));
        if ($judul === '' || $isi === '') {
            respond(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
        }
        $id = $db->insertArticle($judul, $isi);
        respond(201, ['success' => true, 'message' => 'Artikel berhasil ditambahkan', 'id' => $id]);
    }

    // ---------- PUT / PATCH / DELETE butuh ID ----------
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        respond(400, ['success' => false, 'message' => 'ID tidak valid']);
    }
    $lama = $db->getArticle($id);
    if (!$lama) {
        respond(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
    }

    if ($method === 'DELETE') {
        $db->deleteArticle($id);
        respond(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
    }

    // PUT: wajib lengkap. PATCH: boleh sebagian.
    if ($method === 'PUT') {
        $judul = trim((string) ($input['judul'] ?? ''));
        $isi   = trim((string) ($input['isi'] ?? ''));
    } else {
        $judul = trim((string) ($input['judul'] ?? $lama['judul']));
        $isi   = trim((string) ($input['isi'] ?? $lama['isi']));
    }
    if ($judul === '' || $isi === '') {
        respond(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
    }
    $db->updateArticle($id, $judul, $isi);
    respond(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui']);

} catch (Throwable $e) {
    error_log($e->getMessage());   // detail hanya di log server
    respond(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server']);
}
