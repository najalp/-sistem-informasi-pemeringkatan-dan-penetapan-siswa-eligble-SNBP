# Arsitekturnya Sistem

## 1. Overview Sistem

Sistem **Sistem Informasi Peneringkatan dan Penetapan Siswa Eligible SNBP** adalah aplikasi berbasis web yang dirancang untuk mengotomatiskan proses pemeringkatan dan penetapan siswa yang layak (eligible) dalam program SNBP. Sistem ini terdiri dari beberapa komponen utama yang bekerja berdampingan untuk memproses data siswa, menghitung skor kelayakan, dan menampilkan ranking.

Arsitektur ini mengikuti pendekatan **client-server** dengan pembagian tanggung jawab yang jelantara antara antarmuka pengguna, logika bisnis, perhitungan ilmiah, dan penyimpanan data.

---

## 2. Komponen Sistem

### 2.1. Frontend (Presentation Layer)
- **Teknologi**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap 5 (untuk komponen UI dan responsivitas)
- **Fungsi**: Merepresentasikan antarmuka pengguna, menangani input form, menampilkan hasil ranking dan laporan.
- **Browser**: Menjalankan di semua browser modern (Chrome, Firefox, Safari, Edge).

### 2.2. Backend (Business Logic Layer)
- **Teknologi**: PHP 8.x
- **Pattern**: Model-View-Controller (MVC) sederhana
- **Fungsi**:
  - Menangani permintaan HTTP dari frontend
  - Otentikasi dan otorisasi sesi pengguna
  - Validasi input data
  - Koordinasi pemanggilan script Python perhitungan
  - Manajemen database dan operasi CRUD
  - Generasi laporan (CSV/PDF)

### 2.3. Python Calculation Engine (Computation Layer)
- **Teknologi**: Python 3.x (script terpisah)
- **Fungsi**: Menjalankan algoritma perhitungan skor kelayakan siswa berdasarkan rumus matematis dan bobot kriteria.
- **Metode komunikasi**: Dipanggil dari PHP melalui `shell_exec()` atau `proc_open()` dengan argumen berupa string JSON.
- **Location**: Disimpan di direktur root web server (misal: `/var/www/calculate_eligibility.py`).

### 2.4. Database (Data Persistence Layer)
- **Teknologi**: MySQL / MariaDB
- **Fungsi**: Menyimpan data entitas sistem:
  - Akun pengguna (users)
  - Data siswa beserta skor (students)
  - Konfigurasi kriteria perhitungan (criteria)
  - Log riwayat perhitungan (calculation_logs)

---

## 3. Alur Data (Data Flow)

### 3.1. Alur Input Data Siswa dan Perhitungan

```mermaid
flowchart TD
    A[Pengguna Mengakses Halaman Login] --> B[Authentikasi PHP Session]
    B -->|Sukses| C[Halaman Dashboard]
    C -->|Klik "Input Data Siswa"| D[Form Input Data Siswa]
    D -->|Submit Form| E[PHP Receive POST Data]
    E -->|Validasi Input| F[Konversi ke Format JSON]
    F -->|Panggil Python| G[Shell Exec: python3 calculate_eligibility.py]
    G -->|Kembalikan JSON| H[PHP Terima Hasil]
    H -->|Simpan ke DB| I[Tabel: students + calculation_logs]
    I -->|Redirect| J[Halaman Ranking dengan Data Terbaru]
```

### 3.2. Alur Pengelolaan Kriteria

```mermaid
flowchart TD
    A[Admin/Mengakses Kelola Kriteria] --> B[Form Edit Bobot Kriteria]
    B -->|Submit| C[PHP Update Tabel criteria]
    C -->|Refresh| D[API /api/criteria Mengembalikan Bobot Terbaru]
    D -->|Digunakan oleh| E[Semua Perhitungan Selanjutnya]
```

### 3.3. Alur Ranking & Laporan

