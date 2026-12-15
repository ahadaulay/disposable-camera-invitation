# Product Requirements Document (PRD): Web Dokumentasi Acara (Digital Disposable Camera)

**Nama Proyek (Sementara):** SnapMomen  
**Versi Dokumen:** 1.1  
**Stack Teknologi:** Laravel (LTS Terbaru), Livewire 3, MySQL, Tailwind CSS, Alpine.js  
**Target Platform:** Mobile-First Web App (Sisi Tamu) & Responsive Desktop Web (Sisi Admin & Klien)

---

## 1. Ringkasan Eksekutif & Tujuan

**SnapMomen** adalah platform web dokumentasi acara berbasis browser yang mengadopsi pengalaman *disposable camera* (kamera sekali pakai). Tamu undangan cukup memindai QR Code di lokasi acara—tanpa instal aplikasi dan tanpa login—untuk merekam video ucapan singkat bagi tuan rumah/pengantin serta mengabadikan momen dengan kuota jepretan terbatas (default 10 foto per perangkat).

### Masalah yang Diselesaikan
* **Friksi Tinggi:** Tamu enggan mengunduh aplikasi tambahan atau membuat akun hanya untuk berbagi foto acara.
* **Dokumentasi Tercecer:** Foto *candid* dari sudut pandang tamu sering hilang atau terkompresi di grup pesan instan.
* **Pengumpulan Ucapan:** Tuan rumah/pengantin kesulitan mengumpulkan video ucapan dan foto tamu dalam satu galeri terpusat secara *realtime*.

---

## 2. Peran Pengguna & Hak Akses

| Peran | Akses & Autentikasi | Tanggung Jawab & Hak Akses Utama |
| :--- | :--- | :--- |
| **Super Admin** | Login (Email & Password) | Membuat dan mengelola seluruh acara, mengatur kustomisasi acara (nama & foto pengantin, pilihan *theme*, kuota foto, fitur video ucapan), menghasilkan QR Code, membuat akun Klien, serta memantau dan mengunduh rekap seluruh acara. |
| **Klien (Pemilik Acara)** | Login (Akun diberikan oleh Admin) | Melihat dashboard khusus acara miliknya secara *realtime*, menonton semua video ucapan, melihat galeri foto tamu, menyembunyikan foto yang kurang pantas, dan mengunduh rekap media (satuan maupun ZIP). |
| **Tamu (Guest)** | Tanpa Login (Kunci Sesi Perangkat) | Scan QR Code, mengisi nama satu kali, merekam 1 video ucapan (jika diaktifkan), mengambil foto sesuai kuota acara, serta melihat dan mengunduh hasil jepretannya sendiri ke galeri HP. |

---

## 3. Alur Pengguna (User Flow)

### A. Alur Sisi Tamu (Mobile-First)
1. **Scan QR Code:** Tamu diarahkan ke URL unik acara (contoh: `domain.com/e/nikahan-budi-ani`).
2. **Deteksi Sesi Perangkat (Otomatis):** Sistem memeriksa token perangkat di browser (`localStorage` + `Cookie`).
   * *Jika sesi sudah terdaftar:* Langsung diarahkan ke tahap terakhir yang belum selesai (Video Ucapan, Kamera Foto, atau Galeri Pribadi).
   * *Jika tamu baru:* Muncul halaman sambutan acara yang menampilkan **Foto Pengantin/Tuan Rumah**, **Nama Pengantin/Acara**, pesan sambutan, dan formulir input **Nama Tamu** sesuai *theme* yang dipilih.
3. **Tahap 1 — Video Ucapan (Opsional sesuai pengaturan acara):**
   * Muncul panduan hangat: *"Halo [Nama Tamu], ayo buat ucapan singkat untuk [Nama Pengantin]!"*
   * Tamu menekan tombol **Mulai Rekam** (durasi maksimal misal 30 detik dengan *countdown* visual) lalu **Selesai**.
   * Tersedia *preview* video dengan tombol **Ulangi** atau **Kirim & Lanjut ke Kamera**.
