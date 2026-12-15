<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Auth.php';

// Whitelist route: modul/halaman => butuh login?
$routes = [
    'dashboard/index'  => true,
    'artikel/index'    => true,
    'artikel/tambah'   => true,
    'artikel/ubah'     => true,
    'artikel/hapus'    => true,
    'artikel/api-demo' => false,   // Praktikum 12 (GET publik, form POST perlu login)
    'auth/login'       => false,
    'auth/logout'      => false,
];

$page = $_GET['page'] ?? 'dashboard/index';
if (!array_key_exists($page, $routes)) {
    http_response_code(404);
    $judulHalaman = '404';
    include __DIR__ . '/template/header.php';
    echo '<div class="card"><h2>404 - Halaman tidak ditemukan</h2></div>';
    include __DIR__ . '/template/footer.php';
    exit;
}
if ($routes[$page] && !Auth::check()) {
    header('Location: ' . BASE_URL . '/index.php?page=auth/login');
    exit;
}
require __DIR__ . '/module/' . $page . '.php';
