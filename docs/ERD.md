# Entity Relationship Diagram (ERD) — SIMMES

Dokumen ini memuat rancangan arsitektur basis data final untuk **SIMMES** (*Sistem Informasi Monitoring & Maintenance Mesin*), mencakup diagram relasi visual (Mermaid), kamus data komprehensif, batasan referensial (*foreign keys & constraints*), serta alur bisnis siklus pemeliharaan mesin.

---

## 1. Diagram ERD Visual (Crow's Foot Notation)

```mermaid
erDiagram
    %% ==========================================
    %% RELASI ANTAR ENTITAS BASIS DATA SIMMES
    %% ==========================================

    USERS ||--o{ USERS : "menyetujui (approved_by)"
    USERS ||--o{ TICKETS : "melaporkan (reporter_id)"
    USERS ||--o{ TICKETS : "menangani (technician_id)"
    USERS ||--o{ TICKET_LOGS : "mencatat (user_id)"
    USERS ||--o{ MAINTENANCE_SCHEDULES : "merawat (technician_id)"

    MACHINES ||--o{ TICKETS : "mengalami kerusakan (machine_id)"
    MACHINES ||--o{ MAINTENANCE_SCHEDULES : "dijadwalkan rutin (machine_id)"

    TICKETS ||--o{ TICKET_MEDIA : "memiliki bukti (ticket_id)"
    TICKETS ||--o{ TICKET_LOGS : "memiliki riwayat (ticket_id)"
    TICKETS ||--o| MAINTENANCE_SCHEDULES : "terhubung eskalasi (ticket_id)"

    %% ==========================================
    %% STRUKTUR ENTITAS & ATRIBUT
    %% ==========================================

    USERS {
        bigint id PK "Auto Increment"
        string nik UK "NIK (MGR001 / TEK001) untuk login"
        string name "Nama Lengkap Pengguna"
        string email UK "Alamat Email Akun"
        string password "Password Terenkripsi (Hash)"
        string role "Role: manajemen | teknisi"
        string status "Status: pending | aktif | ditolak"
        string department "Departemen (Maintenance, Produksi)"
        string bagian "Bagian / Spesialisasi Kerja"
        string job_title "Jabatan / Posisi Pengguna"
        string work_location "Area Penempatan Kerja"
        string whatsapp "Nomor WhatsApp untuk Notifikasi"
        bigint approved_by FK "ID Manager yang menyetujui akun"
        timestamp approved_at "Waktu persetujuan akun"
        string remember_token "Token Remember Me Auth"
        timestamp created_at "Waktu pendaftaran"
        timestamp updated_at "Waktu pembaruan data"
    }

    MACHINES {
        bigint id PK "Auto Increment"
        string code UK "Kode unik mesin (MSN-001, MTR-002)"
        string name "Nama / Label Aset Mesin"
        string category "Kategori (Produksi, Utilitas, dsb)"
        string model "Model / Tipe Spesifikasi"
        string serial_number "Nomor Seri Pabrikan"
        date purchase_date "Tanggal Pengadaan / Pembelian"
        string location "Lokasi Penempatan Pabrik"
        string condition "Kondisi Fisik Mesin"
        smallint maintenance_interval_months "Siklus servis berkala (default: 3 bulan)"
        string status "Status: aktif | dilaporkan | diproses | nonaktif"
        date last_service_at "Tanggal servis tuntas terakhir"
        json media "Dokumentasi visual awal aset mesin"
        timestamp created_at "Waktu registrasi mesin"
        timestamp updated_at "Waktu pembaruan data"
    }

    TICKETS {
        bigint id PK "Auto Increment"
        string code UK "Kode Tiket (TK-0101, TK-0102)"
        bigint machine_id FK "Relasi ke Mesin yang rusak"
        bigint reporter_id FK "Relasi ke Pengguna pelapor"
        bigint technician_id FK "Relasi ke Teknisi bertugas"
        string type "Jenis: insiden | rutin"
        text complaint "Deskripsi kendala / gejala kerusakan"
        string urgency "Tingkat urgensi: rendah | sedang | tinggi"
        string status "Status: dilaporkan | ditugaskan | diproses | selesai"
        tinyint progress "Persentase SOP (0, 25, 50, 75, 100%)"
        string action "Tindakan perbaikan yang dilakukan"
        string spareparts "Suku cadang / pelumas yang diganti"
        datetime due_at "Batas SLA penyelesaian (Jatuh tempo)"
        datetime started_at "Waktu teknisi mulai bekerja"
        datetime finished_at "Waktu perbaikan diselesaikan"
        timestamp created_at "Waktu tiket dilaporkan"
        timestamp updated_at "Waktu perubahan tiket"
    }

    TICKET_MEDIA {
        bigint id PK "Auto Increment"
        bigint ticket_id FK "Relasi ke Tiket Perbaikan"
        string phase "Fase: report | before | after"
        string kind "Jenis file: photo | video"
        string path "Alamat penyimpanan berkas di storage"
        timestamp created_at "Waktu unggah media"
        timestamp updated_at "Waktu pembaruan data"
    }

    TICKET_LOGS {
        bigint id PK "Auto Increment"
        bigint ticket_id FK "Relasi ke Tiket Perbaikan"
        bigint user_id FK "Aktor yang memicu pembaruan status"
        string label "Label status (Dilaporkan, Diproses, dsb)"
        text note "Catatan histori / kronologi"
        timestamp created_at "Waktu pencatatan log audit"
        timestamp updated_at "Waktu pembaruan data"
    }

    MAINTENANCE_SCHEDULES {
        bigint id PK "Auto Increment"
        bigint machine_id FK "Relasi ke Mesin yang dirawat"
        bigint technician_id FK "Relasi ke Teknisi yang ditugaskan"
        bigint ticket_id FK "Relasi ke Tiket jika dieskalasi"
        string type "Jenis pemeliharaan: rutin | insiden"
        string task "Uraian tugas checklist perawatan"
        string interval_label "Label siklus servis (e.g. 3 bulan)"
        smallint interval_months "Periode bulan untuk auto-rescheduling"
        date due_date "Tanggal jatuh tempo pelaksanaan"
        string due_time "Jam pelaksanaan WIB (default: 09:00)"
        tinyint progress "Progres perawatan (0 - 100%)"
        string status "Status: terjadwal | dikerjakan | selesai"
        string spareparts "Bahan / suku cadang perawatan"
        text notes "Catatan hasil pemeriksaan & checklist"
        string before_path "Foto bukti sebelum perawatan"
        string after_path "Foto bukti sesudah perawatan"
        date completed_at "Tanggal pekerjaan selesai"
        timestamp created_at "Waktu jadwal dibuat"
        timestamp updated_at "Waktu jadwal diperbarui"
    }
```

