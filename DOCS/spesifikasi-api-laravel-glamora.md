# Spesifikasi API Laravel untuk Glamora

## Tujuan API

API ini dibutuhkan untuk menggantikan sumber data lokal Flutter dan menjadi sumber kebenaran utama untuk:

- autentikasi dan sesi user;
- data profil pelanggan;
- katalog stylist dan layanan;
- diskon/promo aktif;
- booking, availability, dan riwayat booking;
- dashboard snapshot.

Prinsip utamanya:

- backend menjadi sumber data utama;
- aturan bisnis kritis divalidasi di server;
- Flutter tetap menangani UI, state, dan caching ringan;
- response harus stabil agar repository Flutter bisa dipindahkan tanpa banyak ubahan UI.

## Modul API Yang Perlu Dibangun

### 1. Auth

Fungsi:

- register user baru;
- login;
- logout;
- refresh token bila diperlukan;
- ambil profil user aktif.

Endpoint yang disarankan:

| Method | Endpoint | Fungsi |
|---|---|---|
| POST | `/api/auth/register` | daftar user baru |
| POST | `/api/auth/login` | login dan dapatkan token |
| POST | `/api/auth/logout` | logout dan hapus token |
| GET | `/api/auth/me` | ambil data user aktif |
| POST | `/api/auth/refresh` | refresh token |

Field minimum register:

- name;
- email;
- phone;
- password;
- password_confirmation.

Field minimum login:

- identifier;
- password.

Catatan:

- identifier bisa email atau username jika memang ingin mempertahankan fleksibilitas login yang ada sekarang.
- password harus di-hash di server.

### 2. Users / Profile

Fungsi:

- melihat profil;
- update profil;
- update avatar;
- change password.

Endpoint yang disarankan:

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/user/profile` | detail profil user aktif |
| PUT | `/api/user/profile` | update nama, email, phone, avatar |
| POST | `/api/user/change-password` | ubah password |

Field profil yang perlu dipertahankan:

- id;
- name;
- email;
- phone;
- image_url.

Avatar sebaiknya tidak disimpan sebagai base64 di API produksi. Lebih baik:

- upload file ke storage Laravel;
- simpan URL hasil upload di database;
- Flutter hanya menyimpan URL.

### 3. Stylists

Fungsi:

- list stylist;
- detail stylist;
- search/filter stylist;
- data review dan rating.

Endpoint yang disarankan:

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/stylists` | daftar stylist |
| GET | `/api/stylists/{id}` | detail stylist |
| GET | `/api/stylists/search?q=` | pencarian stylist |

Field response yang disarankan:

- id;
- name;
- specialization;
- rating;
- review_count;
- experience_years;
- photo_url;
- skills;
- reviews;
- bio.

Jika review akan dikelola terpisah, lebih baik endpoint detail stylist juga membawa summary review dan pagination review.

### 4. Services

Fungsi:

- list service;
- detail service;
- search service;
- data durasi dan harga.

Endpoint yang disarankan:

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/services` | daftar layanan |
| GET | `/api/services/{id}` | detail layanan |
| GET | `/api/services/search?q=` | pencarian layanan |

Field response yang disarankan:

- id;
- name;
- category;
- description;
- duration_minutes;
- price;
- is_popular.

### 5. Discounts / Promo

Fungsi:

- daftar promo aktif;
- promo yang valid berdasarkan tanggal dan minimum spend;
- kalkulasi diskon untuk checkout.

Endpoint yang disarankan:

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/discounts/active` | promo aktif |
| GET | `/api/discounts` | semua promo untuk admin/internal |
| POST | `/api/discounts/validate` | validasi diskon untuk subtotal tertentu |

Field response yang disarankan:

- code;
- title;
- percent;
- max_amount;
- min_spend;
- start_date;
- end_date;
- is_active.

Untuk UI checkout, cukup kirim promo yang dapat dipakai dan biarkan backend menghitung total akhir.

### 6. Bookings

Ini modul inti paling penting.

Fungsi:

- buat booking;
- lihat booking milik user;
- detail booking;
- update booking;
- cancel booking;
- cek availability slot;
- ambil slot tersedia per stylist dan tanggal.

Endpoint yang disarankan:

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/bookings` | daftar booking milik user |
| GET | `/api/bookings/{id}` | detail booking |
| POST | `/api/bookings` | buat booking baru |
| PUT | `/api/bookings/{id}` | update booking |
| PATCH | `/api/bookings/{id}/cancel` | batalkan booking |
| GET | `/api/bookings/available-slots` | slot tersedia |
| GET | `/api/bookings/check-availability` | validasi slot tertentu |

Payload create booking yang disarankan:

```json
{
  "stylist_id": "sty-001",
  "service_ids": ["svc-001", "svc-002"],
  "booking_date": "2026-07-20",
  "booking_time": "10:00",
  "notes": "ingin hasil natural",
  "discount_code": "PROMO20"
}
```

Response create booking sebaiknya mengembalikan:

- booking id;
- booking code;
- status;
- booking date and time;
- stylist summary;
- service summary;
- subtotal;
- discount amount;
- total;
- payment summary;
- timestamp.

### 7. Dashboard

Fungsi:

- greeting user;
- promo banner;
- next booking summary;
- quick actions;
- highlights untuk stylist atau layanan populer.

Endpoint yang disarankan:

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/dashboard` | snapshot dashboard user |

