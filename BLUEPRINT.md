# MASTER PROMPT: PEMBANGUNAN CMS "mampir.my.id" (DINAMIS & SATIRE)

Bertindaklah sebagai Senior Full-Stack Laravel Developer. Bangun sebuah aplikasi web CMS (Content Management System) dengan *landing page* interaktif bertema komedi/satire yang nyeleneh dan menyebalkan untuk domain **mampir.my.id**.

## 1. ARSITEKTUR & TECH STACK (WAJIB TANPA NODE.JS BUILD)
- **Framework:** Laravel (versi terbaru yang terpasang di environment).
- **Database:** SQLite (`database/database.sqlite`) untuk deployment ringan tanpa setup server database terpisah.
- **Frontend & Styling (Zero Build Pipeline):** Gunakan **Laravel Blade** murni dikombinasikan dengan **Tailwind CSS via CDN**, **Alpine.js via CDN**, dan **Lucide Icons via CDN**. **DILARANG** menggunakan Vite, Webpack, atau memerlukan `npm run build` / `npm install` agar aplikasi langsung siap jalan di VPS hanya dengan PHP & Composer.
- **Audio Engine:** Gunakan **Web Audio API** (JavaScript murni) untuk menghasilkan efek suara sintetis (suara peluit tukang parkir, suara nada *error*, dan suara klik menyebalkan) tanpa perlu file `.mp3` eksternal.

## 2. KONSEP & PERSONA APLIKASI
**mampir.my.id** adalah platform CMS untuk menulis artikel/catatan atau membuat halaman publik, namun dibalut dengan konsep **"Kombo Tiga Dosa"** yang membuat pengunjung kesal:
1. **Birokrasi Ribet** saat baru membuka halaman.
2. **Tuan Rumah Pasif-Agresif / Malas** saat membaca isi *landing page*.
3. **Tukang Parkir Liar** saat pengunjung hendak menutup tab/keluar.

Seluruh fitur menyebalkan ini **WAJIB BISA DIATUR SECARA DINAMIS** (hidup/mati, teks, angka, dan daftar pesannya) melalui **Panel Admin**, termasuk opsi **"Mode Tobat (Normal)"** jika sewaktu-waktu website ingin tampil serius/profesional.

## 3. SKEMA DATABASE (SQLITE) & SEEDER
Buat migrasi dan *seeder* awal untuk tabel-tabel berikut:

1. **`users`**:
   - Standar Laravel.
   - Buat *seeder* akun Super Admin default:
     - Name: `Admin Mampir`
     - Email: `cimet@mampir.my.id`
     - Password: `gantengmax` (di-hash dengan `Hash::make`).
