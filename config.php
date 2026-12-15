<?php
// Konfigurasi aplikasi Lab10Web
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'lab10web');

// Prefix folder project (sesuaikan dengan nama folder / virtual host)
define('BASE_URL', '/Lab10Web');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Token CSRF untuk request tulis (POST/PUT/PATCH/DELETE)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
