<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

function sendJson($statusCode, $payload)
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function requireApiAuth()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!isset($_SESSION['user']) || empty($_SESSION['user']['id'])) {
        sendJson(401, [
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
    }
}

try {
    $db = new Database();

    // 1. GET: Membaca seluruh data artikel
    if ($method === 'GET') {
        $data = $db->getAllArticles();
        sendJson(200, [
            'success' => true,
            'data'    => $data
        ]);
    }

    // 2. POST: Menambah artikel baru (Wajib Login)
    if ($method === 'POST') {
        requireApiAuth();

        $input = json_decode(file_get_contents('php://input'), true);
        $judul = trim($input['judul'] ?? '');
        $isi   = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            sendJson(400, [
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ]);
        }

        $insertId = $db->insertArticle($judul, $isi);
        if ($insertId !== false) {
            sendJson(201, [
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id'      => $insertId
            ]);
        }

        sendJson(500, [
            'success' => false,
            'message' => 'Gagal menyimpan artikel'
        ]);
    }

    // 3. PUT / PATCH: Memperbarui artikel (Wajib Login)
    if ($method === 'PUT' || $method === 'PATCH') {
        requireApiAuth();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            sendJson(400, [
                'success' => false,
                'message' => 'ID artikel tidak valid'
            ]);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $judul = trim($input['judul'] ?? '');
        $isi   = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            sendJson(400, [
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ]);
        }

        $affected = $db->updateArticle($id, $judul, $isi);
        sendJson(200, [
            'success' => true,
            'message' => $affected > 0 ? 'Artikel berhasil diperbarui' : 'Tidak ada perubahan data'
        ]);
    }

    // 4. DELETE: Menghapus artikel (Wajib Login)
    if ($method === 'DELETE') {
        requireApiAuth();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            sendJson(400, [
                'success' => false,
                'message' => 'ID artikel tidak valid'
            ]);
        }

        $affected = $db->deleteArticle($id);
        if ($affected > 0) {
            sendJson(200, [
                'success' => true,
                'message' => 'Artikel berhasil dihapus'
            ]);
        }

        sendJson(404, [
            'success' => false,
            'message' => 'Artikel tidak ditemukan'
        ]);
    }

    // 5. Method selain GET/POST/PUT/PATCH/DELETE
    sendJson(405, [
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    sendJson(500, [
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
?>