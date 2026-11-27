# TP9 DPBO 
## Janji

> Saya **Muhammad Fadey Rafif** dengan NIM **2504792** mengerjakan Tugas Praktikum 9 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

---

## Tema Website & Fitur Utama

**Tema:** Sistem Informasi Rekrutmen & Penjadwalan Interview HR

**Fitur Utama:**
1. **Manajemen Kandidat Karyawan (CRUD Lengkap)**:
   - Menampilkan daftar kandidat terurut otomatis berdasarkan `skorTes` tertinggi.
   - Menambahkan kandidat baru dengan validasi input dan rentang nilai skor (`0–100`).
   - Mengubah data kandidat melalui form *prefill* otomatis.
   - Menghapus data kandidat dengan konfirmasi dialog serta proteksi relasi *Foreign Key* (`ON DELETE RESTRICT`).
2. **Manajemen Jadwal Interview (CRUD Lengkap + Relasi JOIN)**:
   - Menampilkan daftar jadwal interview lengkap dengan nama dan posisi kandidat hasil `INNER JOIN` tabel `jadwal_interview` dan `kandidat`.
   - Menambahkan jadwal interview dengan pilihan *dropdown* kandidat dari tabel induk (disertai peringatan otomatis dan penonaktifan tombol simpan apabila tabel kandidat kosong).
   - Mengubah jadwal interview, tahap seleksi, metode (`Online`/`Offline`), lokasi/tautan *meeting*, serta status kelulusan (`Terjadwal`, `Lulus`, `Tidak Lulus`) dengan *prefill* data.
   - Menghapus jadwal interview dengan konfirmasi dialog.
3. **Pola Post/Redirect/Get (PRG) & Pesan *Flash* Ramah Pengguna**:
   - Setiap aksi `POST` (`tambah`, `ubah`, `hapus`) menyimpan status ke *session flash* lalu melakukan *redirect* agar mencegah pengiriman ulang form saat *refresh*.
   - Kode kesalahan MySQL/PDO (`1451`, `1452`, `1062`) diterjemahkan di *Presenter* menjadi pesan bahasa Indonesia yang informatif tanpa membocorkan *stack trace* SQL.

---

## Struktur Project

```text
TP9/
├── project/                              # Source code utama aplikasi MVP
│   ├── index.php                         # Entry point & whitelist router (?module= & ?screen=)
│   ├── mvp_db.sql                        # Salinan skema & seed database di dalam folder project
│   ├── models/                           # Layer Model (koneksi PDO, entitas, kontrak, tabel)
│   │   ├── DB.php                        # Wrapper koneksi PDO & prepared statement terpusat
│   │   ├── Kandidat.php                  # Kelas entitas domain Kandidat
│   │   ├── KontrakModel.php              # Interface kontrak Model Kandidat
│   │   ├── TabelKandidat.php             # Implementasi query CRUD tabel kandidat
│   │   ├── JadwalInterview.php           # Kelas entitas domain JadwalInterview
│   │   ├── KontrakModelJadwal.php        # Interface kontrak Model Jadwal Interview
│   │   └── TabelJadwalInterview.php      # Implementasi query CRUD + INNER JOIN jadwal_interview
│   ├── presenters/                       # Layer Presenter (business logic & presentation logic)
│   │   ├── KontrakPresenter.php          # Interface kontrak Presenter Kandidat
│   │   ├── PresenterKandidat.php         # Presenter modul Kandidat Karyawan
│   │   ├── KontrakPresenterJadwal.php    # Interface kontrak Presenter Jadwal Interview
│   │   └── PresenterJadwalInterview.php  # Presenter modul Jadwal Interview
│   ├── views/                            # Layer View (100% Strict Passive View, bebas loop/Model)
│   │   ├── KontrakView.php               # Interface kontrak View
│   │   ├── ViewKandidat.php              # Pengganti token template modul Kandidat
│   │   └── ViewJadwalInterview.php       # Pengganti token template modul Jadwal Interview
│   └── template/                         # Template markup HTML murni dengan token {{...}}
│       ├── skin.html                     # Halaman tabel daftar Kandidat Karyawan
│       ├── form.html                     # Halaman form tambah/ubah Kandidat Karyawan
│       ├── skin_jadwal.html              # Halaman tabel daftar Jadwal Interview
│       └── form_jadwal.html              # Halaman form tambah/ubah Jadwal Interview
├── dokumentasi/                          # Screenshot dokumentasi jalannya program
│   └── 01_... s.d. 13_....png            # Tangkapan layar per tahapan pengujian
├── mvp_db.sql                            # File SQL utama (struktur tabel, FK, dan data awal)
└── README.md                             # Dokumentasi desain, arsitektur, alur, dan pengujian
```

