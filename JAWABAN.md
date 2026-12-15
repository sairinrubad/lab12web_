# Jawaban Praktikum 12 — Integrasi API dan Web Dinamis

**Nama:** Sairin bin Rubad  **NIM:** 312510134
**Mata Kuliah:** Pemrograman Web  **Program Studi:** S1 Teknik Informatika

---

## A. Latihan dan Tugas Pengembangan

| No | Tugas | Implementasi |
|---|---|---|
| 1 | Endpoint GET dari tabel Praktikum 10 | `api/artikel.php` (GET) memanggil `Database::getAllArticles()` |
| 2 | Frontend Fetch dengan loading, empty, error state | `assets/js/artikel-api.js` → `loadArtikel()`; halaman `module/artikel/api-demo.php` |
| 3 | POST tanpa reload | Form `#form-artikel` + `fetch(..., {method:'POST'})`, lalu `loadArtikel()` dipanggil ulang |
| 4 | POST hanya untuk user login | Cek `$_SESSION['user']` → 401 bila belum login; ditambah CSRF token (403) |
| 5 | Pengayaan PUT/PATCH/DELETE | Tersedia dengan prepared statement, validasi ID, cek 404 |
| 6 | Dokumentasi Network tab | Screenshot `10_network_tab.png` + `docs/network_log.json` |
| 7 | CRUD & autentikasi P10–11 tetap jalan | Screenshot `03`, `04`, `05` |

## B. Bukti Screenshot

| No | File | Keterangan |
|---|---|---|
| 01 | `screenshots/01_endpoint_get_json.png` | JSON murni dari endpoint GET |
| 02 | `screenshots/02_api_demo_get_fetch.png` | Daftar artikel diambil dengan Fetch (belum login) |
| 03 | `screenshots/03_halaman_login.png` | Halaman login |
| 04 | `screenshots/04_dashboard_setelah_login.png` | Dashboard setelah login |
| 05 | `screenshots/05_crud_praktikum10_tetap_jalan.png` | CRUD Praktikum 10 tetap berjalan |
| 06 | `screenshots/06_api_demo_form_login.png` | Halaman API demo dengan form (sudah login) |
| 07 | `screenshots/07_post_invalid_400.png` | Input tidak valid ditolak server (400) |
| 08 | `screenshots/08_post_valid_201.png` | POST valid berhasil (201), daftar ter-update tanpa reload |
| 09 | `screenshots/09_karakter_html_tampil_sebagai_teks.png` | `<script>`/HTML tampil sebagai teks |
| 10 | `screenshots/10_network_tab.png` | Network: URL, method, status, payload, response |
| 11 | `screenshots/11_fetch_gagal_jaringan.png` | Error jaringan tampil di halaman |
| 12 | `screenshots/12_empty_state_tabel_kosong.png` | Empty state: "Belum ada artikel." |
| 13 | `screenshots/13_get_tabel_kosong.png` | GET tabel kosong → 200 dengan `data: []` |
| 14 | `screenshots/14_post_tanpa_login_401.png` | POST/DELETE tanpa login → 401 JSON |
| 15 | `screenshots/15_method_tidak_didukung_405.png` | Method tidak didukung → 405 |
| 16 | `screenshots/16_validasi_400_dan_csrf_403.png` | CSRF 403, validasi 400, ID tidak valid 400 |
| 17 | `screenshots/17_post_valid_201.png` | POST valid → 201 dan GET `?id=` |
| 18 | `screenshots/18_put_patch_delete.png` | PUT, PATCH, DELETE (200) dan DELETE id tak ada (404) |
| 19 | `screenshots/19_database_down_500.png` | Database mati → 500 pesan umum |
| 20 | `screenshots/20_bukti_data_tersimpan_db.png` | Bukti data tersimpan di database |

## C. Skenario Pengujian (Bab 9)

| No | Skenario | Hasil yang diharapkan | Hasil uji |
|---|---|---|---|
| 1 | GET endpoint artikel | 200 + JSON daftar artikel | ✅ 200 |
| 2 | GET saat tabel kosong | `data` array kosong | ✅ `[]` |
| 3 | POST tanpa judul/isi | 400 + pesan validasi | ✅ 400 |
| 4 | POST tanpa login | 401 JSON, bukan redirect | ✅ 401 |
| 5 | POST valid setelah login | 201 + data tersimpan | ✅ 201, id tercatat di DB |
| 6 | Method tidak didukung | 405 | ✅ 405 |
| 7 | Database tidak tersedia | 500 pesan umum | ✅ 500 |
| 8 | Fetch gagal jaringan | Pesan error terlihat | ✅ "Gagal memuat data: ..." |
| 9 | Data berisi karakter HTML | Tampil sebagai teks | ✅ tidak dieksekusi |

