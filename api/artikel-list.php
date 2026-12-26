<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../class/Database.php';

try {
    $db = new Database();

    $keyword = trim($_GET['q'] ?? '');
    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $perPage = 1;
    $page = ($page && $page > 0) ? $page : 1;
    $offset = ($page - 1) * $perPage;

    $total = $db->countArtikelByKeyword($keyword);
    $items = $db->getArtikelPaginated($keyword, $perPage, $offset);
    $totalPages = (int) ceil($total / $perPage);

    echo json_encode([
        'success' => true,
        'data' => $items,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages
        ]
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    error_log($e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data.'
    ]);
}