---

## 2. Kamus Data Rinci (Data Dictionary)

### A. Tabel `users` (Pengguna & Hak Akses)
Tabel utama untuk autentikasi dan otorisasi pengguna aplikasi. Mendukung dua peran (*Role*): **Manajemen/Supervisor** dan **Teknisi Lapangan**, serta sistem verifikasi akun (*Approval Workflow*).

| Nama Kolom | Tipe Data | Nullable | Nilai Standar | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto | **Primary Key** |
| `name` | `VARCHAR(255)` | Tidak | - | Nama lengkap pegawai |
| `nik` | `VARCHAR(30)` | Ya | `NULL` | **Unique Key**. Nomor Induk Karyawan (`MGR001`, `TEK001`) digunakan sebagai pengenal utama saat login |
| `email` | `VARCHAR(255)` | Ya | `NULL` | **Unique Key**. Alamat surat elektronik pegawai |
| `password` | `VARCHAR(255)` | Tidak | - | Password terenkripsi bcrypt/argon |
| `role` | `VARCHAR(20)` | Tidak | `'teknisi'` | Hak akses sistem: `manajemen` atau `teknisi` |
| `status` | `VARCHAR(20)` | Tidak | `'pending'` | Status akun: `pending` (menunggu acc), `aktif`, `ditolak` |
| `department` | `VARCHAR(100)` | Ya | `NULL` | Departemen kerja (e.g. *Maintenance*, *Produksi*, *QC*) |
| `bagian` | `VARCHAR(100)` | Ya | `NULL` | Spesialisasi divisi (e.g. *Mekanik*, *Elektrikal*, *Utilitas*) |
| `job_title` | `VARCHAR(100)` | Ya | `NULL` | Posisi jabatan fungsional |
| `work_location` | `VARCHAR(120)` | Ya | `NULL` | Penempatan area kerja pabrik |
| `whatsapp` | `VARCHAR(25)` | Ya | `NULL` | Nomor kontak WhatsApp format `628xxx` untuk penerima notifikasi otomatis |
| `approved_by` | `BIGINT UNSIGNED` | Ya | `NULL` | **Foreign Key** ke `users.id` (Manajer yang mengaktifkan akun). `ON DELETE SET NULL` |
| `approved_at` | `TIMESTAMP` | Ya | `NULL` | Waktu persetujuan akun diotorisasi |
| `remember_token` | `VARCHAR(100)` | Ya | `NULL` | Token sesi remember-me peramban |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | Waktu akun didaftarkan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | Waktu data akun terakhir diperbarui |

