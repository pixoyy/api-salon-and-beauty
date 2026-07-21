# Analisis Menyeluruh Project Glamora

## Ringkasan

Glamora adalah aplikasi Flutter untuk salon dan beauty yang saat ini masih berperan sebagai client dengan penyimpanan data lokal. Aplikasi sudah memiliki alur bisnis yang cukup lengkap: login/register, melihat stylist dan layanan, memilih jadwal, membuat booking, melihat riwayat booking, mengubah profil, dan mengganti password.

Kesimpulan utama dari analisis ini:

- Aplikasi sudah memiliki domain bisnis yang jelas dan siap dipindahkan ke backend.
- Sumber data utama saat ini masih SQLite lokal lewat `sqflite`, dengan fallback ke dummy data di memory bila DB gagal diakses.
- Beberapa aturan bisnis penting sudah berada di layer domain, terutama untuk booking availability, pricing, dan validasi langkah booking.
- Arsitektur terbaik untuk pengembangan berikutnya adalah memisahkan backend Laravel menjadi API yang mengikuti domain sekarang, bukan mengubah alur UX besar-besaran di Flutter.

## Gambaran Arsitektur Saat Ini

Struktur proyek mengikuti pendekatan feature-first.

- `lib/app.dart` menangani bootstrap aplikasi dan pengecekan session.
- `lib/bootstrap/app_bootstrap.dart` menyediakan repository dan bloc global.
- `lib/core/` menyimpan helper lintas fitur seperti session, tema, database, dan utilitas gambar profil.
- `lib/features/` berisi implementasi per domain: auth, dashboard, booking, service, stylist, dan user.

Pola data yang dipakai sekarang adalah:

1. UI membaca state dari `Cubit` atau langsung dari repository.
2. Repository mencoba membaca SQLite.
3. Jika DB kosong atau gagal, repository fallback ke data dummy di memory.
4. Session login disimpan di `SharedPreferences` dan user aktif di-bootstrap saat app start.

## Flow Aplikasi Dari Ujung ke Ujung

### 1. Startup dan Session Bootstrap

Saat aplikasi dibuka, `main()` menjalankan `GlamoraApp`.

Di `lib/app.dart`, aplikasi memanggil `AuthSession.bootstrap()` sebelum menampilkan halaman utama. Proses ini:

- membaca `auth_active_user_id` dari `SharedPreferences`;
- mencari user tersebut di tabel `users`;
- jika ditemukan, user diset sebagai session aktif;
- jika tidak ditemukan, aplikasi kembali ke login.

Implikasinya:

- aplikasi bersifat semi offline-first;
- session login tidak bergantung langsung pada backend;
- selama ada data user lokal, aplikasi bisa tetap masuk ke mode logged-in.

### 2. Login dan Register

Alur login berada di `LoginPage` dan `AuthCubit`.

Validasi login yang terjadi sekarang:

- input tidak boleh kosong;
- password minimal 6 karakter;
- repository mengecek kombinasi email atau username + password;
- jika cocok, session disimpan ke `SharedPreferences` dan `AuthSession.currentUser` diisi.

Register juga masih lokal.

Aturan register:

- nama, email, nomor telepon, dan password wajib diisi;
- email dan phone harus unik;
- password minimal 6 karakter;
- data user baru disimpan ke tabel `users`.

Catatan penting:

- login/register belum memakai API eksternal;
- credential disimpan plain text di DB lokal, jadi saat pindah ke backend perlu diganti dengan mekanisme autentikasi yang lebih aman.

### 3. Dashboard

Dashboard sekarang lebih bersifat snapshot UI daripada data dinamis penuh.

`DashboardRepository` mengambil user aktif dari session dan menyusun snapshot yang berisi:

- greeting user;
- banner promo;
- booking terdekat;
- quick actions.

Saat ini sebagian kontennya masih hardcoded, jadi dashboard paling tepat diperlakukan sebagai halaman yang nanti mengambil agregasi data dari backend.

### 4. Stylist dan Service Catalog

Daftar stylist dan layanan sudah dipisahkan sebagai domain terpisah.

Repository yang ada sekarang:

- `StylistRepository`
- `ServiceRepository`

Keduanya:

- mencoba baca dari SQLite;
- jika tabel kosong, kembali ke dummy data;
- menyediakan get all, get by id, dan search.

Data yang disimpan untuk stylist cukup kaya:

- nama;
- spesialisasi;
- rating;
- review count;
- pengalaman;
- foto/avatar;
- skill list;
- review list;
- bio.

Data service juga jelas:

- nama;
- kategori;
- deskripsi;
- durasi dalam menit;
- harga;
- flag populer.

Artinya backend API nanti harus menjaga field-field ini tetap tersedia karena UI sudah mengandalkan informasi tersebut untuk detail dan pencarian.

### 5. Booking Flow

Ini adalah domain paling kompleks di project.

Booking dipecah menjadi beberapa langkah:

- pilih stylist;
- pilih satu atau lebih layanan;
- pilih tanggal;
- pilih jam;
- review checkout;
- simpan booking.

State booking dikelola di `BookingCubit`.

Yang penting dari logika sekarang:

- styling pilihan tersimpan sebagai state sementara di cubit;
- saat layanan berubah, durasi total dihitung ulang dan slot tersedia diperbarui;
- saat stylist atau tanggal berubah, selected time bisa direset jika tidak valid lagi;
- confirm booking hanya bisa berjalan jika semua field wajib sudah ada.

