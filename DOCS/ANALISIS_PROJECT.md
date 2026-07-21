# Analisis Proyek Glamora Salon & Beauty

> **Nama Aplikasi:** Glamora Salon & Beauty  
> **Nama Project Flutter:** `salon_and_beauty`  
> **Versi:** 1.0.0+1  
> **SDK:** Dart ^3.9.2  
> **State Management:** flutter_bloc ^9.1.1  
> **UI Framework:** Flutter Material 3  
> **Bahasa UI:** Bahasa Indonesia  
> **Platform:** Android, iOS, Web, Linux, macOS, Windows  
> **Demo Credentials:** `user@gmail.com` / `test123`

---

## Daftar Isi

1. [Struktur Folder Lengkap](#1-struktur-folder-lengkap)
2. [Struktur Per Modul](#2-struktur-per-modul)
   - [lib/core (Shared Layer)](#21-libcore)
   - [lib/features/auth (Autentikasi)](#22-libfeaturesauth)
   - [lib/features/booking (Booking/Pemesanan)](#23-libfeaturesbooking)
   - [lib/features/dashboard (Beranda)](#24-libfeaturesdashboard)
   - [lib/features/service (Layanan)](#25-libfeaturesservice)
   - [lib/features/shell (Navigasi)](#26-libfeaturesshell)
   - [lib/features/stylist (Stylist)](#27-libfeaturesstylist)
   - [lib/features/user (Akun)](#28-libfeaturesuser)
3. [Alur Aplikasi](#3-alur-aplikasi)
4. [Arsitektur & Pola Desain](#4-arsitektur--pola-desain)
5. [Daftar File & Fungsinya](#5-daftar-file--fungsinya)

---

## 1. Struktur Folder Lengkap

```
Mobile-Salon-And-Beauty/
│
├── .dart_tool/                          # Cache Dart tooling
├── .git/                                # Version control
├── .vscode/
│   └── launch.json                      # Konfigurasi debug Flutter
├── android/                             # Project Android native
│   ├── build.gradle.kts
│   ├── settings.gradle.kts
│   ├── gradle.properties
│   ├── local.properties
│   ├── app/build.gradle.kts
│   ├── app/src/debug/AndroidManifest.xml
│   ├── app/src/profile/AndroidManifest.xml
│   └── gradle/wrapper/gradle-wrapper.properties
├── build/                               # Artifak build
├── ios/                                 # Project iOS native
│   └── Runner.xcworkspace/
├── lib/                                 # *** SUMBER KODE UTAMA ***
│   ├── main.dart                        # Entry point aplikasi
│   ├── app.dart                         # Root widget + bootstrap
│   ├── bootstrap/
│   │   └── app_bootstrap.dart           # DI providers (Repository + Bloc)
│   ├── core/                            # Shared cross-cutting code
│   │   ├── data/
│   │   │   ├── database_helper.dart     # SQLite database singleton
│   │   │   ├── seeder.dart              # Seeder data dummy ke SQLite
│   │   │   ├── dummy_discounts.dart     # Data dummy diskon/promo
│   │   │   └── discount_repository.dart # Repository diskon (SQLite + fallback)
│   │   ├── models/
│   │   │   └── discount.dart            # Entity model diskon
│   │   ├── session/
│   │   │   └── auth_session.dart        # Manajemen session (SharedPreferences + SQLite)
│   │   ├── theme/
│   │   │   ├── app_colors.dart          # Palet warna brand
│   │   │   └── app_theme.dart           # Tema Material 3
│   │   └── utils/
│   │       └── profile_image.dart       # Helper untuk load gambar profile
│   └── features/                        # *** MODUL FITUR ***
│       ├── auth/
│       │   ├── bloc/
│       │   │   ├── auth_cubit.dart       # State management login
│       │   │   └── register_cubit.dart   # State management registrasi
│       │   ├── data/
│       │   │   ├── auth_repository.dart  # Repository autentikasi
│       │   │   └── register_result.dart  # Value object hasil registrasi
│       │   └── presentation/
│       │       ├── login_page.dart       # Halaman login
│       │       └── register_page.dart    # Halaman registrasi
│       ├── booking/
│       │   ├── bloc/
│       │   │   └── booking_cubit.dart    # State machine booking
│       │   ├── data/
│       │   │   ├── booking_model.dart    # Entity booking + BookingStatus enum
│       │   │   ├── booking_repository.dart # CRUD booking + availability
│       │   │   ├── dummy_bookings.dart   # Data dummy booking
│       │   │   └── payment_model.dart    # Model perhitungan pembayaran
│       │   ├── domain/
│       │   │   ├── booking_availability_service.dart # Cek ketersediaan slot
│       │   │   ├── booking_pricing_service.dart      # Kalkulasi harga + diskon
│       │   │   └── booking_rules_service.dart        # Validasi booking
│       │   └── presentation/
│       │       ├── booking_schedule_page.dart  # Wizard booking 4 langkah
│       │       ├── checkout_page.dart          # Halaman checkout/pembayaran
│       │       ├── booking_menu_page.dart      # Daftar booking dengan filter
│       │       ├── booking_detail_page.dart    # Detail booking + cancel
│       │       ├── booking_preview_card.dart   # Kartu preview booking
│       │       └── history_page.dart           # Riwayat booking
│       ├── dashboard/
│       │   ├── bloc/
│       │   │   └── dashboard_cubit.dart # State management dashboard
│       │   ├── data/
│       │   │   └── dashboard_repository.dart # Data snapshot dashboard
│       │   └── presentation/
│       │       └── dashboard_page.dart   # Halaman beranda
│       ├── service/
│       │   ├── bloc/
│       │   │   └── service_cubit.dart    # State management layanan
│       │   ├── data/
│       │   │   ├── service_model.dart    # Entity layanan
│       │   │   ├── service_repository.dart # Repository layanan
│       │   │   └── dummy_services.dart   # Data dummy layanan
│       │   └── presentation/
│       │       ├── service_list_page.dart    # Daftar + cari + filter layanan
│       │       └── service_detail_page.dart  # Detail layanan
│       ├── shell/
│       │   └── presentation/
│       │       └── app_shell.dart        # Navigasi bottom 5 tab
│       ├── stylist/
│       │   ├── bloc/
│       │   │   └── stylist_cubit.dart    # State management stylist
│       │   ├── data/
│       │   │   ├── stylist_model.dart    # Entity stylist + review
│       │   │   ├── stylist_repository.dart # Repository stylist
│       │   │   └── dummy_stylists.dart   # Data dummy stylist
│       │   └── presentation/
│       │       ├── stylist_list_page.dart    # Daftar + cari stylist
│       │       └── stylist_detail_page.dart  # Detail profil stylist
│       └── user/
│           ├── bloc/
│           │   └── user_cubit.dart       # State management akun
│           ├── data/
│           │   ├── user_model.dart       # Entity user
│           │   ├── user_repository.dart  # Repository user
│           │   └── dummy_user.dart       # Data dummy user
│           └── presentation/
│               ├── user_menu_page.dart       # Halaman utama akun
│               ├── user_header.dart          # Widget header profil
│               ├── edit_profile_page.dart    # Edit profil
│               ├── change_password_page.dart # Ganti password
│               └── faq_page.dart             # FAQ + kontak
├── linux/                               # Project Linux native
├── macos/                               # Project macOS native
├── test/                                # *** TES ***
│   ├── widget_test.dart
│   ├── service_list_widget_test.dart
│   ├── stylist_widget_test.dart
│   └── features/booking/
│       ├── booking_flow_integration_test.dart
│       ├── booking_pricing_service_test.dart
│       ├── booking_repository_test.dart
│       ├── booking_schedule_widget_test.dart
│       ├── checkout_widget_test.dart
│       ├── history_page_widget_test.dart
│       └── history_widget_test.dart
├── web/                                 # Project Web
│   ├── index.html
│   ├── manifest.json
│   ├── favicon.png
│   └── icons/
├── windows/                             # Project Windows native
│
├── pubspec.yaml                         # Dependencies & metadata
├── pubspec.lock                         # Lock version dependencies
├── analysis_options.yaml                # Konfigurasi lint
├── analysis_results.txt                 # Hasil static analysis
├── .gitignore
├── .metadata
└── README.md
```

---

## 2. Struktur Per Modul

### 2.1 `lib/core/`

**Tujuan:** Lapisan shared/cross-cutting yang digunakan oleh seluruh fitur.

#### `lib/core/data/`

| File | Fungsi |
|---|---|
| `database_helper.dart` | Singleton SQLite database manager. Membuat dan mengelola 5 tabel: `users`, `stylists`, `services`, `discounts`, `bookings`. Mendukung migrasi versi (v1→v2→v3) dengan `_ensureColumn()`. Menyediakan override `testDatabasePath` untuk testing. |
| `seeder.dart` | Seeder yang menjalankan batch insert data dummy ke SQLite saat database pertama kali dibuat. Mengecek apakah tabel kosong (`COUNT(*)`) sebelum insert. Data bersumber dari: `DummyUser.data`, `DummyStylists.data`, `DummyServices.data`, `DummyDiscounts.data`, `DummyBookings.upcoming` + `DummyBookings.history`. |
| `dummy_discounts.dart` | 6 data promo diskon hardcoded: `WEDDING50` (50%, max Rp200k, min Rp600k), `SAVE20K` (20%, max Rp50k, min Rp100k), `SPEND150` (30%, max Rp75k, min Rp150k), `BEAUTYDEAL` (15%, max Rp30k, min Rp90k), `BIGSAVE35` (35%, max Rp85k, min Rp200k), `LUXE50` (50%, max Rp200k, min Rp500k). Masing-masing dengan `startDate` dan `endDate` di tahun 2026. |
| `discount_repository.dart` | Singleton repository diskon. `getAllDiscounts()`: query dari SQLite, fallback ke `DummyDiscounts.data` (cache). |

#### `lib/core/models/`

| File | Fungsi |
|---|---|
| `discount.dart` | Entity `Discount` dengan fields: `code`, `title`, `percent`, `maxAmount`, `minSpend`, `startDate`, `endDate`. Memiliki `toMap()`/`fromMap()` untuk serialisasi SQLite. |

#### `lib/core/session/`

| File | Fungsi |
|---|---|
| `auth_session.dart` | Singleton manager session user. Menyimpan `currentUser` (static). `bootstrap()`: dipanggil saat startup, membaca `SharedPreferences` → query SQLite `users` tabel → restore session. `persistLogin()`: simpan user.id ke SharedPreferences + set `currentUser`. `clearPersistentSession()`: hapus dari SharedPreferences + null-kan `currentUser`. `logout()`: gabungan clear + async clear. Getter: `activeUser` (fallback ke `DummyUser.activeCustomer`), `activeCustomerId`, `isLoggedIn`. |

#### `lib/core/theme/`

| File | Fungsi |
|---|---|
| `app_colors.dart` | Palet warna brand: `background` (#FFFAFB), `surface` (white), `primary` (#9B4D6B - mauve), `primaryDark` (#7A3953), `secondary` (#D8B2C7), `accent` (#F3D7C8), `text` (#2C1E26), `mutedText` (#806B75), `border` (#E9DADC), `success` (#4BAA74), `warning` (#E8A94D), `error` (#E36C6C). |
| `app_theme.dart` | Membangun `ThemeData` Material 3 dari `ColorScheme.fromSeed(seedColor: AppColors.primary)`. Kustomisasi: `textTheme` (weight & letter spacing), `appBarTheme` (transparan, tanpa elevation), `cardTheme` (radius 24px, border, tanpa elevation), `inputDecorationTheme` (filled, radius 16px), `elevatedButtonTheme` (tinggi 54px, radius 18px, primary background), `navigationBarTheme` (indicator secondary 30% opacity), `snackBarTheme` (floating, primaryDark background, radius 14px). |

#### `lib/core/utils/`

| File | Fungsi |
|---|---|
| `profile_image.dart` | Fungsi `profileImageProvider(String? value)`: mengembalikan `ImageProvider` dari string. Mendukung format `base64:...` (decode ke MemoryImage) atau URL biasa (NetworkImage). Mengembalikan `null` jika string kosong/tidak valid. |

### 2.2 `lib/bootstrap/`

| File | Fungsi |
|---|---|
| `app_bootstrap.dart` | Root dependency injection. `AppBootstrap` adalah `StatelessWidget` yang membungkus child dengan: `MultiRepositoryProvider` (StylistRepository, ServiceRepository, BookingRepository) dan `MultiBlocProvider` (BookingCubit dengan dependensi BookingRepository + ServiceRepository). |

### 2.3 `lib/features/auth/`

**Tujuan:** Modul autentikasi (login & registrasi).

#### `bloc/`

| File | Fungsi |
|---|---|
| `auth_cubit.dart` | `AuthCubit` extends `Cubit<AuthState>`. State: `AuthStatus` enum (initial, loading, authenticated, failure) + `errorMessage` + `currentUser`. Method: `submitLogin()` → validasi via `AuthRepository.validateLogin()` (async), simpan ke `AuthSession.currentUser`, emit authenticated/failure. `logout()` → panggil `AuthSession.logout()`, reset state ke initial. |
| `register_cubit.dart` | `RegisterCubit` extends `Cubit<RegisterState>`. State: `RegisterStatus` (initial, loading, success, failure) + `errorMessage`. Method: `submitRegister()` → validasi via `AuthRepository.register()` (async), emit success/failure. |

#### `data/`

| File | Fungsi |
|---|---|
| `auth_repository.dart` | Singleton repository autentikasi. Method: `validateLogin(identifier, password)` → query SQLite `users` tabel dulu, fallback ke in-memory list. `register(name, email, password, phone)` → validasi duplicate email/phone, insert ke SQLite + in-memory. `updateCurrentUser(user)` → update SQLite + session. `changePassword(oldPassword, newPassword)` → validasi dari DB, update SQLite + session. Getter `demoCredentialHint` → "Demo: user@gmail.com / test123". |
| `register_result.dart` | Value object `RegisterResult`: `success` (bool) + `message` (String?). Factory `RegisterResult.success()` dan `RegisterResult.failure(message)`. |

#### `presentation/`

| File | Fungsi |
|---|---|
| `login_page.dart` | Halaman login dengan: gradient background (accent ke putih), brand header (icon spa + "Glamora" + tagline "Beauty & Elegance"), form input (email/username + password dengan visibility toggle), validasi (email/username tidak boleh kosong, password min 6 karakter ), tombol "Masuk" (loading state), link "Belum punya akun? Daftar di sini" → RegisterPage, snackbar error, teks hint kredensial demo. |
| `register_page.dart` | Halaman registrasi dengan: header back button + "Daftar Akun", form (nama, email, phone, password, confirm password), validasi (email format regex, 10-15 digit phone, password min 6 + uppercase + digit, password match), tombol "Daftar", snackbar error/success. |

### 2.4 `lib/features/booking/`

**Tujuan:** Modul terbesar & paling kompleks. Mengelola seluruh alur pemesanan layanan.

#### `bloc/`

| File | Fungsi |
|---|---|
| `booking_cubit.dart` | State machine booking paling kompleks (424 baris). **States:** `BookingInitial`, `BookingLoading`, `BookingScheduleState` (menyimpan `selectedStylistId`, `selectedServiceIds`, `selectedDate`, `selectedTime`, `notes`, `availableSlots` + computed `canProceedToCheckout`), `AvailableSlotsLoaded`, `BookingSuccess` (berisi `BookingModel` + `PaymentModel` + `Discount?`), `BookingCheckoutSnapshot` (untuk preview checkout), `BookingError`. **Methods:** `selectStylist()` → update state, reload slots jika date sudah dipilih. `selectServices()` → update serviceIds, trigger reload slots di background. `selectDate()` → reset time & slots. `selectDateTime()` → validasi format + cek availability, emit error jika tidak tersedia. `updateNotes()` → simpan catatan. `loadAvailableSlots()` → fetch dari repository, emit `AvailableSlotsLoaded`. `confirmBooking()` → validasi via `BookingRulesService`, hitung pricing via `BookingPricingService`, create booking via repository, emit `BookingSuccess` + reset state. `clearBooking()` → reset state ke initial. `buildCheckoutSnapshot()` → resolve services + hitung pricing, return `BookingCheckoutSnapshot`. |

#### `data/`

| File | Fungsi |
|---|---|
| `booking_model.dart` | Entity `BookingModel` (232 baris). Fields: `id`, `customerId`, `stylistId`, `serviceIds` (List<String>), `bookingDate`, `bookingTime`, `notes?`, `subtotal`, `discount`, `totalPrice`, `status` (BookingStatus enum), `createdAt`. `BookingStatus` enum: `upcoming`, `onGoing`, `completed`, `cancelled` + extension `BookingStatusX` untuk serialisasi. Computed: `bookingCode` (format "BK-YYYYMM-NNN"), `bookingDateTime` (merge date + time). Memiliki `copyWith()`, `toJson()`, `fromJson()`, helper `_bookingCodeSuffix()`. Constructor menggunakan `assert` untuk validasi parameter. |
| `booking_repository.dart` | Singleton repository booking (442 baris). In-memory list `_bookings` diisi dari `DummyBookings`. **CRUD:** `getAllBookings()` → query SQLite → sort descending by datetime. `getBookingById()` → query SQLite fallback ke memory. `createBooking()` → cek availability via `BookingAvailabilityService`, insert ke SQLite fallback ke memory. `updateBooking()` → cek availability dengan `excludedBookingId`, update SQLite fallback ke memory. `deleteBooking()` → delete dari SQLite fallback ke memory. **Availability:** `getAvailableSlotsForStylist()` → query bookings dari DB → delegate ke `BookingAvailabilityService`. `checkAvailability()` → cek slot tertentu. `getAvailabilityMessage()` → dapatkan pesan error jika tidak tersedia. **Search:** `searchBookings()` → filter by stylist name atau date. Helper: `_rowToBooking()` (konversi SQLite row → BookingModel dengan JSON decode serviceIds), `_generateBookingId()` (timestamp-based). |
| `dummy_bookings.dart` | 2 booking upcoming: bk-001 (25 Mei, sty-001, svc-001+svc-005, Rp270k→250k), bk-002 (29 Mei, sty-003, svc-006, Rp390k). 3 booking history: bk-003 (completed, 2 Mei, sty-002, svc-002, Rp135k), bk-004 (completed, 14 Apr, sty-004, svc-004, Rp650k→600k), bk-005 (cancelled, 20 Mar, sty-005, svc-001, Rp95k). |
| `payment_model.dart` | Model `PaymentModel` dengan fields: `subtotal`, `discountPercentage`, `discountAmount`, `totalPrice`. Factory `fromSubtotal()`: hitung diskon dari percentage atau amount. Memiliki `copyWith()`, `toJson()`, `fromJson()`. |

#### `domain/`

| File | Fungsi |
|---|---|
| `booking_availability_service.dart` | Service ketersediaan slot (223 baris). **Constants:** buka 08:00-20:00, slot 60 menit, turnaround 0. Method: `resolveBookingDurationMinutes()` → jumlah durasi semua service. `getAvailableSlotsForStylist()` → filter default slots (08:00-20:00, 13 slot) yang tidak overlap dengan booking existing. `checkAvailability()` → cek apakah slot tertentu available. `getAvailabilityMessage()` → dapatkan pesan error spesifik (format jam, di luar jam operasional, overlap, durasi tidak cukup). `availabilityFailureReason()` → logic inti: validasi format, range jam, required slots, overlap detection (memperhitungkan durasi). Helper: `buildDefaultSlots()`, `normalizeTime()`, `_isSameDate()`, `_resolveBookingDurationMinutesSync()` (synchronous version via DummyServices), `_requiredSlotCount()`. |
| `booking_pricing_service.dart` | Service kalkulasi harga (66 baris). `PricingResult` → `PaymentModel` + `Discount?`. Method `calculate(services, bookingDate?, discounts?)`: hitung subtotal, iterasi semua diskon, terapkan diskon dengan `minSpend` tertinggi yang tidak melebihi subtotal (policy: best applicable discount by highest minSpend), cap diskon di `maxAmount`. Return PricingResult dengan payment yang sudah dihitung. |
| `booking_rules_service.dart` | Service validasi booking. `validateSelection()` → validasi semua field (stylist, services, date, time) terisi, return pesan error atau null. `totalDurationMinutes()` → jumlah durasi semua service. `highlightedSlots()` → hitung slot yang "terisi" oleh durasi booking (dari selectedTime + totalDuration). |

#### `presentation/`

| File | Fungsi |
|---|---|
| `booking_schedule_page.dart` | Wizard booking 4 langkah (839 baris - file terbesar). **Step 1 Pilih Stylist:** dropdown dengan photo, nama, specialization; atau bottom sheet. **Step 2 Pilih Layanan:** checkbox list dengan nama, durasi, harga, ikon. **Step 3 Pilih Tanggal & Waktu:** DatePicker + grid ChoiceChip slot waktu dengan visual range (highlighted slots). **Step 4 Catatan:** text field opsional. Mendukung `prefillStylistId` dan `prefillServiceIds` untuk deep-link dari stylist/service detail. Validasi sebelum checkout. |
| `checkout_page.dart` | Halaman checkout: load `BookingCheckoutSnapshot` async → tampilkan user info, ringkasan booking (tanggal, jam, stylist), daftar layanan dengan harga, breakdown pembayaran (subtotal → diskon → total). Tombol "Kembali" dan "Konfirmasi Booking". Pada success: pop dengan BookingModel. |
| `booking_menu_page.dart` | Daftar booking dengan **5 filter status**: Semua, Upcoming, On Going, Completed, Dibatalkan. Load bookings + stylist + service data paralel. Tampilkan sebagai list `BookingPreviewCard`. Tap → navigasi ke `BookingDetailPage`. Menggunakan `RefreshIndicator` untuk pull-to-refresh. |
| `booking_detail_page.dart` | Detail booking komprehensif (795 baris): header card dengan booking code + status chip + tanggal/jam, info stylist (foto + skills), daftar layanan, kartu jadwal, map snippet (decorative CustomPainter grid), catatan, breakdown harga. Tombol cancel untuk booking pending/confirmed dengan konfirmasi dialog. |
| `booking_preview_card.dart` | Kartu reusable: booking code, status chip (warna sesuai status: upcoming=primary, onGoing=warning, completed=success, cancelled=error), nama stylist, tanggal/jam, nama-nama layanan. Dibungkus `Material` + `InkWell` untuk tap handling. |
| `history_page.dart` | Halaman riwayat booking dengan filter status (mirip BookingMenuPage namun standalone). Load data + tampilkan list BookingPreviewCard. |

### 2.5 `lib/features/dashboard/`

**Tujuan:** Halaman beranda utama aplikasi.

#### `bloc/`

| File | Fungsi |
|---|---|
| `dashboard_cubit.dart` | Simple Cubit. State: initial, loading, loaded(DashboardSnapshot), error. Method: `loadDashboard()` → fetch dari repository, emit loaded. |

#### `data/`

| File | Fungsi |
|---|---|
| `dashboard_repository.dart` | Menyediakan `DashboardSnapshot` statis yang berisi: `CustomerProfile` (sapaan "Halo, $name!"), `PromoBanner` (daftar diskon dari `DummyDiscounts`), `BookingPreview` (booking upcoming terdekat dari `DummyBookings`), `List<QuickAction>` (4 item: Stylist, Layanan, Booking, Riwayat dengan icon & warna). Semua model didefinisikan di file yang sama. |

#### `presentation/`

| File | Fungsi |
|---|---|
| `dashboard_page.dart` | Halaman beranda (645 baris): **Header** sapaan + "Glamora Salon & Beauty". **Promo carousel:** `PageView` auto-sliding (4 detik interval) dengan scale transform + page indicator dots. **Menu Cepat:** Grid 2×2 (Stylist dengan icon + warna secondary, Layanan dengan icon + warna accent, Booking dengan icon + warna primary, Riwayat dengan icon + warna muted). **Booking Terdekat:** card booking upcoming berikutnya (jika ada), dengan info waktu mundur. Background gradient. |

### 2.6 `lib/features/service/`

**Tujuan:** Modul katalog layanan salon.

#### `bloc/`

| File | Fungsi |
|---|---|
| `service_cubit.dart` | `ServiceListCubit` extends `Cubit<ServiceListState>`. State: data list service + isLoading + errorMessage + searchQuery + selectedCategory. Method: `loadServices()`, `searchServices(query)`, `filterByCategory(category)`, `clearSearch()`. Kombinasi search + filter category. |

#### `data/`

| File | Fungsi |
|---|---|
| `service_model.dart` | Entity `ServiceModel`: `id`, `name`, `category`, `description`, `durationMinutes`, `price`, `isPopular`. Memiliki `copyWith()`, `toMap()`, `fromMap()`. |
| `service_repository.dart` | Singleton repository. In-memory list dari `DummyServices.data` + SQLite fallback. Methods: `getAllServices()`, `getServiceById(id)`, `searchServices(query)` → search by name, category, atau description. |
| `dummy_services.dart` | 8 layanan: Haircut Basic (45 menit, Rp95k, populer), Haircut + Blow (60 menit, Rp135k, populer), Hair Coloring Full (180 menit, Rp450k, populer), Balayage Package (210 menit, Rp650k, populer), Hair Spa Relax (75 menit, Rp175k), Keratin Treatment (120 menit, Rp390k, populer), Scalp Detox (60 menit, Rp145k), Bridal Hairdo (150 menit, Rp520k). Kategori: Haircut, Coloring, Treatment, Styling. |

#### `presentation/`

| File | Fungsi |
|---|---|
| `service_list_page.dart` | Halaman daftar layanan (727 baris): **Search bar** di atas. **Category filter chips** horizontal (Semua, Haircut, Coloring, Treatment, Styling). **Grid/list cards** dengan: icon kategori, nama, badge "Populer" (jika isPopular), durasi, harga. Setiap card memiliki toggle add/remove ke cart. **Bottom cart bar:** animated slide-up, menampilkan jumlah terpilih + total harga + tombol "Lanjut ke Booking" (navigasi ke BookingSchedulePage dengan prefillServiceIds). Tap card → navigasi ke ServiceDetailPage. |
| `service_detail_page.dart` | Halaman detail layanan: gradient header, badge durasi + harga + popularitas, deskripsi, detail info card (durasi, harga, kategori), info tambahan card. Sticky bottom button "Book Layanan" → navigasi ke BookingSchedulePage dengan prefillServiceIds. |

### 2.7 `lib/features/shell/`

**Tujuan:** Navigasi utama aplikasi.

#### `presentation/`

| File | Fungsi |
|---|---|
| `app_shell.dart` | 5-tab `NavigationBar` dengan `IndexedStack` (state preservation). Tab: **Beranda** (DashboardPage, icon: home), **Stylist** (StylistListPage, icon: person), **Layanan** (ServiceListPage, icon: content_cut), **Booking** (BookingMenuPage, icon: calendar_month), **Akun** (UserMenuPage, icon: person_outline). Booking tab menggunakan key increment untuk trigger re-fetch setiap kali tab di-tap. |

### 2.8 `lib/features/stylist/`

**Tujuan:** Modul profil dan katalog stylist.

#### `bloc/`

| File | Fungsi |
|---|---|
| `stylist_cubit.dart` | Dua Cubit dalam satu file: `StylistListCubit` (list + search, states: initial/loading/loaded/error) dan `StylistDetailCubit` (detail by ID, states: initial/loading/loaded/error). Keduanya menggunakan `StylistRepository`. |

#### `data/`

| File | Fungsi |
|---|---|
| `stylist_model.dart` | Entity `StylistModel` (186 baris): `id`, `name`, `specialization`, `rating`, `reviewCount`, `experienceYears`, `photoUrl`, `skills` (List<String>), `reviews` (List<StylistReview>), `bio`. `StylistReview`: `id`, `customerName`, `rating`, `comment`, `date`. Memiliki `copyWith()`, `toMap()`, `fromMap()` dengan JSON encode/decode untuk `skills` dan `reviews`. |
| `stylist_repository.dart` | Singleton repository (instance nullable). In-memory list dari `DummyStylists.data` + SQLite fallback. Methods: `getAllStylists()` (delay 220ms), `getStylistById()` (delay 180ms), `searchStylists(query)` (delay 180ms, search by name, specialization, skills). |
| `dummy_stylists.dart` | 6 stylist: Nadia Putri (Color Specialist, rating 4.9, 8 th, 2 review), Rizky Ananda (Haircut Specialist, 4.8, 7 th), Maya Sari (Treatment Specialist, 4.9, 10 th), Dewi Lestari (Balayage Expert, 4.8, 6 th), Putra Mahendra (Men Styling, 4.7, 5 th), Intan Permata (Bridal Hair Specialist, 5.0, 9 th). Masing-masing dengan foto Unsplash, skills, bio, dan 2 review customer. |

#### `presentation/`

| File | Fungsi |
|---|---|
| `stylist_list_page.dart` | Halaman daftar stylist: search bar, loading skeleton (shimmer effect saat load), card stylist (foto bulat, nama, specialization, rating + bintang, review count). Tap → navigasi ke StylistDetailPage. |
| `stylist_detail_page.dart` | Halaman detail stylist: foto besar dengan gradient overlay, nama + specialization + rating, "Tentang Stylist" section (bio), info chips (pengalaman + review + rating), skills chips, customer review cards (foto, nama, rating, komentar, tanggal). Sticky bottom button "Book Stylist" → navigasi ke BookingSchedulePage dengan prefillStylistId. |

### 2.9 `lib/features/user/`

**Tujuan:** Modul manajemen akun pengguna.

#### `bloc/`

| File | Fungsi |
|---|---|
| `user_cubit.dart` | `UserCubit` extends `Cubit<UserState>`. States: `UserInitial`, `UserLoading`, `UserLoaded` (berisi `UserModel`), `UserError`, `ChangePasswordLoading`, `ChangePasswordSuccess`, `ChangePasswordError`. Methods: `loadUser()` → fetch dari `UserRepository`, emit loaded/error. `updateUser(name, email, phone)` → copyWith + update via repository, emit loaded. `changePassword(oldPassword, newPassword)` → delegate ke repository, emit success/error. |

#### `data/`

| File | Fungsi |
|---|---|
| `user_model.dart` | Entity `UserModel` (58 baris): `id`, `name`, `email`, `phone`, `password`, `imageUrl?`. Memiliki `copyWith()`, `toMap()`, `fromMap()`. |
| `user_repository.dart` | Repository user (92 baris). Delegates ke `AuthRepository` untuk: `getProfile()` → ambil dari `AuthSession.currentUser`. `updateProfile(newUser)` → panggil `AuthRepository.updateCurrentUser()`. `changePassword(oldPassword, newPassword)` → validasi + update via `AuthRepository.changePassword()`. Semua method memiliki simulated delay. |
| `dummy_user.dart` | 3 user dummy: `user` (demo-001, user@gmail.com / test123), `vania` (cus-002, vania@gmail.com / password), `Luna Citra` (cus-003, luna.citra@example.com / password123). `activeCustomer` mutable (dapat berubah saat registrasi/login). |

#### `presentation/`

| File | Fungsi |
|---|---|
| `user_menu_page.dart` | Halaman utama akun (555 baris): gradient header (accent→primary) dengan avatar (inisial + foto dari `profileImageProvider`), nama, email, phone. Menu card: **Edit Profil** (icon edit), **Bantuan & FAQ** (icon help), **Keamanan Akun** (icon lock, dengan subtitle "Ganti Password"). Card logout merah dengan icon keluar + confirmation dialog. Navigasi ke LoginPage setelah logout. |
| `user_header.dart` | Widget reusable header avatar: circle avatar dengan inisial (jika tidak ada foto), nama, email, phone. Digunakan di UserMenuPage dan EditProfilePage. |
| `edit_profile_page.dart` | Halaman edit profil: header back button + "Edit Profil", avatar dengan camera overlay (untuk foto), form input (nama, email, phone) dengan pre-filled data, tombol "Simpan Perubahan". Menggunakan `UserCubit` untuk update. Snackbar success/error. |
| `change_password_page.dart` | Halaman ganti password (412 baris): form (password lama, password baru, konfirmasi password baru) dengan visibility toggle masing-masing. **Password strength indicator:** 4-segment bar (merah untuk <6 karakter, oranye ≥6, amber ≥8 dengan uppercase, hijau ≥8 + uppercase + digit). Tombol "Simpan Password". Menggunakan `BlocListener` untuk handle loading/success/error states. Success → pop + snackbar. |
| `faq_page.dart` | Halaman FAQ (452 baris): **Search FAQ** di atas. 8 pertanyaan dalam `ExpansionTile`: cara booking, ubah/pembatalan, pembayaran, reschedule, pilih stylist, layanan bridal, treatment rambut, refund policy. Masing-masing dengan jawaban detail dalam Bahasa Indonesia. **Hubungi Kami** card: WhatsApp (icon + nomor), Email (icon + alamat), Jam Operasional (08:00-20:00). |

---

## 3. Alur Aplikasi

### 3.1 Startup → Login → Main App

```
main.dart
  └── runApp(GlamoraApp())
       └── app.dart (GlamoraApp)
            ├── Init: AuthSession.bootstrap() → restore session dari SQLite + SharedPreferences
            ├── FutureBuilder: tunggu bootstrap selesai
            │    ├── Belum siap → _StartupScreen (loading spinner)
            │    └── Siap → cek AuthSession.isLoggedIn
            │         ├── TRUE  → AppShell (langsung ke tab Beranda)
            │         └── FALSE → LoginPage
            │
            └── AppBootstrap (DI Container)
                 ├── RepositoryProvider: StylistRepository, ServiceRepository, BookingRepository
                 └── BlocProvider: BookingCubit(BookingRepository, ServiceRepository)
```

### 3.2 Alur Login & Registrasi

```
LoginPage
  ├── Input email/username + password
  ├── → AuthCubit.submitLogin()
  │    → AuthRepository.validateLogin() [SQLite → memory fallback]
  │    → AuthSession.persistLogin() [SharedPreferences + currentUser]
  │    → emit AuthStatus.authenticated
  │    → Navigator.pushReplacement → AppShell
  │
  └── "Daftar di sini" → RegisterPage
       ├── Input nama, email, phone, password, confirm password
       ├── → RegisterCubit.submitRegister()
       │    → AuthRepository.register() [SQLite insert + memory]
       │    → Back to LoginPage + snackbar
       └── → Login dengan akun baru
```

### 3.3 Alur Booking (Paling Kompleks)

```
ServiceListPage / StylistDetailPage / DashboardPage
  └── "Book" → BookingSchedulePage (dengan prefill serviceIds / stylistId)
       │
       ├── Step 1: Pilih Stylist (dropdown / bottom sheet)
       │    → BookingCubit.selectStylist()
       │
       ├── Step 2: Pilih Layanan (checkboxes)
       │    → BookingCubit.selectServices()
       │    → trigger loadAvailableSlots background
       │
       ├── Step 3: Pilih Tanggal (DatePicker)
       │    → BookingCubit.selectDate()
       │    → loadAvailableSlots() → fetch dari BookingRepository
       │         → BookingAvailabilityService.getAvailableSlotsForStylist()
       │         → filter default slots (08-20) dari booking existing
       │    → emit AvailableSlotsLoaded
       │    → Pilih Waktu (ChoiceChip grid)
       │    → BookingCubit.selectDateTime()
       │         → BookingRepository.checkAvailability()
       │         → BookingAvailabilityService.availabilityFailureReason()
       │         → Jika overlap/penuh → error snackbar
       │
       ├── Step 4: Catatan (opsional)
       │    → BookingCubit.updateNotes()
       │
       └── "Lanjut ke Checkout"
            → BookingCubit.buildCheckoutSnapshot()
            → Navigasi ke CheckoutPage
                 │
                 ├── Tampilkan: user info, jadwal, layanan, harga breakdown
                 │    → BookingPricingService.calculate()
                 │    → Auto-apply diskon terbaik (minSpend tertinggi)
                 │
                 └── "Konfirmasi Booking"
                      → BookingCubit.confirmBooking()
                      → Validasi via BookingRulesService.validateSelection()
                      → BookingRepository.createBooking()
                           → BookingAvailabilityService.checkAvailability()
                           → Insert ke SQLite + in-memory
                      → Pop with BookingModel
```

### 3.4 Alur Navigasi Tab

```
AppShell (5 tab dengan IndexedStack)
  ├── Tab 0: Beranda (DashboardPage)
  │    ├── Promo carousel (auto-slide PageView)
  │    ├── Quick Action grid → StylistListPage / ServiceListPage / BookingMenuPage / HistoryPage
  │    └── Booking terdekat → BookingDetailPage
  │
  ├── Tab 1: Stylist (StylistListPage)
  │    ├── Search + grid → StylistDetailPage
  │    └── "Book Stylist" → BookingSchedulePage (prefill stylist)
  │
  ├── Tab 2: Layanan (ServiceListPage)
  │    ├── Search + category filter + list
  │    ├── Multi-select cart + total price
  │    ├── "Lanjut ke Booking" → BookingSchedulePage (prefill services)
  │    └── Tap card → ServiceDetailPage → "Book Layanan" → BookingSchedulePage
  │
  ├── Tab 3: Booking (BookingMenuPage) [key increment on tap → re-fetch]
  │    ├── Filter status chips (Semua/Pending/Confirmed/Completed/Dibatalkan)
  │    ├── List BookingPreviewCard → BookingDetailPage
  │    └── BookingDetailPage: view details + cancel (dengan confirm dialog)
  │
  └── Tab 4: Akun (UserMenuPage)
       ├── Edit Profil → EditProfilePage
       ├── Bantuan & FAQ → FaqPage (searchable accordion)
       ├── Keamanan Akun → ChangePasswordPage (with strength meter)
       └── Logout → confirmation dialog → AuthSession.logout() → LoginPage
```

---

## 4. Arsitektur & Pola Desain

### 4.1 Arsitektur Modular (Feature-First)

```
lib/
├── core/                # Cross-cutting (shared)
│   ├── data/            #   Database, seeder, dummy data
│   ├── models/          #   Shared entities
│   ├── session/         #   Session management
│   ├── theme/           #   Theming
│   └── utils/           #   Utility functions
│
└── features/            # Fitur-fitur modular
    ├── auth/            #   Autentikasi
    ├── booking/         #   Booking (modul terbesar)
    ├── dashboard/       #   Dashboard
    ├── service/         #   Layanan
    ├── shell/           #   Navigasi
    ├── stylist/         #   Stylist
    └── user/            #   Akun user
```

Setiap fitur dibagi menjadi sub-layers:
- **`bloc/`** — State management (BLoC/Cubit pattern)
- **`data/`** — Models, repositories, dummy data
- **`domain/`** — Business logic (hanya di modul booking)
- **`presentation/`** — UI widgets & pages

### 4.2 State Management

| Pattern | Digunakan di |
|---|---|
| **Cubit** (sederhana) | AuthCubit, RegisterCubit, BookingCubit, DashboardCubit, ServiceListCubit, StylistListCubit, StylistDetailCubit, UserCubit |
| **State Machine** | BookingCubit — multiple state classes (BookingInitial, BookingLoading, BookingScheduleState, AvailableSlotsLoaded, BookingSuccess, BookingError) |
| **Event/State BLoC** | Tidak digunakan (semua pindah ke Cubit yang lebih sederhana) |

### 4.3 Dependency Injection

- **Manual via flutter_bloc providers:**
  - `MultiRepositoryProvider` — inject `StylistRepository`, `ServiceRepository`, `BookingRepository`
  - `MultiBlocProvider` — inject `BookingCubit` (yang depend pada BookingRepository + ServiceRepository)
  - Feature-level `BlocProvider` — dibuat di masing-masing page (AuthCubit, RegisterCubit, ServiceListCubit, UserCubit, dll)

### 4.4 Repository Pattern

- Semua repository adalah **Singleton**:
  - `AuthRepository` — `_instance` + factory constructor
  - `BookingRepository` — `_instance` + factory constructor
  - `ServiceRepository` — `_instance` + factory constructor + `_isInitialized` flag
  - `StylistRepository` — nullable `_instance` + factory constructor
  - `DiscountRepository` — `_instance` + factory constructor
- **Dual storage strategy:** Semua repository mencoba SQLite dulu, fallback ke in-memory list
- **Simulated async delays:** `Future.delayed()` — 80ms, 140ms, 160ms, 180ms, 200ms, 220ms, 240ms, 260ms, 300ms, 450ms, 1s

### 4.5 Data Layer

| Layer | Teknologi |
|---|---|
| **Database** | SQLite via `sqflite` package, singleton `DatabaseHelper` |
| **Session persistence** | `shared_preferences` (menyimpan `activeUserId`) |
| **Cache in-memory** | List di masing-masing repository sebagai fallback |
| **Seeder** | `Seeder.seedIfNeeded()` — batch insert saat DB pertama dibuat |
| **Migrasi** | Versioned: v1 (initial schema), v2 (add rating/reviewCount/experienceYears/reviews/bio/isPopular), v3 (add imageUrl) |

### 4.6 Navigasi

- **Stack navigation:** `Navigator.push()` / `Navigator.pop()` untuk halaman
- **Bottom tabs:** `NavigationBar` + `IndexedStack` (state preservation)
- **Deep linking:** BookingSchedulePage menerima `prefillStylistId` dan `prefillServiceIds` dari halaman lain
- **Result passing:** Child page pop dengan `BookingModel?` via `Navigator.pop(context, result)`

### 4.7 Database Schema (SQLite)

| Tabel | Kolom |
|---|---|
| `users` | id (PK), name, email, phone, password, imageUrl |
| `stylists` | id (PK), name, specialization, skills (JSON), avatar, rating, reviewCount, experienceYears, reviews (JSON), bio |
| `services` | id (PK), name, category, description, price, durationMinutes, isPopular |
| `discounts` | code (PK), title, percent, maxAmount, minSpend, startDate, endDate |
| `bookings` | id (PK), customerId, stylistId, bookingDate, bookingTime, serviceIds (JSON), status, subtotal, discount, total, notes, createdAt |

### 4.8 Lint & Code Quality

- `analysis_options.yaml`: includes `package:flutter_lints/flutter.yaml` (aturan Flutter standar)
- `analysis_results.txt`: hasil static analysis sebelumnya
- Dev dependency: `flutter_lints: ^5.0.0`

---

## 5. Daftar File & Fungsinya

### 5.1 File Root

| File Path | Fungsi |
|---|---|
| `pubspec.yaml` | Konfigurasi project: nama `salon_and_beauty`, SDK `^3.9.2`, dependencies `flutter_bloc: ^9.1.1`, `cupertino_icons: ^1.0.8`, `sqflite`, `path_provider`, `path`, `shared_preferences` |
| `analysis_options.yaml` | Lint configuration (flutter_lints) |
| `analysis_results.txt` | Hasil static analysis |
| `README.md` | Dokumentasi Flutter standar |

### 5.2 lib/ — Entry Point & DI

| File | Baris | Fungsi |
|---|---|---|
| `main.dart` | 7 | Entry point: `runApp(GlamoraApp())` |
| `app.dart` | 65 | Widget root: bootstrap session `FutureBuilder` → LoginPage atau AppShell |
| `bootstrap/app_bootstrap.dart` | 35 | DI container: MultiRepositoryProvider + MultiBlocProvider |

### 5.3 lib/core/ — Shared Layer (11 file)

| File | Baris | Fungsi |
|---|---|---|
| `core/data/database_helper.dart` | 201 | Singleton SQLite manager, 5 tabel, migrasi v1→v2→v3 |
| `core/data/seeder.dart` | 102 | Batch insert dummy data ke SQLite saat DB pertama dibuka |
| `core/data/dummy_discounts.dart` | 62 | 6 promo diskon hardcoded (Mei-Nov 2026) |
| `core/data/discount_repository.dart` | 36 | Repository diskon dengan SQLite + cache fallback |
| `core/models/discount.dart` | 55 | Entity diskon dengan toMap/fromMap |
| `core/session/auth_session.dart` | 61 | Singleton session manager: bootstrap, persistLogin, logout |
| `core/theme/app_colors.dart` | 17 | Palet warna brand (9 warna) |
| `core/theme/app_theme.dart` | 119 | Tema Material 3 kustom |
| `core/utils/profile_image.dart` | 21 | Helper load gambar (base64/network) |

### 5.4 lib/features/auth/ — Autentikasi (6 file)

| File | Baris | Fungsi |
|---|---|---|
| `auth/bloc/auth_cubit.dart` | 158 | State management login (submitLogin, logout) |
| `auth/bloc/register_cubit.dart` | 63 | State management registrasi |
| `auth/data/auth_repository.dart` | 343 | Repository auth: login, register, updateUser, changePassword |
| `auth/data/register_result.dart` | 14 | Value object hasil registrasi |
| `auth/presentation/login_page.dart` | 278 | UI halaman login |
| `auth/presentation/register_page.dart` | 271 | UI halaman registrasi |

### 5.5 lib/features/booking/ — Booking (15 file — modul terbesar)

| File | Baris | Fungsi |
|---|---|---|
| `booking/bloc/booking_cubit.dart` | 424 | State machine booking: 6 states + 10 methods |
| `booking/data/booking_model.dart` | 232 | Entity booking + BookingStatus enum |
| `booking/data/booking_repository.dart` | 442 | CRUD booking + availability check |
| `booking/data/dummy_bookings.dart` | 76 | Data dummy: 2 upcoming + 3 history |
| `booking/data/payment_model.dart` | 88 | Model perhitungan pembayaran |
| `booking/domain/booking_availability_service.dart` | 223 | Service cek ketersediaan slot |
| `booking/domain/booking_pricing_service.dart` | 66 | Service kalkulasi harga + diskon |
| `booking/domain/booking_rules_service.dart` | 54 | Service validasi booking |
| `booking/presentation/booking_schedule_page.dart` | 839 | Wizard booking 4 langkah (file terbesar) |
| `booking/presentation/checkout_page.dart` | 279 | Halaman checkout + konfirmasi |
| `booking/presentation/booking_menu_page.dart` | 462 | Daftar booking dengan filter status |
| `booking/presentation/booking_detail_page.dart` | 795 | Detail booking + cancel |
| `booking/presentation/booking_preview_card.dart` | 175 | Kartu reusable preview booking |
| `booking/presentation/history_page.dart` | 235 | Riwayat booking |

Total baris booking: ~4.170 baris (49% dari total kode fitur)

### 5.6 lib/features/dashboard/ — Beranda (3 file)

| File | Baris | Fungsi |
|---|---|---|
| `dashboard/bloc/dashboard_cubit.dart` | 44 | State management dashboard |
| `dashboard/data/dashboard_repository.dart` | 112 | Data snapshot dashboard + model |
| `dashboard/presentation/dashboard_page.dart` | 645 | UI beranda: carousel, quick actions, booking terdekat |

### 5.7 lib/features/service/ — Layanan (5 file)

| File | Baris | Fungsi |
|---|---|---|
| `service/bloc/service_cubit.dart` | 126 | State management service + search/filter |
| `service/data/service_model.dart` | 76 | Entity service |
| `service/data/service_repository.dart` | 103 | Repository service |
| `service/data/dummy_services.dart` | 78 | 8 layanan dummy |
| `service/presentation/service_list_page.dart` | 727 | UI daftar + cari + filter + cart |
| `service/presentation/service_detail_page.dart` | 402 | UI detail service |

### 5.8 lib/features/shell/ — Navigasi (1 file)

| File | Baris | Fungsi |
|---|---|---|
| `shell/presentation/app_shell.dart` | 59 | 5-tab NavigationBar + IndexedStack |

### 5.9 lib/features/stylist/ — Stylist (5 file)

| File | Baris | Fungsi |
|---|---|---|
| `stylist/bloc/stylist_cubit.dart` | 149 | State management stylist (list + detail) |
| `stylist/data/stylist_model.dart` | 186 | Entity stylist + review |
| `stylist/data/stylist_repository.dart` | 105 | Repository stylist |
| `stylist/data/dummy_stylists.dart` | 168 | 6 stylist dummy |
| `stylist/presentation/stylist_list_page.dart` | 322 | UI daftar stylist |
| `stylist/presentation/stylist_detail_page.dart` | 386 | UI detail stylist |

### 5.10 lib/features/user/ — Akun (8 file)

| File | Baris | Fungsi |
|---|---|---|
| `user/bloc/user_cubit.dart` | 92 | State management user: load, update, changePassword |
| `user/data/user_model.dart` | 58 | Entity user |
| `user/data/user_repository.dart` | 92 | Repository user (delegates ke AuthRepository) |
| `user/data/dummy_user.dart` | 34 | 3 user dummy |
| `user/presentation/user_menu_page.dart` | 555 | UI menu akun utama |
| `user/presentation/user_header.dart` | - | Widget header avatar reusable |
| `user/presentation/edit_profile_page.dart` | 439 | UI edit profil |
| `user/presentation/change_password_page.dart` | 412 | UI ganti password + strength meter |
| `user/presentation/faq_page.dart` | 452 | UI FAQ + kontak |

### 5.11 test/ — Testing (8 file)

| File | Fungsi |
|---|---|
| `widget_test.dart` | Widget test umum |
| `service_list_widget_test.dart` | Widget test halaman service |
| `stylist_widget_test.dart` | Widget test halaman stylist |
| `features/booking/booking_flow_integration_test.dart` | Integration test alur booking |
| `features/booking/booking_pricing_service_test.dart` | Unit test pricing service |
| `features/booking/booking_repository_test.dart` | Unit test repository booking |
| `features/booking/booking_schedule_widget_test.dart` | Widget test schedule page |
| `features/booking/checkout_widget_test.dart` | Widget test checkout page |
| `features/booking/history_page_widget_test.dart` | Widget test history page |
| `features/booking/history_widget_test.dart` | Widget test history |

---

## Statistik Kode

| Modul | Jumlah File | Estimasi Baris Kode |
|---|---|---|
| `core/` | 9 | ~550 |
| `auth/` | 6 | ~1.100 |
| `booking/` | 14 | ~4.170 |
| `dashboard/` | 3 | ~800 |
| `service/` | 6 | ~1.510 |
| `shell/` | 1 | ~60 |
| `stylist/` | 6 | ~1.315 |
| `user/` | 9 | ~2.100 |
| `bootstrap/` | 1 | ~35 |
| `root (main/app)` | 2 | ~72 |
| **Total lib/** | **~57** | **~11.700** |
| `test/` | 10 | ~? |
| **Grand Total** | **~67** | **~13.000+** |