Response dashboard sebaiknya berisi data agregasi agar Flutter tidak perlu memanggil banyak endpoint sekaligus.

Contoh isi:

- user greeting;
- active promo banner;
- next booking;
- quick actions;
- recommended stylists;
- popular services.

## Aturan Bisnis Yang Harus Dipindahkan Ke Server

Aturan berikut tidak boleh hanya ada di Flutter:

- booking hanya valid jika stylist, service, date, dan time lengkap;
- durasi booking dihitung dari total durasi service;
- slot booking tidak boleh overlap dengan booking lain pada stylist yang sama;
- booking cancelled tidak ikut konflik availability;
- jam operasional dibatasi, minimal 08:00 dan maksimal 20:00 sesuai aturan sekarang;
- diskon dipilih otomatis berdasarkan subtotal dan minimum spend;
- total akhir dihitung di server, bukan dari client.

## Rancangan Database Laravel Yang Disarankan

### Tabel inti

- `users`
- `stylists`
- `services`
- `discounts`
- `bookings`
- `booking_items`
- `booking_status_histories` atau minimal kolom status history bila dibutuhkan
- `reviews` bila review ingin dipisahkan dari stylist JSON
- `password_reset_tokens` bila ingin mendukung reset password
- tabel token sesuai mekanisme auth yang dipakai

### Relasi utama

- `users` has many `bookings`
- `stylists` has many `bookings`
- `bookings` has many `booking_items`
- `services` belongs to many `bookings` via pivot jika ingin lebih normal
- `stylists` has many `reviews`
- `discounts` bisa global dan dipakai di checkout

### Saran normalisasi booking

Karena Flutter sekarang mengirim beberapa service dalam satu booking, struktur backend yang aman adalah:

- tabel `bookings` untuk header booking;
- tabel `booking_items` untuk daftar service yang dipilih;
- subtotal, discount, total disimpan di booking header sebagai snapshot transaksi.

Ini lebih baik daripada hanya menyimpan `service_ids` JSON, karena:

- lebih mudah query laporan;
- lebih mudah validasi pricing;
- lebih rapi untuk future growth.

## Format Response Yang Disarankan

Pakai format response konsisten, misalnya:

```json
{
  "success": true,
  "message": "Booking berhasil dibuat",
  "data": {
    "id": "bk-1001",
    "code": "BK-202607-001",
    "status": "upcoming"
  }
}
```

Jika gagal:

```json
{
  "success": false,
  "message": "Slot ini sudah terisi oleh booking lain",
  "errors": {
    "booking_time": ["Slot tidak tersedia"]
  }
}
```

Satu format yang konsisten akan sangat membantu Flutter untuk mapping state loading, success, dan error.

## Autentikasi Yang Direkomendasikan

Untuk Flutter + Laravel, pilihan paling masuk akal adalah:

- Laravel Sanctum untuk token auth;
- access token untuk mobile app;
- endpoint `me` untuk bootstrap user aktif;
- logout untuk revoke token.

Jika nanti butuh multi-device dan refresh token yang lebih formal, struktur bisa dinaikkan ke JWT atau kombinasi token table sendiri. Namun untuk kebutuhan project ini, Sanctum sudah cukup.

## Urutan Implementasi Yang Paling Aman

### Phase 1

- auth register/login/me/logout;
- katalog stylists dan services;
- user profile basic.

### Phase 2

- discounts;
- booking create dan list;
- availability slot check;
- booking detail dan cancel.

### Phase 3

- dashboard snapshot;
- upload avatar ke storage;
- search endpoint;
- review model yang terpisah bila diperlukan.

### Phase 4

- migrasi repository Flutter ke API client;
- tambahkan caching lokal bila dibutuhkan;
- matikan fallback dummy secara bertahap.

## Dampak Ke Flutter Saat Integrasi

Di sisi Flutter, perubahan yang paling penting adalah:

- repository lokal diganti menjadi remote datasource;
- `AuthSession` tidak lagi menyimpan user dummy, tetapi token dan profil hasil API;
- booking availability dan pricing tetap boleh dipreview di client, tetapi validasi final harus dari API;
- model response API perlu konsisten dengan model yang sekarang agar UI tidak banyak berubah.

## Prioritas Endpoint Paling Dulu Dibuat

Jika backend baru akan dimulai dari nol, urutan prioritas paling efisien adalah:

1. Auth.
2. Profile.
3. Stylist list/detail.
4. Service list/detail.
5. Booking create/list/detail/cancel.
6. Availability check.
7. Discounts.
8. Dashboard snapshot.

## Kesimpulan

API Laravel untuk Glamora sebaiknya dibangun sebagai domain API lengkap, bukan sekadar CRUD biasa. Fokus utamanya adalah booking salon yang aman secara jadwal, pricing yang konsisten, katalog yang kaya data, dan session auth yang siap untuk mobile app.

Jika API ini mengikuti struktur yang ada sekarang, migrasi Flutter akan jauh lebih ringan karena UI dan state flow sudah cocok dengan domain bisnis yang perlu dipertahankan.
