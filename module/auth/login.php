<?php
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $error = 'Token CSRF tidak valid.';
    } else {
        $db = new Database();
        if (Auth::login($db, trim($_POST['username'] ?? ''), $_POST['password'] ?? '')) {
            header('Location: ' . BASE_URL . '/index.php?page=dashboard/index');
            exit;
        }
        $error = 'Username atau password salah.';
    }
}
$judulHalaman = 'Login';
include __DIR__ . '/../../template/header.php';
?>
<div class="card" style="max-width:420px;margin:auto">
  <h2>Login</h2>
  <?php if ($error): ?><p class="err"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
    <?= Form::input('username', 'Username') ?>
    <?= Form::input('password', 'Password', '', 'password') ?>
    <button type="submit">Masuk</button>
  </form>
</div>
<?php include __DIR__ . '/../../template/footer.php';