---

### B. Tabel `machines` (Master Data Aset Mesin)
Menyimpan seluruh katalog aset mesin produksi dan mesin utilitas pabrik yang berada di bawah pengawasan SIMMES.

| Nama Kolom | Tipe Data | Nullable | Nilai Standar | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto | **Primary Key** |
| `code` | `VARCHAR(255)` | Tidak | - | **Unique Key**. Kode registrasi unik aset pabrik (e.g. `MSN-001`, `MTR-002`) |
| `name` | `VARCHAR(255)` | Tidak | - | Nama aset mesin (e.g. *Mesin Press 2*, *Motor Pompa Hidrolik*) |
| `category` | `VARCHAR(255)` | Ya | `NULL` | Klasifikasi jenis mesin (*Mesin Produksi*, *Mesin Utilitas*) |
| `model` | `VARCHAR(255)` | Ya | `NULL` | Merek, tipe seri, atau kapasitas pabrikan |
| `serial_number` | `VARCHAR(255)` | Ya | `NULL` | Nomor seri fisik mesin dari manufaktur |
| `purchase_date` | `DATE` | Ya | `NULL` | Tanggal perolehan atau instalasi mesin |
| `location` | `VARCHAR(255)` | Tidak | - | Area penempatan mesin di pabrik (*Area Produksi A*, *Workshop*, *Gedung B*) |
| `condition` | `VARCHAR(255)` | Ya | `NULL` | Penilaian kondisi mesin (*Baik*, *Cukup*, *Kritis*) |
| `maintenance_interval_months` | `SMALLINT UNSIGNED` | Tidak | `3` | Periode berulang siklus servis preventif (dalam satuan bulan) |
| `status` | `VARCHAR(255)` | Tidak | `'aktif'` | Status operasional mesin: `aktif`, `dilaporkan`, `diproses`, `nonaktif` |
| `last_service_at` | `DATE` | Ya | `NULL` | Tanggal terakhir kali pemeliharaan tuntas dikerjakan |
| `media` | `JSON` | Ya | `NULL` | Data JSON array berisi foto awal fisik dan spesifikasi mesin |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | Waktu pencatatan mesin |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | Waktu pembaruan informasi mesin |

---

### C. Tabel `tickets` (Tiket Corrective Maintenance / Insiden)
Mencatat seluruh insiden kendala operasional, permintaan perbaikan darurat, serta penugasan teknisi dengan mekanisme *"Siapa Cepat Dia Dapat"*.

