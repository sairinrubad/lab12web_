<?php
$judulHalaman = 'API Demo';
include __DIR__ . '/../../template/header.php';
?>
<div class="card">
  <h2>Daftar Artikel dari API</h2>
  <div id="daftar-artikel" aria-live="polite">Data akan dimuat...</div>
</div>

<div class="card">
  <h2>Tambah Artikel via Fetch (tanpa reload)</h2>
  <?php if (isset($_SESSION['user'])): ?>
  <form id="form-artikel">
    <label for="judul">Judul</label>
    <input type="text" id="judul" required>
    <label for="isi">Isi</label>
    <textarea id="isi" required></textarea>
    <button type="submit">Simpan Artikel</button>
  </form>
  <?php else: ?>
  <p>Anda belum login. <a href="<?= BASE_URL ?>/index.php?page=auth/login">Login</a> untuk menambah artikel.</p>
  <?php endif; ?>
  <p id="pesan-api" aria-live="polite"></p>
</div>
<script src="<?= BASE_URL ?>/assets/js/artikel-api.js" defer></script>
<?php include __DIR__ . '/../../template/footer.php';