4. **Tahap 2 — Kamera Disposable (Kuota Foto):**
   * Antarmuka kamera layar penuh dengan indikator sisa jepretan yang jelas (contoh: `Sisa 10 / 10 Foto`).
   * Tamu mengambil foto (kamera depan/belakang). Setiap jepretan langsung diunggah di latar belakang dengan indikator progres ringan.
   * Jika kuota habis (`0 / 10`), tombol *shutter* otomatis terkunci dan menampilkan pesan terima kasih dari pengantin.
5. **Tahap 3 — Galeri Pribadi & Unduh:**
   * Tamu dapat membuka tab **Hasil Fotoku** kapan saja untuk melihat dan mengunduh foto-foto yang sudah diambilnya sendiri ke galeri smartphone.

### B. Alur Sisi Admin & Klien
1. **Admin Membuat Acara:**
   * Mengisi **Nama Acara**, **Nama Pengantin / Tuan Rumah** (contoh: *Budi & Ani*), dan mengunggah **Foto Pengantin / Cover Acara**.
   * Memilih **Theme Tampilan** sesuai konsep acara.
   * Mengatur tanggal acara, slug URL, *toggle* **Aktifkan Video Ucapan di Awal**, batas **Maksimal Foto per Tamu** (default 10), dan pesan sambutan kustom.
2. **Generate Aset & Akun Klien:**
   * Sistem otomatis menghasilkan **QR Code siap cetak** (SVG/PNG) dan akun login Klien (email/username & password acak yang bisa disalin dalam 1 klik) untuk diberikan kepada pemilik acara.
3. **Monitoring Realtime:**
   * Saat acara berlangsung, video ucapan dan foto yang diunggah tamu langsung muncul di dashboard Admin dan Klien tanpa perlu *refresh* halaman.
4. **Rekap & Ekspor:**
   * Admin dan Klien dapat memfilter media (Video Ucapan vs Foto), mencari berdasarkan nama tamu, menyembunyikan konten yang tidak sesuai, dan mengunduh seluruh dokumentasi dalam format `.zip`.

---

## 4. Spesifikasi Fitur & Mekanisme Teknis

### A. Kunci Sesi Per Unit Smartphone (Tanpa Login)
Agar tamu tidak dapat mengisi nama berulang kali atau mereset kuota foto dengan me-*refresh* halaman:
* **Dual Persistence:** Saat tamu pertama kali memasukkan nama, server membuat `device_token` (UUID v4) di tabel `guest_sessions`, lalu menyimpannya di browser tamu melalui **HTTP Cookie jangka panjang** (30 hari) sekaligus **`localStorage`**.
* **Pemulihan State:** Ketika tamu menutup browser lalu memindai QR Code kembali, Livewire mencocokkan `device_token` + `event_id` ke database dan langsung mengembalikan tamu ke posisi terakhir (nama tersimpan, status video ucapan, dan sisa kuota foto).
* **Server-Side Quota Guard:** Batas maksimal foto (misal 10) divalidasi ketat di sisi server berdasarkan `guest_session_id` agar tidak bisa dimanipulasi dari sisi klien.

### B. Modul Kamera & Video di Browser (Alpine.js + Livewire)
* **Video Ucapan:** Menggunakan WebRTC (`navigator.mediaDevices.getUserMedia`) + `MediaRecorder API` (dukungan `video/mp4` untuk Safari iOS dan `video/webm` untuk Chrome Android) dengan batas durasi 30 detik.
* **Kamera Foto:** *Viewfinder* langsung di browser dengan tombol ganti kamera (depan/belakang) dan *shutter* bergaya kamera analog, dilengkapi *fallback* native camera (`<input type="file" capture>`) jika browser membatasi izin WebRTC.
* **Kompresi Client-Side:** Sebelum diunggah ke Livewire, foto otomatis di-resize melalui HTML5 Canvas (maksimal lebar `1920px`, kualitas JPEG `0.85`) agar unggahan tetap cepat di jaringan seluler gedung acara yang padat dan hemat ruang penyimpanan.

