<?php
$judulHalaman = 'Ubah Artikel';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$db = new Database();
$row = $id ? $db->getArticle($id) : null;
if (!$row) { header('Location: ' . BASE_URL . '/index.php?page=artikel/index'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    $j = trim($_POST['judul'] ?? ''); $i = trim($_POST['isi'] ?? '');
    if ($j !== '' && $i !== '') {
        $db->updateArticle($id, $j, $i);
        header('Location: ' . BASE_URL . '/index.php?page=artikel/index'); exit;
    }
}
include __DIR__ . '/../../template/header.php';
?>
<div class="card">
  <h2>Ubah Artikel</h2>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
    <?= Form::input('judul', 'Judul', $row['judul']) ?>
    <?= Form::textarea('isi', 'Isi', $row['isi']) ?>
    <button type="submit">Perbarui</button>
  </form>
</div>
<?php include __DIR__ . '/../../template/footer.php';
