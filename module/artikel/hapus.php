<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id && hash_equals($_SESSION['csrf_token'], $_GET['t'] ?? '')) {
    (new Database())->deleteArticle($id);
}
header('Location: ' . BASE_URL . '/index.php?page=artikel/index');
exit;