---

## Desain Database

### Entity-Relationship Diagram (ERD)

```mermaid
erDiagram
    KANDIDAT ||--o{ JADWAL_INTERVIEW : "memiliki jadwal"

    KANDIDAT {
        int id PK
        varchar nama
        varchar posisi
        varchar domisili
        int skorTes
        int pengalamanTahun
    }

    JADWAL_INTERVIEW {
        int id PK
        int kandidat_id FK
        varchar tahap
        varchar pewawancara
        datetime tanggalInterview
        enum metode
        varchar lokasiAtauLink
        enum statusHasil
    }
```

### Penjelasan Tabel & Relasi

| Nama Tabel | Primary Key | Foreign Key & Aturan Relasi | Fungsi & Kolom Utama |
| :--- | :--- | :--- | :--- |
| `kandidat` | `id` (`AUTO_INCREMENT`) | — (Tabel induk) | Menyimpan profil pelamar kerja: `nama`, `posisi`, `domisili`, `skorTes` (`0–100`), dan `pengalamanTahun`. |
| `jadwal_interview` | `id` (`AUTO_INCREMENT`) | `kandidat_id` mengacu ke `kandidat(id)` dengan `ON DELETE RESTRICT ON UPDATE CASCADE` | Menyimpan agenda wawancara pelamar: `tahap`, `pewawancara`, `tanggalInterview`, `metode` (`Online`/`Offline`), `lokasiAtauLink`, dan `statusHasil` (`Terjadwal`/`Lulus`/`Tidak Lulus`). |

---

## Class Diagram & Desain OOP

### Class Diagram

