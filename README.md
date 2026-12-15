<div align="center">

# Praktikum 12 — Integrasi API dan Web Dinamis
### REST API • JSON • HTTP Method • Fetch/AJAX

**Project: Lab10Web** (pengembangan lanjutan Praktikum 10 dan 11)

</div>

| | |
|---|---|
| **Nama** | Sairin bin Rubad |
| **NIM** | 312510134 |
| **Mata Kuliah** | Pemrograman Web |
| **Program Studi** | S1 Teknik Informatika |
| **Universitas** | Universitas Pelita Bangsa |
| **Praktikum** | 12 — Integrasi API dan Web Dinamis |

---

## Daftar Isi

1. [Deskripsi Singkat](#1-deskripsi-singkat)
2. [Struktur Project](#2-struktur-project)
3. [Cara Menjalankan Aplikasi](#3-cara-menjalankan-aplikasi)
4. [Endpoint GET dan Pengujian JSON](#4-endpoint-get-dan-pengujian-json)
5. [Mengambil Data dengan Fetch](#5-mengambil-data-dengan-fetch)
6. [Autentikasi (Integrasi Praktikum 10–11)](#6-autentikasi-integrasi-praktikum-1011)
7. [Mengirim Data dengan POST (Fetch)](#7-mengirim-data-dengan-post-fetch)
8. [Pengayaan PUT/PATCH dan DELETE](#8-pengayaan-putpatch-dan-delete)
9. [Pengujian API (9 Skenario Modul)](#9-pengujian-api-9-skenario-modul)
10. [Dokumentasi API (URL, Method, Request, Response)](#10-dokumentasi-api)
11. [Keamanan API](#11-keamanan-api)
12. [Kendala dan Langkah Debugging](#12-kendala-dan-langkah-debugging)
13. [Checklist Pengumpulan](#13-checklist-pengumpulan)

---

## 1. Deskripsi Singkat

Praktikum 12 melanjutkan aplikasi modular **Lab10Web** (Praktikum 10: PHP OOP, routing, CRUD; Praktikum 11: login dan session).
Yang ditambahkan pada praktikum ini:

- **`api/artikel.php`** — endpoint REST yang mengirim JSON murni (GET, POST, PUT, PATCH, DELETE).
- **`assets/js/artikel-api.js`** — Fetch API untuk mengambil dan mengirim data **tanpa reload halaman**.
- **`module/artikel/api-demo.php`** — halaman pemanggil API, sudah didaftarkan pada whitelist route `index.php`.

Class, module CRUD, template, routing, dan autentikasi sebelumnya **tidak dihapus** dan tetap berjalan.

## 2. Struktur Project

```
Lab10Web/
├── class/
│   ├── Database.php          # koneksi private + method publik (enkapsulasi dipertahankan)
│   ├── Form.php
│   └── Auth.php
├── api/                      [BARU]
│   └── artikel.php           # endpoint REST JSON
├── assets/
│   ├── js/artikel-api.js     [BARU] Fetch GET + POST
│   └── css/style.css
├── module/
│   ├── artikel/              # CRUD (Praktikum 10) + api-demo.php [BARU]
│   ├── auth/                 # login / logout (Praktikum 11)
│   └── dashboard/
├── template/                 # header.php, footer.php
├── config.php
├── index.php                 # router + whitelist
├── .htaccess
├── database.sql              # skema tabel + data awal + akun demo
├── docs/                     # log hasil uji API (curl) dan log request
├── screenshots/              # 20 bukti pengujian
├── README.md
└── JAWABAN.md                # jawaban latihan & pertanyaan pemahaman
```

> `Database.php` menyimpan koneksi sebagai **private**. Endpoint tidak mengakses `$db->conn` langsung, melainkan memakai method publik:
> `getAllArticles()`, `getArticle()`, `insertArticle()`, `updateArticle()`, `deleteArticle()`.

## 3. Cara Menjalankan Aplikasi

1. Letakkan folder project di `htdocs` (XAMPP) atau `www` (Laragon) dengan nama **`Lab10Web`**.
   Jika namanya berbeda, ubah `BASE_URL` di `config.php` dan `API_URL` di `assets/js/artikel-api.js`.
2. Jalankan **Apache** dan **MySQL**.
3. Import **`database.sql`** melalui phpMyAdmin (membuat database `lab10web`, tabel `artikel` dan `users`, data contoh, dan akun demo).
4. Sesuaikan kredensial database di `config.php` bila perlu (default XAMPP: user `root`, password kosong).
5. Buka **http://localhost/Lab10Web/index.php**.

**Akun demo:** username `sairin` — password `312510134`

| URL halaman | Keterangan | Perlu login |
|---|---|---|
| `/Lab10Web/index.php?page=auth/login` | Login | Tidak |
| `/Lab10Web/index.php?page=dashboard/index` | Dashboard | Ya |
| `/Lab10Web/index.php?page=artikel/index` | CRUD artikel (Praktikum 10) | Ya |
| `/Lab10Web/index.php?page=artikel/api-demo` | Demo Fetch API | Daftar: tidak · Form POST: ya |

---

## 4. Endpoint GET dan Pengujian JSON

`api/artikel.php` menetapkan `Content-Type: application/json; charset=utf-8`, hanya menerima method yang didukung (selain itu **405**), dan menangkap error dengan **500** berpesan umum.

```php
header('Content-Type: application/json; charset=utf-8');

if ($method === 'GET') {
    $db = new Database();
    respond(200, ['success' => true, 'data' => $db->getAllArticles()]);
}
```

**Pengujian:** buka `http://localhost/Lab10Web/api/artikel.php`. Respons harus berupa **JSON tanpa header/footer HTML**.

![Respons JSON endpoint GET](screenshots/01_endpoint_get_json.png)
*Gambar 1 — Endpoint GET mengembalikan JSON murni dengan status 200.*

## 5. Mengambil Data dengan Fetch

Fungsi `loadArtikel()` di `assets/js/artikel-api.js` memeriksa `response.ok`, mem-parse JSON, lalu menampilkan data dengan `textContent` (aman dari XSS). Tiga kondisi ditangani: **loading**, **empty**, dan **error**.

```js
const response = await fetch(API_URL);
if (!response.ok) throw new Error(`HTTP ${response.status}`);
const result = await response.json();
result.data.forEach((artikel) => {
  judul.textContent = artikel.judul;   // textContent -> anti XSS
  isi.textContent   = artikel.isi;
});
```

![Daftar artikel diambil dengan Fetch](screenshots/02_api_demo_get_fetch.png)
*Gambar 2 — Halaman `api-demo` menampilkan daftar artikel hasil Fetch GET.*

**Empty state** — saat tabel kosong, API tetap membalas 200 dengan `data` berupa array kosong dan halaman menampilkan "Belum ada artikel.":

![Empty state](screenshots/12_empty_state_tabel_kosong.png)
*Gambar 3 — Tampilan saat tabel artikel kosong.*

![GET tabel kosong](screenshots/13_get_tabel_kosong.png)
*Gambar 4 — Respons API saat tabel kosong: status 200 dan data array kosong.*

**Error state** — saat jaringan gagal, pesan error tampil di halaman (bukan hanya di console):

![Fetch gagal jaringan](screenshots/11_fetch_gagal_jaringan.png)
*Gambar 5 — Fetch gagal jaringan menampilkan "Gagal memuat data: ...".*

## 6. Autentikasi (Integrasi Praktikum 10–11)

Login dan CRUD dari praktikum sebelumnya **tetap berjalan**. Endpoint tulis memakai `$_SESSION['user']` dari login ini.

![Halaman login](screenshots/03_halaman_login.png)
*Gambar 6 — Halaman login (Praktikum 11).*

![Dashboard setelah login](screenshots/04_dashboard_setelah_login.png)
*Gambar 7 — Dashboard setelah login berhasil.*

![CRUD Praktikum 10](screenshots/05_crud_praktikum10_tetap_jalan.png)
*Gambar 8 — Modul CRUD artikel (Praktikum 10) tetap berfungsi.*

## 7. Mengirim Data dengan POST (Fetch)

Urutan pemeriksaan pada endpoint POST:

1. **Login** — belum login → **401** (JSON, *bukan* redirect HTML).
2. **CSRF** — header `X-CSRF-Token` tidak cocok → **403**.
3. **Validasi** — judul/isi kosong → **400**.
4. **Simpan** dengan prepared statement → **201 Created**.

```php
if (!isset($_SESSION['user'])) {
    respond(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
}
if (!hash_equals($_SESSION['csrf_token'], $token)) {
    respond(403, ['success' => false, 'message' => 'Token CSRF tidak valid']);
}
if ($judul === '' || $isi === '') {
    respond(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
}
$id = $db->insertArticle($judul, $isi);   // prepared statement
respond(201, ['success' => true, 'message' => 'Artikel berhasil ditambahkan', 'id' => $id]);
```

Form pada halaman demo mengirim data memakai `JSON.stringify()` dan `fetch()` **tanpa reload**; setelah sukses, daftar dimuat ulang oleh `loadArtikel()`.

![Form POST setelah login](screenshots/06_api_demo_form_login.png)
*Gambar 9 — Form tambah artikel tampil setelah login.*

**Input tidak valid** (hanya spasi, lolos atribut `required` browser) **ditolak server dengan 400**:

![POST tidak valid](screenshots/07_post_invalid_400.png)
*Gambar 10 — Penolakan input tidak valid: pesan "Gagal: Judul dan isi wajib diisi".*

**Input valid** → **201**, artikel langsung muncul di daftar tanpa reload:

![POST valid](screenshots/08_post_valid_201.png)
*Gambar 11 — POST valid berhasil: "Artikel berhasil ditambahkan" dan daftar ter-update.*

![Respons POST 201 dan GET id](screenshots/17_post_valid_201.png)
*Gambar 12 — Respons `201 Created` beserta `id` artikel baru, dan GET satu artikel (`?id=`).*

**Bukti data tersimpan di database:**

![Isi tabel artikel](screenshots/20_bukti_data_tersimpan_db.png)
*Gambar 13 — Isi tabel `artikel` setelah pengujian: data hasil POST tersimpan.*

**Data berisi karakter HTML** ditampilkan sebagai **teks**, tidak dieksekusi:

![HTML tampil sebagai teks](screenshots/09_karakter_html_tampil_sebagai_teks.png)
*Gambar 14 — `<script>` dan tag HTML tampil apa adanya sebagai teks.*

## 8. Pengayaan PUT/PATCH dan DELETE

ID dikirim lewat query string (`api/artikel.php?id=5`), divalidasi dengan `FILTER_VALIDATE_INT`, dan dicek keberadaannya (**404** bila tidak ada). Semua memakai prepared statement dan dilindungi login + CSRF.

| Method | Perilaku |
|---|---|
| `PUT` | Mengganti artikel — `judul` dan `isi` **wajib** |
| `PATCH` | Mengubah sebagian — boleh salah satu field |
| `DELETE` | Menghapus artikel |

![PUT PATCH DELETE](screenshots/18_put_patch_delete.png)
*Gambar 15 — PUT, PATCH, DELETE berhasil (200) dan DELETE ID yang tidak ada menghasilkan 404.*

## 9. Pengujian API (9 Skenario Modul)

| No | Skenario | Hasil yang diharapkan | Hasil | Bukti |
|---|---|---|---|---|
| 1 | GET endpoint artikel | 200 + JSON daftar artikel | ✅ Sesuai | Gambar 1, 2 |
| 2 | GET saat tabel kosong | `data` array kosong | ✅ Sesuai | Gambar 3, 4 |
| 3 | POST tanpa judul/isi | 400 + pesan validasi | ✅ Sesuai | Gambar 10, 16 |
| 4 | POST tanpa login | 401 + JSON, bukan redirect | ✅ Sesuai | Gambar 17 |
| 5 | POST valid setelah login | 201 + data tersimpan | ✅ Sesuai | Gambar 11, 12, 13 |
| 6 | Method tidak didukung | 405 | ✅ Sesuai | Gambar 18 |
| 7 | Database tidak tersedia | 500 pesan umum | ✅ Sesuai | Gambar 19 |
| 8 | Fetch gagal jaringan | Pesan error tampil di halaman | ✅ Sesuai | Gambar 5 |
| 9 | Data berisi karakter HTML | Tampil sebagai teks | ✅ Sesuai | Gambar 14 |

**Skenario 3 dan CSRF** — validasi server dan perlindungan token:

![Validasi 400 dan CSRF 403](screenshots/16_validasi_400_dan_csrf_403.png)
*Gambar 16 — Token CSRF salah → 403, judul/isi kosong → 400, ID tidak valid → 400.*

**Skenario 4** — tanpa login, respons berupa JSON (bukan HTML):

![POST tanpa login](screenshots/14_post_tanpa_login_401.png)
*Gambar 17 — POST dan DELETE tanpa login menghasilkan 401 JSON.*

**Skenario 6** — method tidak didukung:

![Method tidak didukung](screenshots/15_method_tidak_didukung_405.png)
*Gambar 18 — Method `OPTIONS` ditolak dengan 405.*

**Skenario 7** — database tidak tersedia, detail error tidak bocor ke client:

![Database down 500](screenshots/19_database_down_500.png)
*Gambar 19 — Saat MySQL mati: status 500 dengan pesan umum "Terjadi kesalahan pada server".*

### Dokumentasi Network Tab

Request dan response yang tercatat selama pengujian (URL, method, status, request payload, response):

![Network tab](screenshots/10_network_tab.png)
*Gambar 20 — Catatan Network: GET 200, POST 400 (kosong), POST 201 (valid). Console JavaScript: tidak ada error.*

Data lengkap request juga tersimpan di `docs/network_log.json`, dan hasil lengkap perintah `curl` di `docs/hasil_uji_api.txt`.

> **Catatan:** screenshot dibuat otomatis dengan Chromium headless (Playwright) terhadap aplikasi yang benar-benar dijalankan (PHP 8.3 + MariaDB). Panel Network (Gambar 20) dan tampilan terminal (Gambar 4, 12, 13, 15–19) dirender ulang dari data request/respons nyata, bukan tangkapan panel DevTools asli.

---

## 10. Dokumentasi API

**Base URL:** `http://localhost/Lab10Web/api/artikel.php`
**Format:** semua respons `Content-Type: application/json; charset=utf-8`

| Method | URL | Autentikasi | Fungsi | Sukses |
|---|---|---|---|---|
| GET | `/api/artikel.php` | Tidak | Daftar artikel | 200 |
| GET | `/api/artikel.php?id=5` | Tidak | Satu artikel | 200 |
| POST | `/api/artikel.php` | Login + CSRF | Tambah artikel | 201 |
| PUT | `/api/artikel.php?id=5` | Login + CSRF | Ganti seluruh artikel | 200 |
| PATCH | `/api/artikel.php?id=5` | Login + CSRF | Ubah sebagian | 200 |
| DELETE | `/api/artikel.php?id=5` | Login + CSRF | Hapus artikel | 200 |

### Contoh Request dan Response

**GET** `/api/artikel.php` → `200 OK`
```json
{
  "success": true,
  "data": [
    { "id": "3", "judul": "Fetch API dan AJAX", "isi": "Fetch memungkinkan JavaScript mengambil data ..." }
  ]
}
```

**POST** `/api/artikel.php`
```http
Content-Type: application/json
X-CSRF-Token: <token dari <meta name="csrf-token">>

{"judul":"Judul artikel","isi":"Isi artikel"}
```
→ `201 Created`
```json
{ "success": true, "message": "Artikel berhasil ditambahkan", "id": 4 }
```

**PUT** `?id=4` — body `{"judul":"...","isi":"..."}` · **PATCH** `?id=4` — body salah satu field · **DELETE** `?id=4` — tanpa body.
Respons: `{"success":true,"message":"Artikel berhasil diperbarui"}` / `{"success":true,"message":"Artikel berhasil dihapus"}`

### Kode Status

| Status | Kapan terjadi |
|---|---|
| 200 | GET / PUT / PATCH / DELETE berhasil |
| 201 | POST berhasil |
| 400 | Judul/isi kosong, atau ID tidak valid |
| 401 | Belum login (JSON, bukan redirect) |
| 403 | Token CSRF tidak ada/salah |
| 404 | Artikel tidak ditemukan |
| 405 | Method tidak didukung |
| 500 | Kesalahan server/database (pesan umum) |

### Autentikasi

- Method **GET** bersifat publik.
- Method **POST/PUT/PATCH/DELETE** memakai **session login** (`$_SESSION['user']`) dan **token CSRF** pada header `X-CSRF-Token`.
- Token CSRF diambil dari `<meta name="csrf-token">` pada halaman yang sudah dimuat server.

## 11. Keamanan API

- ✅ Validasi input di **server** (`trim`, cek kosong, `FILTER_VALIDATE_INT`); validasi JavaScript hanya membantu pengguna.
- ✅ **Prepared statement** pada seluruh query database.
- ✅ Status HTTP tepat; detail exception **tidak** dikirim ke client (hanya `error_log`).
- ✅ `Content-Type: application/json; charset=utf-8` dan `X-Content-Type-Options: nosniff`.
- ✅ Endpoint tulis dibatasi **autentikasi** (401) dan **CSRF** (403).
- ✅ Tidak ada password/secret/token privat di JavaScript; `password_hash` tidak dikirim dan tidak disimpan di session.
- ✅ Frontend memakai `textContent` → data tidak dieksekusi sebagai HTML.
- ⚠️ Untuk server publik, gunakan **HTTPS**.

## 12. Kendala dan Langkah Debugging

| Kendala | Penyebab | Solusi |
|---|---|---|
| Koneksi tidak bisa diakses langsung | Properti `$conn` pada `Database` bersifat `private` | Menambah method publik (`getAllArticles`, `insertArticle`, dll.) agar enkapsulasi terjaga |
| `response.json()` gagal saat belum login | Redirect ke halaman login mengembalikan HTML | Endpoint tidak me-redirect, tetapi mengirim **401 JSON** |
| POST ditolak 403 | Fetch tidak mengirim token CSRF | Token disimpan di `<meta name="csrf-token">` dan dikirim lewat header `X-CSRF-Token` |
| Fetch 404 | Prefix `/Lab10Web` tidak sama dengan nama folder | Sesuaikan `BASE_URL` (`config.php`) dan `API_URL` (`artikel-api.js`) |
| Input spasi lolos validasi form | Atribut `required` hanya cek kosong | Server melakukan `trim()` lalu menolak dengan 400 |

**Alat debugging:** DevTools → **Network** (URL, method, status, payload, response) · DevTools → **Console** (error JavaScript) · phpMyAdmin (isi tabel) · `error_log` PHP (penyebab error 500).

## 13. Checklist Pengumpulan

- [x] Repository/project Lab10Web yang sama dengan Praktikum 10–11
- [x] Endpoint API (`api/artikel.php`), halaman pemanggil (`module/artikel/api-demo.php`), dan JavaScript Fetch (`assets/js/artikel-api.js`)
- [x] Screenshot JSON endpoint, Network tab, hasil GET/POST, dan uji tanpa login
- [x] Bukti data tersimpan di database dan penolakan input tidak valid
- [x] `README.md` berisi URL endpoint, method, format request/response, autentikasi, dan cara menjalankan
- [x] Penjelasan kendala dan langkah debugging
- [x] CRUD dan autentikasi Praktikum 10–11 tetap berjalan

---
<div align="center">Sairin bin Rubad — 312510134 — Universitas Pelita Bangsa</div>