### 6. Validasi Jadwal dan Ketersediaan

Logika availability ada di `BookingAvailabilityService`.

Aturan utamanya:

- jam operasional: 08:00 sampai 20:00;
- slot default per jam;
- durasi booking dihitung dari total durasi semua layanan;
- booking tidak boleh overlap dengan booking lain milik stylist yang sama;
- booking cancelled diabaikan dari konflik;
- jam 20:00 hanya aman untuk layanan berdurasi maksimal 60 menit.

Ini adalah salah satu bagian terpenting untuk backend nanti, karena validasi slot tidak boleh hanya dilakukan di Flutter. Server harus menjadi sumber kebenaran terakhir.

### 7. Pricing dan Discount

Perhitungan harga ada di `BookingPricingService`.

Aturan pricing saat ini:

- subtotal diambil dari total harga layanan yang dipilih;
- sistem memilih discount aktif dengan `minSpend` tertinggi yang masih <= subtotal;
- diskon dihitung berdasarkan persentase, lalu dibatasi oleh `maxAmount`;
- jika tidak ada diskon yang cocok, total sama dengan subtotal.

`PaymentModel` menyimpan:

- subtotal;
- persentase diskon;
- nominal diskon;
- total akhir.

Ini berarti backend sebaiknya juga menghitung pricing sendiri agar tidak bisa dimanipulasi dari client.

### 8. Riwayat Booking

`BookingRepository` menyimpan dan membaca booking berdasarkan `customerId` aktif.

Fitur yang sudah ada:

- list booking berdasarkan customer;
- detail booking;
- update booking;
- hapus booking;
- pencarian booking berdasarkan stylist atau tanggal;
- filter status booking.

Status booking yang dipakai sekarang:

- upcoming;
- on going;
- completed;
- cancelled.

### 9. Profil dan Keamanan Akun

Menu akun berada di `UserMenuPage`.

Fitur profil:

- melihat data user aktif;
- edit nama, email, nomor telepon, dan foto profil;
- foto dapat diunggah via file picker lalu disimpan sebagai string `base64:` pada `imageUrl`.

Fitur password:

- user bisa mengganti password;
- validasi password lama dilakukan di repository;
- bila sukses, session dan DB ikut diperbarui.

Logout membersihkan session lokal dan kembali ke login.

## Logic Bisnis Yang Sudah Tertanam

Beberapa aturan bisnis utama sudah terlihat jelas di project ini:

- user aktif adalah sumber konteks untuk booking, dashboard, dan profil;
- booking hanya boleh dibuat jika stylist, layanan, tanggal, dan jam lengkap;
- durasi booking bergantung pada layanan yang dipilih;
- slot booking harus tidak bentrok dengan booking lain;
- diskon dipilih otomatis berdasarkan subtotal dan ambang minimum spend;
- data katalog harus memuat field yang kaya agar detail page tetap informatif.

## Pola Ketergantungan Data

Saat ini ketergantungan data utama adalah:

- session user aktif;
- user profile;
- stylist list dan detail;
- service list dan detail;
- discount rules;
- booking list dan availability.

Hubungan domainnya kira-kira seperti ini:

```mermaid
flowchart TD
  A[Auth Session] --> B[Dashboard]
  A --> C[Booking]
  A --> D[User Profile]
  E[Stylists] --> C
  F[Services] --> C
  G[Discounts] --> C
  C --> H[Booking History]
  C --> I[Booking Detail]
```

## Kekuatan Project Saat Ini

- Struktur fitur sudah terpisah dengan cukup rapi.
- Booking logic sudah memiliki aturan availability dan pricing.
- Model data sudah cukup matang untuk dipetakan ke backend.
- Alur UI sudah mendukung use case utama salon booking.

## Kelemahan Untuk Dihubungkan Ke API

- Sumber data masih campuran SQLite lokal dan dummy memory.
- Password masih tersimpan lokal, belum ada autentikasi token.
- Dashboard masih banyak konten statis.
- Belum ada layer network client, DTO, atau error handling API.
- Booking dan session masih bergantung pada `AuthSession` lokal.

## Rekomendasi Arsitektur Target

Untuk pengembangan berikutnya, arah yang paling aman adalah:

- Flutter tetap menjadi presentation layer.
- State management tetap bisa memakai BLoC/Cubit.
- Repository berubah menjadi abstraksi yang memanggil API Laravel.
- SQLite lokal tetap bisa dipakai sebagai cache atau offline fallback, tetapi bukan sumber kebenaran utama.
- Business rules kritis seperti availability, pricing, dan status booking divalidasi juga di backend.

Susunan yang disarankan:

- `presentation` untuk UI;
- `bloc` atau `cubit` untuk state;
- `data` untuk repository, DTO, remote datasource, local datasource;
- `domain` untuk aturan bisnis murni yang tidak tergantung framework.

## Kesimpulan

Project ini sudah lebih dari sekadar prototype UI. Ia sudah memiliki domain booking salon yang konkret, dengan validasi jadwal, pricing, profil user, dan katalog layanan yang cukup lengkap. Karena itu, backend Laravel sebaiknya dibangun mengikuti domain yang sudah ada, bukan memaksa model baru yang berbeda jauh.

Langkah berikutnya yang paling masuk akal adalah membuat API untuk auth, profil, katalog stylist/service, discount, booking, dan dashboard agregasi, lalu mengganti repository Flutter agar membaca data dari API tersebut.
