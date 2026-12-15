<?php
$judulHalaman = 'Tambah Artikel';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    $j = trim($_POST['judul'] ?? ''); $i = trim($_POST['isi'] ?? '');
    if ($j !== '' && $i !== '') {
        (new Database())->insertArticle($j, $i);
        header('Location: ' . BASE_URL . '/index.php?page=artikel/index'); exit;
    }
}
include __DIR__ . '/../../template/header.php';
?>
<div class="card">
  <h2>Tambah Artikel</h2>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
    <?= Form::input('judul', 'Judul') ?>
    <?= Form::textarea('isi', 'Isi') ?>
    <button type="submit">Simpan</button>
  </form>
</div>
<?php include __DIR__ . '/../../template/footer.php';