### C. Sistem Theme Dinamis & Kustomisasi Acara
* **Kustomisasi Pengantin/Acara:** Halaman sambutan tamu menampilkan foto pengantin (dengan *aspect ratio* rapi, misal lingkaran/arch/portrait), nama pengantin, dan tanggal acara.
* **Arsitektur Theme:** Menggunakan konfigurasi *theme* berbasis CSS Variables (`--bg-primary`, `--text-primary`, `--accent-color`, `--font-heading`, `--card-style`) yang diterapkan pada *wrapper* halaman tamu.
* **Pilihan Theme Bawaan:**
  1. **Classic Romantic:** Warm off-white, aksen *dusty rose* / *gold*, tipografi serif elegan (*Playfair Display*).
  2. **Garden Sage:** Latar krem lembut, aksen *sage green*, nuansa natural dan segar.
  3. **Modern Minimalist:** Monokrom bersih (putih, abu lembut, hitam pekat), tipografi *sans-serif* modern.
  4. **Cheerful Pastel:** Warna pastel ceria (*soft coral* / *peach*), cocok untuk ulang tahun, lamaran, atau acara santai.
  5. **Luxury Night:** Latar gelap elegan (*deep navy* / *charcoal*) dengan aksen *champagne gold* untuk resepsi malam hari.

### D. Pembaruan Realtime
* **Fase Awal (Pragmatis):** Menggunakan `wire:poll.5s` pada komponen Livewire galeri Klien/Admin agar foto dan video baru tampil otomatis tanpa memerlukan setup WebSocket server tambahan.
* **Skalabilitas:** Siap ditingkatkan ke **Laravel Reverb** jika di masa depan ditambahkan fitur *Live Photo Wall* untuk proyektor/videotron.

---

## 5. Rancangan Skema Database (MySQL)

| Tabel | Kolom Utama | Keterangan |
| :--- | :--- | :--- |
| **`users`** | `id`, `name`, `email`, `password`, `role` (`admin`, `client`), `timestamps` | Menyimpan akun Super Admin dan akun Klien yang di-generate per acara. |
| **`events`** | `id`, `client_id` (FK `users`), `name`, `couple_names`, `cover_photo_path`, `slug` (unique), `event_date`, `welcome_message`, `theme` (string, default `classic-romantic`), `enable_greeting_video` (boolean), `max_photos` (int, default 10), `is_active` (boolean), `timestamps` | Menyimpan seluruh konfigurasi acara, foto & nama pengantin, serta pilihan *theme*. |
| **`guest_sessions`** | `id`, `event_id` (FK `events`), `device_token` (UUID, indexed), `guest_name`, `has_recorded_video` (boolean), `photos_taken` (int, default 0), `user_agent`, `timestamps` | Mengunci sesi per perangkat smartphone untuk tiap acara (Unique index: `event_id` + `device_token`). |
| **`media_items`** | `id`, `event_id` (FK `events`), `guest_session_id` (FK `guest_sessions`), `type` (`video`, `photo`), `file_path`, `thumbnail_path`, `file_size`, `is_hidden` (boolean, default false), `timestamps` | Menyimpan file video ucapan dan foto tamu beserta status moderasinya. |

---

## 6. Panduan Desain UI/UX

### Sisi Tamu (Modern, Simple, Elegan & Ceria)
* **Halaman Sambutan:** Menampilkan foto pengantin sebagai fokus utama, nama pengantin, tanggal acara, dan satu kolom input nama dengan tombol aksi besar yang ramah ibu jari.
* **Antarmuka Kamera:** Layar penuh bebas gangguan (*distraction-free*), *badge* sisa kuota foto di atas, tombol ganti kamera, tombol *shutter* besar di bawah, serta *thumbnail* pintasan ke galeri pribadi.
* **Micro-interactions:** Efek kilatan (*flash*) singkat saat memotret dan animasi selebrasi halus saat video ucapan selesai dikirim.

### Sisi Admin & Klien (Rapi & Profesional)
* **Layout:** Sidebar navigasi bersih dengan latar abu-abu sangat terang (`#F8FAFC`) dan kartu konten putih ber-border halus (`#E2E8F0`).
* **Form Pembuatan Acara:** Dilengkapi *live preview* mini saat Admin mengunggah foto pengantin, mengetik nama pengantin, dan memilih *theme*.
* **Dashboard Rekap:**
  * **Kartu Statistik:** Total Tamu Aktif, Total Video Ucapan, Total Foto Terkumpul, Status Acara.
  * **Tab Terpisah:** *Video Ucapan* (grid video siap putar), *Galeri Foto* (grid dengan *lightbox* & nama tamu), dan *Daftar Tamu*.
  * **Aksi Cepat:** Salin Link Acara, Unduh QR Code, Salin Akun Klien, dan Unduh Semua Media (ZIP).