2. **`site_settings`** (Key-Value atau Single-Row JSON/Columns):
   - `site_name`: `"mampir.my.id"`
   - `active_mode`: enum/string (`'chaos'` [Kombo Tiga Dosa], `'bureaucrat'` [Birokrasi], `'lazy_host'` [Tuan Rumah Malas], `'parking_attendant'` [Tukang Parkir], `'normal'` [Mode Tobat/Profesional]). Default: `'chaos'`.
   - `enable_sound_effects`: boolean (default: `true`).
   - **Pengaturan Birokrasi (Modal Awal):**
     - `gate_enabled`: boolean (default: `true`)
     - `gate_title`: `"Loket Antrean Numpang Lewat"`
     - `gate_message`: `"Selamat datang di mampir.my.id. Silakan ambil nomor antrean sebelum melihat isi halaman ini."`
     - `gate_queue_number`: `"Z-999"`
     - `gate_wait_estimate`: `"Sedang melayani nomor A-001. Estimasi tunggu: 3 Hari Kerja (Belum termasuk cuti bersama)."`
     - `gate_bypass_text`: `"Klik di sini kalau kenal orang dalam"`
   - **Pengaturan Tuan Rumah Malas (Hero & CTA):**
     - `hero_title`: `"Ngapain Mampir? Gak Ada Suguhan."`
     - `hero_subtitle`: `"CMS seadanya buat numpang naruh tulisan. Jangan banyak nuntut, servernya aja numpang."`
     - `cta_text`: `"Mulai Nulis Sekarang"`
     - `cta_dodge_count`: integer (default: `3` — berapa kali tombol kabur menghindar dari kursor sebelum pasrah).
     - `cta_surrender_text`: `"Iya-iya silakan klik, ngotot banget."`
   - **Pengaturan Cek Server Palsu:**
     - `server_statuses`: JSON array berisi daftar status acak (default: `["Server lagi istirahat makan siang (11.30 - 15.00 WIB)", "Petugas sedang ngopi di warung sebelah", "Sinyal lagi nyari wangsit", "Server lagi ngambek, coba bujuk besok"]`).
   - **Pengaturan Tukang Parkir (Exit Intent):**
     - `exit_trap_enabled`: boolean (default: `true`)
     - `exit_trap_headline`: `"PRIIITTT!! TERUS... TERUS... MUNDUR BANG!"`
     - `exit_trap_message`: `"Mampir doang tetep bayar parkir Rp 2.000 ya! Gak ada kembalian."`
     - `exit_trap_button`: `"Bayar Rp 2.000 (Pura-pura)"`
   - **Pengaturan Mode Tobat (Normal):**
     - `normal_hero_title`: `"Platform Publishing & CMS Ringan untuk Semua."`
     - `normal_hero_subtitle`: `"Tulis, kelola, dan bagikan pemikiran Anda dengan cepat dan tanpa kerumitan."`
3. **`posts`** (Fitur CMS Sesungguhnya):
   - `id`, `user_id` (foreign key), `title`, `slug` (unique), `excerpt`, `content` (longText), `featured_image` (nullable string, simpan di `public/uploads/posts`), `status` (`'draft'`, `'published'`), `views_count` (default 0), `timestamps`.
   - Buat 3 contoh artikel dummy bertema komedi/satire melalui seeder.
4. **`pricing_tiers`** (Paket Harga Absurd/Normal di Landing Page):
   - `id`, `name`, `price_label`, `description`, `features` (JSON array), `button_text`, `is_highlighted` (boolean), `sort_order`.
   - Seeder awal:
     - Paket 1: *Gratis* (`Rp 0`) - "Cuma boleh lihat halaman depan, dilarang protes."
     - Paket 2: *Jalur Cepat* (`Rp 99.000/bln`) - "Tetap lemot, tapi animasi loading-nya lebih estetik."

## 4. HALAMAN PUBLIK & PENGALAMAN PENGGUNA (FRONTEND)
- **Gaya Visual:** Gunakan gaya **Neo-Brutalism** (garis tepi hitam tebal `border-2 border-black`, bayangan kotak kaku `shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]`, warna latar kuning pucat/putih tulang dengan aksen kuning stabilo `#FACC15`, merah `#EF4444`, dan biru spanduk `#2563EB`) saat mode iseng aktif, dan otomatis berubah menjadi tampilan bersih/minimalis saat `active_mode === 'normal'`.
- **Komponen Interaktif di Landing Page (`/`):**
  1. **Modal Antrean Birokrasi:** Muncul saat halaman dimuat (jika aktif). Pengguna harus klik "Ambil Nomor Antrean", lalu muncul nomor antrean & estimasi tunggu yang tidak masuk akal. Hanya bisa ditutup lewat teks kecil `gate_bypass_text`.
  2. **Tombol CTA Kabur (Alpine.js):** Saat kursor mouse mendekati tombol CTA (`@mouseenter`), tombol berpindah posisi secara acak di dalam kontainernya sebanyak `cta_dodge_count` kali sebelum berhenti dan berubah teks menjadi `cta_surrender_text`.
  3. **Widget Cek Status Server:** Tombol interaktif yang menampilkan status acak dari array `server_statuses` dengan animasi loading palsu selama 1.5 detik.
  4. **Daftar Artikel Terbaru (Blog CMS):** Menampilkan artikel dengan status `published` dari database agar fungsi CMS benar-benar berjalan. Klik artikel menuju `/baca/{slug}`.
  5. **Exit-Intent Tukang Parkir:** Deteksi `document.addEventListener('mouseleave')` ke arah atas viewport (`e.clientY <= 0`) atau tombol "Keluar" di navbar. Saat terpicu (sekali per sesi atau setiap kali sesuai pengaturan), munculkan overlay layar penuh warna kuning-merah, bunyikan suara peluit sintetis (Web Audio API), dan tampilkan pesan palak parkir.
  6. **Pendaftaran / Login Publik:** Halaman `/login` (dan opsi `/register` jika diaktifkan admin) untuk masuk ke dashboard.