| Nama Kolom | Tipe Data | Nullable | Nilai Standar | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto | **Primary Key** |
| `code` | `VARCHAR(255)` | Tidak | - | **Unique Key**. Format penomoran otomatis tiket: `TK-0101`, `TK-0102` |
| `machine_id` | `BIGINT UNSIGNED` | Tidak | - | **Foreign Key** ke `machines.id`. `ON DELETE CASCADE` |
| `reporter_id` | `BIGINT UNSIGNED` | Ya | `NULL` | **Foreign Key** ke `users.id` (Pengguna/Operator pembuat laporan). `ON DELETE SET NULL` |
| `technician_id` | `BIGINT UNSIGNED` | Ya | `NULL` | **Foreign Key** ke `users.id` (Teknisi yang mengklaim/ditugaskan). `ON DELETE SET NULL` |
| `type` | `VARCHAR(255)` | Tidak | `'insiden'` | Tipe tiket: `insiden` (kerusakan mendadak) atau `rutin` |
| `complaint` | `TEXT` | Tidak | - | Uraian keluhan kendala yang dialami mesin di lapangan |
| `urgency` | `VARCHAR(255)` | Tidak | `'sedang'` | Prioritas penanganan: `rendah`, `sedang`, `tinggi` |
| `status` | `VARCHAR(255)` | Tidak | `'dilaporkan'` | Siklus status tiket: `dilaporkan`, `ditugaskan`, `diproses`, `selesai` |
| `progress` | `TINYINT UNSIGNED` | Tidak | `0` | Tahapan SOP teknisi: `0%` (baru), `25%` (foto awal), `50%` (proses), `75%` (foto sesudah), `100%` (tuntas) |
| `action` | `VARCHAR(255)` | Ya | `NULL` | Ringkasan tindakan teknis yang diambil teknisi |
| `spareparts` | `VARCHAR(255)` | Ya | `NULL` | Daftar suku cadang / bahan pelumas yang digunakan |
| `due_at` | `DATETIME` | Ya | `NULL` | Batas waktu SLA penyelesaian target perbaikan |
| `started_at` | `DATETIME` | Ya | `NULL` | Waktu teknisi menekan tombol mulai pekerjaan |
| `finished_at` | `DATETIME` | Ya | `NULL` | Waktu tiket diselesaikan dan diverifikasi tuntas |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | Waktu tiket pertama kali diterbitkan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | Waktu pembaruan status / data tiket |

---

### D. Tabel `ticket_media` (Bukti Foto / Media SOP Lapangan)
Menyimpan berkas visual bukti fisik kerusakan dan pemulihan mesin sebagai syarat verifikasi SOP teknisi.

| Nama Kolom | Tipe Data | Nullable | Nilai Standar | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto | **Primary Key** |
| `ticket_id` | `BIGINT UNSIGNED` | Tidak | - | **Foreign Key** ke `tickets.id`. `ON DELETE CASCADE` |
| `phase` | `VARCHAR(255)` | Tidak | - | Fase SOP foto: `report` (laporan awal), `before` (sebelum diperbaiki), `after` (sesudah diperbaiki) |
| `kind` | `VARCHAR(255)` | Tidak | `'photo'` | Format media: `photo` atau `video` |
| `path` | `VARCHAR(255)` | Tidak | - | Jalur relatif berkas di penyimpanan disk (`storage/app/public/tickets/...`) |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | Waktu berkas diunggah ke sistem |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | Waktu data berkas diperbarui |

---

### E. Tabel `ticket_logs` (Histori Timeline & Jejak Audit)
Merekam setiap perpindahan status dan catatan teknis untuk keperluan audit internal dan transparansi kinerja teknisi.