---

## 7. Kendala Teknis & Mitigasi (Edge Cases)

* **Kompatibilitas Kamera iOS Safari:** Aplikasi wajib berjalan di atas **HTTPS**. Atribut `playsinline` dan `muted` wajib diterapkan pada elemen `<video>` preview agar Safari iOS tidak memaksa pemutaran layar penuh saat merekam.
* **Koneksi Internet Tidak Stabil:** Gunakan indikator *uploading* yang jelas dan mekanisme *retry* otomatis. Kuota foto (`photos_taken`) hanya bertambah di database setelah file benar-benar tersimpan di server.
* **Ekspor ZIP Berskala Besar:** Gunakan *streaming ZIP* (`maennchen/zipstream-php`) atau Laravel Queue Job agar pengunduhan ratusan foto tidak menyebabkan *timeout* atau lonjakan RAM server.
* **Mode Incognito Browser:** Tampilkan catatan singkat di halaman awal tamu: *"Gunakan browser utama (Chrome/Safari) agar sesi & hasil fotomu tetap tersimpan."*

---

## 8. Roadmap Implementasi (5 Fase)

### Fase 1 — Fondasi, Panel Admin & Kustomisasi Acara
* Setup proyek Laravel (LTS terbaru), Livewire 3, Tailwind CSS, Alpine.js, dan database MySQL.
* Implementasi autentikasi Multi-Role (`admin` & `client`).
* CRUD Acara di panel Admin, termasuk input **Nama Pengantin**, upload & *crop/resize* **Foto Pengantin**, pengaturan *toggle* video ucapan, dan batas maksimal foto.
* Generator **QR Code** (`simplesoftwareio/simple-qrcode`) serta fitur *auto-generate* akun login Klien.

### Fase 2 — Pengalaman Tamu & Kunci Sesi Perangkat
* Implementasi mekanisme `device_token` (Cookie + `localStorage`) dan validasi kuota di sisi server.
* Halaman sambutan tamu (menampilkan foto & nama pengantin) serta form input nama satu kali.
* Pembangunan modul **Rekam Video Ucapan** (Alpine.js + MediaRecorder API) dengan *preview* dan opsi rekam ulang.
* Pembangunan modul **Kamera Disposable** dengan kompresi gambar *client-side* (HTML5 Canvas) serta halaman **Galeri Pribadi** tempat tamu bisa mengunduh fotonya sendiri.

### Fase 3 — Dashboard Rekap Realtime & Ekspor Media
* Halaman dashboard Admin (rekap seluruh acara) dan dashboard Klien (rekap khusus acaranya).
* Integrasi `wire:poll` untuk pembaruan foto dan video secara *realtime*.
* Fitur moderasi (sembunyikan/tampilkan foto), pencarian berdasarkan nama tamu, pemutar video ucapan, dan *bulk download* seluruh media dalam format `.zip`.

### Fase 4 — Pengujian Perangkat Nyata & Optimasi Performa
* Uji coba menyeluruh di perangkat nyata: iPhone (Safari iOS) dan Android (Chrome) pada jaringan seluler 4G.
* Verifikasi izin kamera/mikrofon, orientasi foto (EXIF rotation), ukuran file video, serta ketahanan kunci sesi saat browser ditutup dan dibuka kembali.
* Optimasi *lazy loading* gambar (*thumbnail* terpisah dari file asli) dan keamanan akses file.

### Fase 5 — Sistem Multi-Theme & Visual Polish
* Implementasi arsitektur *theme* dinamis berbasis CSS Variables & konfigurasi Blade/Tailwind.
* Pembuatan 5 pilihan *theme* siap pakai (*Classic Romantic*, *Garden Sage*, *Modern Minimalist*, *Cheerful Pastel*, *Luxury Night*) lengkap dengan tipografi, palet warna, dan elemen dekoratif halus.
* Penambahan pemilih *theme* beserta *live preview* di form pembuatan/edit acara pada panel Admin, serta penyempurnaan animasi *micro-interactions* di sisi tamu.