## 5. PANEL ADMIN CMS (`/admin`)
Lindungi dengan middleware `auth`. Buat layout dashboard admin yang rapi, responsif, dan mudah digunakan dengan menu:
1. **Dashboard Overview (`/admin/dashboard`):**
   - Statistik jumlah artikel, total views, dan indikator besar status mode website saat ini (misal: *"Status Saat Ini: MODE KOMBO TIGA DOSA (Pengunjung Sedang Disiksa)"*) dengan tombol *Quick Switch* untuk langsung mengubah ke **Mode Tobat (Normal)** dalam 1 klik.
2. **Pengaturan Jebakan & Landing Page (`/admin/settings`):**
   - Form terorganisir dengan tab (Alpine.js):
     - *Tab 1: Mode Utama & Audio* (Pilih mode global, toggle suara peluit/error).
     - *Tab 2: Gerbang Birokrasi* (Toggle aktif, edit judul, nomor antrean, estimasi tunggu, teks jalur orang dalam).
     - *Tab 3: Tuan Rumah Malas & CTA* (Edit hero title/subtitle, jumlah kabur tombol CTA, teks pasrah, dan kelola daftar status server palsu dengan fitur tambah/hapus item dinamis).
     - *Tab 4: Tukang Parkir (Exit Intent)* (Toggle aktif, edit headline, pesan palak, teks tombol bayar).
     - *Tab 5: Mode Normal / Tobat* (Edit hero title & subtitle saat mode normal diaktifkan).
3. **Manajemen Paket Harga (`/admin/pricing`):**
   - CRUD penuh untuk mengelola kartu paket harga absurd di landing page.
4. **Manajemen Artikel CMS (`/admin/posts`):**
   - CRUD penuh (Buat, Edit, Hapus, Publish/Draft) dengan upload gambar unggulan (disimpan langsung di folder `public/uploads/posts` tanpa perlu `php artisan storage:link` agar bebas masalah permission di VPS).
   - Berikan pesan *flash notification* bergaya satire saat admin menyimpan/menghapus artikel (misal: *"Artikel berhasil disimpan. Semoga ada yang baca."*).

## 6. ATURAN EKSEKUSI & PENGERJAAN BERTAHAP
Kerjakan proyek ini secara sistematis dan laporkan progres setelah setiap fase selesai:
- **Fase 1:** Setup konfigurasi SQLite, buat seluruh file migrasi, model (dengan casts JSON yang tepat), dan `DatabaseSeeder` (termasuk akun `cimet@mampir.my.id`). Jalankan `php artisan migrate:fresh --seed`.
- **Fase 2:** Bangun Backend Controllers & Routes untuk Halaman Publik (`HomeController`, `PostController`), Autentikasi (`AuthController`), dan Panel Admin (`DashboardController`, `SettingController`, `PostController`, `PricingController`).
- **Fase 3:** Bangun tampilan Frontend Publik (`welcome.blade.php` & `post-detail.blade.php`) lengkap dengan logika interaktif Alpine.js (tombol kabur, modal antrean, cek server acak, exit-intent tukang parkir, dan generator suara peluit Web Audio API).
- **Fase 4:** Bangun seluruh tampilan Panel Admin (`admin/layout.blade.php`, `dashboard`, `settings` bertab, `posts`, `pricing`) menggunakan Tailwind CSS CDN & Alpine.js, lalu lakukan verifikasi rute dan pastikan tidak ada error sintaks atau dependensi Node.js.