```mermaid
classDiagram
    class DB {
        -string host
        -string db_name
        -string username
        -string password
        -?PDO conn
        -?PDOStatement result
        +connect() PDO
        +executeQuery(string query, array params) PDOStatement
        +getAllResult() array
        +beginTransaction() void
        +commit() void
        +rollBack() void
        +close() void
    }

    class Kandidat {
        -?int id
        -string nama
        -string posisi
        -string domisili
        -int skorTes
        -int pengalamanTahun
        +getId() ?int
        +getNama() string
        +getPosisi() string
        +getDomisili() string
        +getSkorTes() int
        +getPengalamanTahun() int
        +setNama(string nama) void
        +setPosisi(string posisi) void
        +setDomisili(string domisili) void
        +setSkorTes(int skorTes) void
        +setPengalamanTahun(int pengalamanTahun) void
    }

    class JadwalInterview {
        -?int id
        -int kandidatId
        -string namaKandidat
        -string posisiKandidat
        -string tahap
        -string pewawancara
        -string tanggalInterview
        -string metode
        -string lokasiAtauLink
        -string statusHasil
        +getId() ?int
        +getKandidatId() int
        +getNamaKandidat() string
        +getPosisiKandidat() string
        +getTahap() string
        +getPewawancara() string
        +getTanggalInterview() string
        +getMetode() string
        +getLokasiAtauLink() string
        +getStatusHasil() string
        +setKandidatId(int kandidatId) void
        +setNamaKandidat(string namaKandidat) void
        +setPosisiKandidat(string posisiKandidat) void
        +setTahap(string tahap) void
        +setPewawancara(string pewawancara) void
        +setTanggalInterview(string tanggalInterview) void
        +setMetode(string metode) void
        +setLokasiAtauLink(string lokasiAtauLink) void
        +setStatusHasil(string statusHasil) void
    }

    class KontrakModel {
        <<interface>>
        +getAllKandidat() array
        +getKandidatById(int id) ?Kandidat
        +addKandidat(string nama, string posisi, string domisili, int skorTes, int pengalamanTahun) void
        +updateKandidat(int id, string nama, string posisi, string domisili, int skorTes, int pengalamanTahun) void
        +deleteKandidat(int id) void
    }

    class KontrakModelJadwal {
        <<interface>>
        +getAllJadwal() array
        +getJadwalById(int id) ?JadwalInterview
        +addJadwal(int kandidatId, string tahap, string pewawancara, string tanggalInterview, string metode, string lokasiAtauLink, string statusHasil) void
        +updateJadwal(int id, int kandidatId, string tahap, string pewawancara, string tanggalInterview, string metode, string lokasiAtauLink, string statusHasil) void
        +deleteJadwal(int id) void
    }

    class TabelKandidat {
        -mapRowToKandidat(array row) Kandidat
        +getAllKandidat() array
        +getKandidatById(int id) ?Kandidat
        +addKandidat(string nama, string posisi, string domisili, int skorTes, int pengalamanTahun) void
        +updateKandidat(int id, string nama, string posisi, string domisili, int skorTes, int pengalamanTahun) void
        +deleteKandidat(int id) void
    }

    class TabelJadwalInterview {
        -mapRowToJadwal(array row) JadwalInterview
        +getAllJadwal() array
        +getJadwalById(int id) ?JadwalInterview
        +addJadwal(int kandidatId, string tahap, string pewawancara, string tanggalInterview, string metode, string lokasiAtauLink, string statusHasil) void
        +updateJadwal(int id, int kandidatId, string tahap, string pewawancara, string tanggalInterview, string metode, string lokasiAtauLink, string statusHasil) void
        +deleteJadwal(int id) void
    }

    class KontrakView {
        <<interface>>
        +renderDaftar(string tableRowsHtml, int totalData, string alertHtml) string
        +renderForm(string title, string action, array formData) string
    }

    class ViewKandidat {
        -string skinPath
        -string formPath
        +renderDaftar(string tableRowsHtml, int totalData, string alertHtml) string
        +renderForm(string title, string action, array formData) string
    }

    class ViewJadwalInterview {
        -string skinPath
        -string formPath
        +renderDaftar(string tableRowsHtml, int totalData, string alertHtml) string
        +renderForm(string title, string action, array formData) string
    }

    class KontrakPresenter {
        <<interface>>
        +tampilkanKandidat() string
        +tampilkanFormKandidat(?int id) string
        +tambahKandidat(string nama, string posisi, string domisili, int skorTes, int pengalamanTahun) void
        +ubahKandidat(int id, string nama, string posisi, string domisili, int skorTes, int pengalamanTahun) void
        +hapusKandidat(int id) void
    }

    class KontrakPresenterJadwal {
        <<interface>>
        +tampilkanJadwal() string
        +tampilkanFormJadwal(?int id) string
        +tambahJadwal(int kandidatId, string tahap, string pewawancara, string tanggalInterview, string metode, string lokasiAtauLink, string statusHasil) void
        +ubahJadwal(int id, int kandidatId, string tahap, string pewawancara, string tanggalInterview, string metode, string lokasiAtauLink, string statusHasil) void
        +hapusJadwal(int id) void
    }

    class PresenterKandidat {
        -KontrakModel model
        -KontrakView view
        -setFlash(string type, string message) void
        -consumeAlertHtml() string
        -translateDbError(RuntimeException e, string defaultMessage) string
        -redirectToList() void
        -buildRowHtml(int no, Kandidat kandidat) string
        +tampilkanKandidat() string
        +tampilkanFormKandidat(?int id) string
        +tambahKandidat(string nama, string posisi, string domisili, int skorTes, int pengalamanTahun) void
        +ubahKandidat(int id, string nama, string posisi, string domisili, int skorTes, int pengalamanTahun) void
        +hapusKandidat(int id) void
    }

    class PresenterJadwalInterview {
        -KontrakModelJadwal model
        -KontrakModel modelKandidat
        -KontrakView view
        -setFlash(string type, string message) void
        -consumeAlertHtml() string
        -translateDbError(RuntimeException e, string defaultMessage) string
        -redirectToList() void
        -formatTanggalTampil(string rawDatetime) string
        -formatTanggalInput(string rawDatetime) string
        -normalizeTanggalSql(string inputDatetime) ?string
        -buildStatusBadge(string status) string
        -buildRowHtml(int no, JadwalInterview jadwal) string
        -buildKandidatOptionsHtml(array listKandidat, ?int selectedId) string
        -buildStaticOptionsHtml(array choices, string selectedValue) string
        +tampilkanJadwal() string
        +tampilkanFormJadwal(?int id) string
        +tambahJadwal(int kandidatId, string tahap, string pewawancara, string tanggalInterview, string metode, string lokasiAtauLink, string statusHasil) void
        +ubahJadwal(int id, int kandidatId, string tahap, string pewawancara, string tanggalInterview, string metode, string lokasiAtauLink, string statusHasil) void
        +hapusJadwal(int id) void
    }

    DB <|-- TabelKandidat
    DB <|-- TabelJadwalInterview
    KontrakModel <|.. TabelKandidat
    KontrakModelJadwal <|.. TabelJadwalInterview
    TabelKandidat --> Kandidat : maps rows
    TabelJadwalInterview --> JadwalInterview : maps joined rows

    KontrakView <|.. ViewKandidat
    KontrakView <|.. ViewJadwalInterview

    KontrakPresenter <|.. PresenterKandidat
    KontrakPresenterJadwal <|.. PresenterJadwalInterview

    PresenterKandidat o-- KontrakModel
    PresenterKandidat o-- KontrakView
    PresenterJadwalInterview o-- KontrakModelJadwal
    PresenterJadwalInterview o-- KontrakModel
    PresenterJadwalInterview o-- KontrakView
```

