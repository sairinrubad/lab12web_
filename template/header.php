<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES) ?>">
  <title><?= htmlspecialchars($judulHalaman ?? 'Lab10Web') ?> - Lab10Web</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header>
  <strong>Lab10Web</strong>
  <nav>
    <a href="<?= BASE_URL ?>/index.php?page=dashboard/index">Dashboard</a>
    <a href="<?= BASE_URL ?>/index.php?page=artikel/index">Artikel</a>
    <a href="<?= BASE_URL ?>/index.php?page=artikel/api-demo">API Demo</a>
    <?php if (isset($_SESSION['user'])): ?>
      <a href="<?= BASE_URL ?>/index.php?page=auth/logout">Logout (<?= htmlspecialchars($_SESSION['user']['username']) ?>)</a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>/index.php?page=auth/login">Login</a>
    <?php endif; ?>
  </nav>
</header>
<main>
