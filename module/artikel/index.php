<?php
$judulHalaman = 'Artikel';
$db = new Database();
$data = $db->getAllArticles();
include __DIR__ . '/../../template/header.php';
?>
<div class="card">
  <h2>Data Artikel (CRUD Praktikum 10)</h2>
  <a class="btn" href="<?= BASE_URL ?>/index.php?page=artikel/tambah">+ Tambah</a>
  <table>
    <tr><th>ID</th><th>Judul</th><th>Aksi</th></tr>
    <?php foreach ($data as $r): ?>
    <tr>
      <td><?= (int) $r['id'] ?></td>
      <td><?= htmlspecialchars($r['judul']) ?></td>
      <td>
        <a href="<?= BASE_URL ?>/index.php?page=artikel/ubah&id=<?= (int) $r['id'] ?>">Ubah</a> |
        <a href="<?= BASE_URL ?>/index.php?page=artikel/hapus&id=<?= (int) $r['id'] ?>&t=<?= $_SESSION['csrf_token'] ?>" onclick="return confirm('Hapus artikel ini?')">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
<?php include __DIR__ . '/../../template/footer.php';