### Alasan Pemilihan Kelas & Atribut

| Kelas / Interface | Peran & Alasan Pemilihan |
| :--- | :--- |
| `DB` | Mengenkapsulasi koneksi `PDO` (`EMULATE_PREPARES = false`, `ERRMODE_EXCEPTION`) dan eksekusi *prepared statement* terpusat pada `executeQuery()` agar tidak ada duplikasi kode koneksi maupun celah *SQL Injection*. |
| `Kandidat` | Representasi objek domain murni (*entity*) untuk baris tabel `kandidat` dengan properti privat bertipe ketat serta *getter*/*setter*. |
| `JadwalInterview` | Representasi objek domain untuk baris tabel `jadwal_interview` sekaligus menyimpan atribut tampilan hasil `JOIN` (`namaKandidat`, `posisiKandidat`) agar *Presenter* tidak perlu melakukan query berulang (*N+1 query*). |
| `KontrakModel` & `KontrakModelJadwal` | Kontrak abstraksi akses data per domain sehingga *Presenter* tidak bergantung pada kelas tabel konkret. |
| `TabelKandidat` & `TabelJadwalInterview` | Mewarisi `DB` dan mengimplementasikan kontrak model masing-masing; bertanggung jawab khusus pada query SQL terparameterisasi dan pemetaan baris ke objek entitas. |
| `KontrakView` | Kontrak seragam untuk *Strict Passive View* dengan dua tanggung jawab murni: `renderDaftar()` dan `renderForm()`. |
| `ViewKandidat` & `ViewJadwalInterview` | Implementasi *Dumb View* yang hanya membaca file `.html` pada `template/` dan mengganti *placeholder token* `{{...}}` tanpa mengenali `Model`/entitas, tanpa `foreach`, dan tanpa `count()`. |
| `KontrakPresenter` & `KontrakPresenterJadwal` | Kontrak komunikasi antara *router* (`index.php`) dan *Presenter* untuk aksi tampil dan mutasi CRUD. |
| `PresenterKandidat` & `PresenterJadwalInterview` | Mengendalikan *business logic*, validasi input, penerjemahan error database, perakitan potongan baris HTML/`<option>` siap pakai, serta memerintahkan `KontrakView` untuk merender halaman. |

### Penerapan Prinsip SOLID & Strict Passive View

- **Single Responsibility Principle (S)**: `DB` hanya mengurus koneksi PDO, `Tabel*` hanya mengurus query & pemetaan entitas, `Presenter*` mengurus validasi & logika presentasi, dan `View*` hanya melakukan substitusi token template HTML.
- **Open/Closed Principle (O)**: Penambahan modul baru (`JadwalInterview`) cukup dengan menurunkan `DB` dan mengimplementasikan kontrak tanpa perlu memodifikasi logika internal `TabelKandidat` atau `ViewKandidat`.
- **Liskov Substitution Principle (L)**: Baik `ViewKandidat` maupun `ViewJadwalInterview` mengimplementasikan `KontrakView` secara konsisten dan dapat dipertukarkan melalui tipe *interface*-nya.
- **Interface Segregation Principle (I)**: Kontrak dipisahkan secara spesifik sesuai kebutuhan modul (`KontrakModel`, `KontrakModelJadwal`, `KontrakView`, `KontrakPresenter`, `KontrakPresenterJadwal`) agar kelas tidak dipaksa mengimplementasikan *method* yang tidak relevan.
- **Dependency Inversion Principle (D)**: `PresenterKandidat` dan `PresenterJadwalInterview` menerima objek bertipe *interface* (`KontrakModel`, `KontrakModelJadwal`, `KontrakView`) melalui *constructor injection*, bukan melakukan `new` di dalam kelas *Presenter*.

---

## Alur Eksekusi Program

### Sequence Diagram (Alur Read & Mutasi POST/Redirect/Get)

```mermaid
sequenceDiagram
    actor User as Pengguna (Browser)
    participant Router as index.php
    participant Presenter as Presenter (KontrakPresenter*)
    participant Model as Model (KontrakModel*)
    participant DB as MySQL (PDO)
    participant View as View (KontrakView)

    rect rgb(239, 246, 255)
    Note over User,View: Alur GET (Read Daftar / Form)
    User->>Router: GET index.php?module=jadwal
    Router->>Presenter: tampilkanJadwal()
    Presenter->>Model: getAllJadwal()
    Model->>DB: prepare() & execute() SELECT ... INNER JOIN kandidat
    DB-->>Model: rows (array asosiatif)
    Model-->>Presenter: list<JadwalInterview>
    Presenter->>Presenter: Hitung total & rakit string <tr>...</tr>
    Presenter->>View: renderDaftar(rowsHtml, totalJadwal, alertHtml)
    View-->>Presenter: HTML final (token {{...}} terganti)
    Presenter-->>Router: string HTML
    Router-->>User: Tampilkan halaman HTML
    end

    rect rgb(236, 253, 245)
    Note over User,View: Alur POST (Tambah / Ubah / Hapus + PRG)
    User->>Router: POST index.php (module, action, data form)
    Router->>Presenter: tambah/ubah/hapus(...)
    Presenter->>Presenter: Validasi input & whitelist enum
    Presenter->>Model: add/update/delete(...)
    Model->>DB: prepare() & execute() dengan named params
    alt Berhasil
        DB-->>Model: OK
        Presenter->>Presenter: Simpan flash message sukses di $_SESSION
    else Gagal (misal FK Error 1451)
        DB-->>Model: PDOException (errorInfo 1451)
        Model-->>Presenter: RuntimeException(code: 1451)
        Presenter->>Presenter: Terjemahkan ke pesan error ramah pengguna
    end
    Presenter-->>User: HTTP 302 Redirect ke index.php?module=...
    end
```

### Penjelasan Alur & Aturan Logika Khusus
1. **Whitelist Routing**: `index.php` memeriksa parameter `module` (`kandidat` atau `jadwal`) dan `screen` (`list`, `add`, `edit`) menggunakan daftar putih (*whitelist*) sebelum memanggil *Presenter*.
2. **Keamanan Output & Query**: Seluruh query database wajib melewati `DB::executeQuery()` yang memakai *prepared statement* PDO murni (`ATTR_EMULATE_PREPARES = false`), dan seluruh teks dinamis di-*escape* menggunakan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
3. **Proteksi Relasi Penghapusan (`ON DELETE RESTRICT`)**: Ketika pengguna mencoba menghapus kandidat yang masih memiliki jadwal interview aktif, MySQL menolak operasi dengan kode `1451`. `PresenterKandidat` menangkap kode tersebut dan menampilkan peringatan merah yang jelas tanpa merusak halaman.
4. **Penanganan Tabel Induk Kosong**: Saat membuka form tambah jadwal interview, `PresenterJadwalInterview` mengecek daftar kandidat. Apabila tabel `kandidat` kosong, sistem menampilkan petunjuk untuk mengisi kandidat terlebih dahulu dan menonaktifkan tombol `Simpan`.

---

## Dokumentasi Program

### 1. Modul Kandidat Karyawan
| Tahap | Tangkapan Layar |
| :--- | :--- |
| **1. Daftar Kandidat Awal** | ![Daftar Kandidat Awal](./dokumentasi/01_daftar_kandidat_awal.png) |
| **2. Form Tambah Kandidat Baru** | ![Form Tambah Kandidat](./dokumentasi/02_form_tambah_kandidat.png) |
| **3. Hasil Tambah Kandidat** | ![Hasil Tambah Kandidat](./dokumentasi/03_hasil_tambah_kandidat.png) |
| **4. Form Ubah Kandidat** | ![Form Edit Kandidat](./dokumentasi/04_form_edit_kandidat.png) |
| **5. Hasil Ubah Kandidat** | ![Hasil Edit Kandidat](./dokumentasi/05_hasil_edit_kandidat.png) |
| **6. Proteksi Hapus Relasi (`ON DELETE RESTRICT`)** | ![Proteksi Relasi Hapus](./dokumentasi/06_proteksi_relasi_hapus_kandidat.png) |
| **7. Hasil Hapus Kandidat** | ![Hasil Hapus Kandidat](./dokumentasi/07_hasil_hapus_kandidat.png) |

### 2. Modul Jadwal Interview
| Tahap | Tangkapan Layar |
| :--- | :--- |
| **8. Daftar Jadwal Interview Awal** | ![Daftar Jadwal Awal](./dokumentasi/08_daftar_jadwal_awal.png) |
| **9. Form Tambah Jadwal Interview** | ![Form Tambah Jadwal](./dokumentasi/09_form_tambah_jadwal.png) |
| **10. Hasil Tambah Jadwal Interview** | ![Hasil Tambah Jadwal](./dokumentasi/10_hasil_tambah_jadwal.png) |
| **11. Form Ubah Jadwal Interview** | ![Form Edit Jadwal](./dokumentasi/11_form_edit_jadwal.png) |
| **12. Hasil Ubah Jadwal Interview** | ![Hasil Edit Jadwal](./dokumentasi/12_hasil_edit_jadwal.png) |
| **13. Hasil Hapus Jadwal Interview** | ![Hasil Hapus Jadwal](./dokumentasi/13_hasil_hapus_jadwal.png) |
