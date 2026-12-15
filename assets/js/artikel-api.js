// Praktikum 12 - Fetch API untuk artikel
const API_URL = '/Lab10Web/api/artikel.php';
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

async function loadArtikel() {
  const container = document.getElementById('daftar-artikel');
  container.textContent = 'Memuat data...';              // loading state

  try {
    const response = await fetch(API_URL);
    if (!response.ok) {
      throw new Error(`HTTP ${response.status}`);
    }
    const result = await response.json();
    if (!result.success) {
      throw new Error(result.message || 'Gagal mengambil data');
    }

    container.replaceChildren();
    if (result.data.length === 0) {                        // empty state
      container.textContent = 'Belum ada artikel.';
      return;
    }

    result.data.forEach((artikel) => {
      const item  = document.createElement('article');
      const judul = document.createElement('h3');
      const isi   = document.createElement('p');
      judul.textContent = artikel.judul;                   // textContent -> aman dari XSS
      isi.textContent   = artikel.isi;
      item.append(judul, isi);
      container.appendChild(item);
    });
  } catch (error) {                                        // error state
    container.textContent = 'Gagal memuat data: ' + error.message;
    console.error(error);
  }
}

const form = document.getElementById('form-artikel');
if (form) {
  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const payload = {
      judul: document.getElementById('judul').value.trim(),
      isi: document.getElementById('isi').value.trim(),
    };
    const pesan = document.getElementById('pesan-api');
    pesan.className = '';
    pesan.textContent = 'Mengirim data...';

    try {
      const response = await fetch(API_URL, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-Token': csrfToken,
        },
        body: JSON.stringify(payload),
      });
      const result = await response.json();
      if (!response.ok) {
        throw new Error(result.message || `HTTP ${response.status}`);
      }
      pesan.className = 'ok';
      pesan.textContent = result.message;
      form.reset();
      await loadArtikel();
    } catch (error) {
      pesan.className = 'err';
      pesan.textContent = 'Gagal: ' + error.message;
    }
  });
}

document.addEventListener('DOMContentLoaded', loadArtikel);