| Nama Kolom | Tipe Data | Nullable | Nilai Standar | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto | **Primary Key** |
| `ticket_id` | `BIGINT UNSIGNED` | Tidak | - | **Foreign Key** ke `tickets.id`. `ON DELETE CASCADE` |
| `user_id` | `BIGINT UNSIGNED` | Ya | `NULL` | **Foreign Key** ke `users.id` (Aktor pelaku aksi). `ON DELETE SET NULL` |
| `label` | `VARCHAR(255)` | Tidak | - | Label aksi: *Dilaporkan*, *Ditugaskan*, *Mulai Dikerjakan*, *Foto Diunggah*, *Selesai* |
| `note` | `TEXT` | Ya | `NULL` | Uraian catatan tambahan kronologis |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | Waktu pencatatan log histori |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | Waktu perubahan data log |

---

### F. Tabel `maintenance_schedules` (Preventive Maintenance Berkala)
Mengelola jadwal servis berkala mesin pabrik secara terencana guna mencegah kerusakan mendadak (*breakdown prevention*), lengkap dengan checklist dan auto-rescheduling loop.

| Nama Kolom | Tipe Data | Nullable | Nilai Standar | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto | **Primary Key** |
| `machine_id` | `BIGINT UNSIGNED` | Tidak | - | **Foreign Key** ke `machines.id`. `ON DELETE CASCADE` |
| `technician_id` | `BIGINT UNSIGNED` | Ya | `NULL` | **Foreign Key** ke `users.id` (Teknisi yang ditugaskan). `ON DELETE SET NULL` |
| `ticket_id` | `BIGINT UNSIGNED` | Ya | `NULL` | **Foreign Key** ke `tickets.id` (Tiket perbaikan terkait jika terjadi eskalasi kendala). `ON DELETE SET NULL` |
| `type` | `VARCHAR(255)` | Tidak | `'rutin'` | Klasifikasi jadwal: `rutin` atau `insiden` |
| `task` | `VARCHAR(255)` | Tidak | - | Nama tugas checklist pemeliharaan (e.g. *Pengecekan Oli Mesin*, *Kalibrasi Sensor*) |
| `interval_label` | `VARCHAR(255)` | Ya | `NULL` | Keterangan frekuensi servis (e.g. *1 bulan*, *3 bulan*, *6 bulan*) |
| `interval_months` | `SMALLINT UNSIGNED` | Ya | `NULL` | Angka bulan siklus yang dipakai untuk menghitung otomatis tanggal jatuh tempo berikutnya |
| `due_date` | `DATE` | Tidak | - | Tanggal jatuh tempo pelaksanaan perawatan |
| `due_time` | `VARCHAR(10)` | Ya | `'09:00'` | Waktu pelaksanaan dalam format `HH:mm` WIB |
| `progress` | `TINYINT UNSIGNED` | Tidak | `0` | Progres perawatan (0% hingga 100%) |
| `status` | `VARCHAR(255)` | Tidak | `'terjadwal'` | Status pelaksanaan: `terjadwal`, `dikerjakan`, `selesai` (UI: `terlambat` jika lewat tanggal) |
| `spareparts` | `VARCHAR(255)` | Ya | `NULL` | Catatan suku cadang / oli yang diganti saat pemeliharaan |
| `notes` | `TEXT` | Ya | `NULL` | Catatan teknis hasil checklist dan verifikasi kelayakan mesin |
| `before_path` | `VARCHAR(255)` | Ya | `NULL` | Path foto kondisi awal mesin sebelum diservis |
| `after_path` | `VARCHAR(255)` | Ya | `NULL` | Path foto kondisi mesin sesudah tuntas dirawat |
| `completed_at` | `DATE` | Ya | `NULL` | Tanggal riil pekerjaan diselesaikan oleh teknisi |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | Waktu jadwal diterbitkan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | Waktu pembaruan data jadwal |

---

## 3. Matriks Relasi, Kardinalitas, & Aturan Integritas