```mermaid
flowchart TD
    A[Halaman Ranking] --> B[PHP SELECT Dari Tabel students]
    B -->|ORDER BY total_skor DESC| C[Tampilan Tabel Ranking Terurut]
    C -->|Pilih Export| D[PHP Generate CSV/PDF]
    D -->|Download| E[File Lokal]
```

---

## 4. Desain Database (Schema Ringkas)

Tabel-tabel utama dalam database MySQL/MariaDB:

| Tabel | Kolom Penting | Tipe |
|-------|---------------|------|
| **users** | `id`, `username`, `password`, `role` | PK, VARCHAR, VARCHAR, ENUM('admin','guru') |
| **students** | `id`, `nisn`, `nama`, `nilai_ujian`, `nilai_raport`, `total_skor`, `status_eligible` | PK, VARCHAR, VARCHAR, DECIMAL, DECIMAL, DECIMAL, BOOLEAN |
| **criteria** | `id`, `nama_kriteria`, `bobot` | PK, VARCHAR, DECIMAL |
| **calculation_logs** | `id`, `student_id`, `input_data`, `hasil_skor`, `hasil_status` | PK, INT(FK), JSON, DECIMAL, BOOLEAN |

**Relasi**:
- `users` ↔ `students` (via auth session)
- `students` 1:n `calculation_logs` (satu siswa bisa memiliki banyak log perhitungan)
- `criteria` bernilai global yang digunakan semua perhitungan

---

## 5. Endpoint API Internal (PHP)

Meskipun utama berbasis formulir, endpoint berikut tersedia untuk komunikasi internal:

| Endpoint | Method | Deskripsi |
|----------|--------|-----------|
| `/api/calculate` | POST | Menerima JSON data siswa (termasuk bobot kriteria), menjalankan script Python, mengembalikan JSON `{total_skor, status_eligible}` |
| `/api/criteria` | GET | Mendapatkan daftar bobot kriteria dari tabel `criteria` |
| `/api/students` | GET/POST | CRUD operasi data siswa |
| `/api/login` | POST | Validasi kredensial dan pembuatan sesi |

**Contoh Permintaan ke `/api/calculate`:**
```json
{
  "nisn": "1234567890",
  "nama": "John Doe",
  "nilai_ujian": 85,
  "nilai_raport": 90,
  "bobot_ujian": 0.6,
  "bobot_raport": 0.4
}
```

**Respons Python:**
```json
{
  "total_skor": 87.0,
  "status_eligible": true
}
```

---

## 6. Script Python (Arsitektur Komputasi)

Script disimpan sebagai `calculate_eligibility.py` di root web server. Struktur:

```python
#!/usr/bin/env python3
import sys
import json

def hitung_skor(nilai_ujian, nilai_raport, bobot_ujian, bobot_raport):
    total = (nilai_ujian * bobot_ujian) + (nilai_raport * bobot_raport)
    eligible = total >= 70  # Ambang batas kelayakan
    return round(total, 2), eligible

def main():
    input_data = json.loads(sys.argv[1]) if len(sys.argv) > 1 else {}
    nilai_ujian = float(input_data.get("nilai_ujian", 0))
    nilai_raport = float(input_data.get("nilai_raport", 0))
    bobot_ujian = float(input_data.get("bobot_ujian", 0.6))
    bobot_raport = float(input_data.get("bobot_raport", 0.4))

    total, eligible = hitung_skor(nilai_ujian, nilai_raport, bobot_ujian, bobot_raport)
    result = {"total_skor": total, "status_eligible": eligible}
    print(json.dumps(result))

if __name__ == "__main__":
    main()
```

**Catatan Penting**: Parameter dikirim sebagai argumen baris perintah (single JSON string) untuk menghindari kerentanan injection shell.

---

## 7. Alur Proses Perhitungan (Step-by-Step)