## D. Pertanyaan Pemahaman

**1. Apa perbedaan API dan REST API?**
API adalah antarmuka umum agar dua perangkat lunak dapat berkomunikasi (bisa berupa library, SOAP, RPC, dll.). REST API adalah salah satu gaya perancangan API yang berbasis *resource* (mis. `/api/artikel`), memakai HTTP method standar (GET, POST, PUT, DELETE), bersifat *stateless*, dan umumnya bertukar data dalam JSON. Jadi semua REST API adalah API, tetapi tidak semua API adalah REST.

**2. Apa fungsi endpoint?**
Endpoint adalah alamat (URL) sebuah resource yang menerima request, mis. `GET /api/artikel.php`. Endpoint menentukan ke mana client mengirim request dan operasi apa yang dilakukan server bersama HTTP method-nya.

**3. Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE.**
- **GET**: membaca data; tidak mengubah data di server.
- **POST**: membuat data baru (mis. menambah artikel).
- **PUT**: mengganti resource secara utuh (semua field dikirim).
- **PATCH**: mengubah sebagian field resource.
- **DELETE**: menghapus resource.

**4. Mengapa API sering menggunakan JSON?**
JSON berbasis teks, ringan, mudah dibaca manusia, tidak bergantung bahasa pemrograman, didukung bawaan oleh JavaScript (`JSON.parse`/`JSON.stringify`) dan PHP (`json_encode`/`json_decode`), serta mendukung struktur bersarang (objek dan array) dengan ukuran lebih kecil daripada XML.

**5. Apa perbedaan request body JSON dengan form-urlencoded?**
Form-urlencoded berformat `judul=Halo&isi=Dunia` (pasangan key=value, dibaca PHP otomatis di `$_POST`) dan hanya cocok untuk data datar. JSON (`{"judul":"Halo","isi":"Dunia"}`) mendukung tipe data dan struktur bersarang, tetapi header `Content-Type: application/json` harus diatur dan PHP membacanya manual melalui `json_decode(file_get_contents('php://input'))`, bukan `$_POST`.

**6. Mengapa `response.ok` perlu diperiksa sebelum memproses Fetch?**
`fetch()` hanya menolak promise untuk kegagalan jaringan. Status seperti 400, 401, 404, atau 500 tetap dianggap "berhasil" sehingga tidak masuk `catch`. `response.ok` bernilai `true` hanya untuk status 200–299, jadi pemeriksaan ini mencegah aplikasi memproses respons error seolah-olah data valid dan memungkinkan pesan error yang tepat ditampilkan.

**7. Apa fungsi `JSON.stringify()` dan `response.json()`?**
`JSON.stringify(obj)` mengubah objek JavaScript menjadi string JSON untuk dikirim sebagai body request. `response.json()` membaca body respons dan mengurainya (parse) dari string JSON menjadi objek JavaScript (mengembalikan Promise).

**8. Mengapa POST harus divalidasi di server?**
Validasi di JavaScript hanya membantu pengguna dan mudah dilewati (DevTools, Postman, curl). Server tidak boleh memercayai input client, sehingga validasi server wajib untuk mencegah data kosong/rusak, injeksi, dan penyalahgunaan. Pada project ini terbukti: spasi saja lolos atribut `required` browser tetapi ditolak server dengan 400 (screenshot 07).

**9. Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?**
Browser otomatis menyertakan cookie session pada setiap request ke domain yang sama, termasuk request yang dipicu situs jahat. Tanpa perlindungan, penyerang dapat membuat korban yang sedang login tanpa sadar mengirim POST/DELETE. Solusinya token CSRF acak per session yang harus dikirim di header (`X-CSRF-Token`) dan diverifikasi server (403 bila tidak cocok).

**10. Apa perbedaan status 401, 403, 404, dan 500?**
- **401 Unauthorized**: belum terautentikasi (belum login).
- **403 Forbidden**: sudah dikenali tetapi tidak berhak/ditolak (di project ini: token CSRF salah).
- **404 Not Found**: resource tidak ditemukan.
- **500 Internal Server Error**: kesalahan di sisi server (mis. database tidak tersedia).

## E. Kendala dan Debugging

Lihat bagian **Kendala dan Debugging** pada `README.md`.