| Entitas Asal (Parent) | Kardinalitas | Entitas Tujuan (Child) | Foreign Key | Aksi Hapus (On Delete) | Logika Bisnis & Makna Relasi |
| :--- | :---: | :--- | :--- | :---: | :--- |
| `users` | `1 : 0..*` | `users` | `approved_by` | `SET NULL` | Manajer mengesahkan akun pengguna baru. Jika akun manajer dihapus, data akun yang disetujui tetap utuh. |
| `users` | `1 : 0..*` | `tickets` | `reporter_id` | `SET NULL` | Pengguna melaporkan tiket kerusakan mesin. |
| `users` | `1 : 0..*` | `tickets` | `technician_id` | `SET NULL` | Teknisi mengklaim/ditugaskan menangani tiket perbaikan. |
| `users` | `1 : 0..*` | `ticket_logs` | `user_id` | `SET NULL` | Pengguna/Teknisi yang melakukan aktivitas pada jejak audit tiket. |
| `users` | `1 : 0..*` | `maintenance_schedules` | `technician_id` | `SET NULL` | Teknisi ditugaskan melaksanakan pemeliharaan preventif mesin. |
| `machines` | `1 : 0..*` | `tickets` | `machine_id` | `CASCADE` | Mesin menjadi objek kerusakan. Jika mesin dihapus, seluruh riwayat tiket mesin ikut dihapus. |
| `machines` | `1 : 0..*` | `maintenance_schedules` | `machine_id` | `CASCADE` | Mesin memiliki jadwal servis berkala. Jika mesin dihapus, jadwal servisnya otomatis terhapus. |
| `tickets` | `1 : 0..*` | `ticket_media` | `ticket_id` | `CASCADE` | Tiket memiliki dokumentasi foto/video (fase report, before, after). |
| `tickets` | `1 : 0..*` | `ticket_logs` | `ticket_id` | `CASCADE` | Tiket memiliki rangkaian histori kronologis (*audit trail*). |
| `tickets` | `1 : 0..1` | `maintenance_schedules` | `ticket_id` | `SET NULL` | Hubungan opsional saat pekerjaan preventif menemukan kerusakan berat sehingga diekalasi menjadi tiket darurat. |

---

## 4. Alur Bisnis & Siklus Hidup Entitas (*State Transitions*)

### A. Siklus Tiket Perbaikan (*Corrective Maintenance*)
```text
[Laporan Baru] ──────> status: 'dilaporkan' (Progress: 0%)
                           │
                           ▼ (Notifikasi Siaran WhatsApp Dikirim)
[Teknisi Klaim] ────> status: 'ditugaskan'  (Progress: 0%)
                           │
                           ▼ (Teknisi Unggah Foto Bukti Sebelum)
[Mulai Servis] ─────> status: 'diproses'    (Progress: 25% ──> 50%)
                           │
                           ▼ (Teknisi Unggah Foto Bukti Sesudah & Suku Cadang)
[Tahap Selesai] ────> Progress: 75%
                           │
                           ▼ (Konfirmasi Selesai & Validasi Mesin Kembali Normal)
[Tuntas] ───────────> status: 'selesai'    (Progress: 100%)
                           │
                           └─> Mesin kembali status: 'aktif' & mencatat last_service_at
```

### B. Siklus Pemeliharaan Berkala (*Preventive Maintenance & Auto-Reschedule*)
```text
[Jadwal Terbit] ────> status: 'terjadwal' (due_date ditentukan)
                           │
                           ▼ (Scheduler otomatis mengirim pengingat WA: H-7, H-1, Hari-H)
[Pengerjaan] ───────> status: 'dikerjakan' (Unggah foto sebelum/sesudah & notes)
                           │
                           ▼ (Teknisi klik 'Tandai Selesai & Laporkan')
[Selesai Servis] ───> status: 'selesai' (completed_at = now())
                           │
                           ▼ (Trigger Auto-Rescheduling)
[Siklus Baru] ──────> Sistem otomatis menghitung: due_date_berikutnya = now() + interval_months
                      Menerbitkan record baru di maintenance_schedules untuk periode mendatang!
```

---
*Dokumentasi ERD ini disusun berdasarkan skema database final aplikasi SIMMES (Laravel 13 & MySQL).*
