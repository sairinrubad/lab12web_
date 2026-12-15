<?php
$judulHalaman = 'Dashboard';
$db = new Database();
$jumlah = count($db->getAllArticles());
include __DIR__ . '/../../template/header.php';
?>
<div class="card">
  <h2>Dashboard</h2>
  <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['user']['nama']) ?></strong>.</p>
  <p>Jumlah artikel: <strong><?= $jumlah ?></strong></p>
</div>
<?php include __DIR__ . '/../../template/footer.php';