1. **Pengisi form** memasukkan nilai dan menekan Submit.
2. **PHP menerima data**, melakukan validasi basic (`filter_var()`, cek batas 0-100).
3. **JSON dibuat**: `{ "nilai_ujian": X, "nilai_raport": Y, "bobot_ujian": B1, "bobot_raport": B2 }`.
4. **PHP menjalankan perintah**: `python3 /var/www/calculate_eligibility.py '{json_data}'`.
5. **Output Python terbaca**oleh PHP melalui `shell_exec()`.
6. **PHP menyimpan** `total_skor` dan `status_eligible` ke tabel `students` dan `calculation_logs`.
7. **User diarahkan** ke halaman ranking yang menampilkan data tersebut beserta peringkat otomatis.

---

## 8. Keamanan & Validasi

- **Input Validation**: Semua input dari form divalidasi menggunakan `filter_var()` PHP dan cek batas nilai (0-100).
- **Shell Injection Prevention**: Jalankan script Python dengan parameter berupa string JSON tunggal; hindari evaluasi ekspresi dinamis.
- **Database Security**: Gunakan prepared statements MySQL (PDO atau MySQLi) untuk semua operasi query.
- **Password Security**: Disimpan dengan hash `password_hash()` menggunakan algorithm PASSWORD_DEFAULT.
- **Role-Based Access Control**: Hanya admin yang boleh mengubah kriteria; guru boleh input data dan melihat ranking.
- **XSS Prevention**: Output data di-escape sebelum ditampilkan di HTML; gunakan `htmlspecialchars()`.

---

## 9. Performa & Skalabilitas

- **Batas Performa**: Perhitungan Python harus selesai dalam **≤ 2 detik** untuk batch hingga 500 siswa.
- **Optimasi**:
  - Bobet kriteria disimpan di database dan diakses via API, tidak dibaca dari file setiap kali.
  - Log perhitungan disimpan untuk audit dan debugging, bukan dihitung ulang.
  - Paginasi ranking dengan batas 20 record per halaman (boleh dikonfigurasi).
- **Resource Management**: Script Python bersifat stateless; setiap permintaan pembukaan shell baru. Hindari long-running process di production.

---

## 10. Responsiveness & Aksesibilitas

- **Desktop** (≥ 1024px): Layout sidebar tetap terbuka, kartu statistik dalam grid 3-4 kolom.
- **Tablet** (600px - 1023px): Sidebar disingkat, grid kartu berubah menjadi 2 kolom.
- **Mobile** (< 600px): Sidebar menjadi hamburger menu, grid kartu menjadi 1 kolom per baris.
- **Warna**:
  - Primer: `#2c3e50` (biru tua untuk header/nav)
  - Status "Layak": `#27ae60` (hijau)
  - Status "Tidak Layak": `#e74c3c` (merah)
  - Latar: `#f4f4f4` (abu-abu muda), `#fff` (putih)
- **Kontras**: Warna teks dan background harus memenuhi minimal WCAG Level AA (rasi 4.5:1).

---

## 11. Rencana Deploy & Environment

- **Web Server**: Apache 2.x atau Nginx dengan dukungan PHP 8.x dan mod_rewrite.
- **PHP Extensions**: `php8.0-cli`, `php8.0-mbstring`, `php8.0-json`, `php8.0-mysql` (atau `pdo_mysql`).
- **Python**: `python3` terinstall dengan akses eksekusi dari pengguna web server.
- **Database**: MySQL 8.x atau MariaDB 10.5+.
- **Directory Structure**:
  ```
  /var/www/html/
  ├── index.php (login)
  ├── dashboard.php
  ├── input_siswa.php
  ├── ranking.php
  ├── kelola_kriteria.php
  ├── calculate_eligibility.py
  ├── config.php (DB connection)
  └── assets/ (CSS, JS, images)
  ```

---

## 12. Versi & Tanggal

- **Versi**: 1.0 (Arsitektur Dasar)
- **Tanggal Dibuat**: 28 November 2026
- **Status**: Draft arsitektur, siap dikodekan sesuai spesifikasi PRD dan Design Document.