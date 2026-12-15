<?php
Auth::logout();
header('Location: ' . BASE_URL . '/index.php?page=auth/login');
exit;
