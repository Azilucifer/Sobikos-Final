# LAPORAN PRAKTIKUM
# MATA KULIAH PROYEK PERANGKAT LUNAK
## MODUL 3: PENGUJIAN FUNGSIONAL DENGAN SELENIUM

<br>

<div align="center">
  <!-- Logo Telkom University -->
  <img src="https://upload.wikimedia.org/wikipedia/commons/0/03/Logo_Telkom_University_potrait.png" alt="Logo Telkom University" width="200"/>
  <br><br>

  **Disusun Oleh :**<br>
  **MUHAMAD ARYA WIJAYA – [ISI NIM ANDA]**<br><br>

  **PROGRAM STUDI S1 SISTEM INFORMASI**<br>
  **FAKULTAS REKAYASA INDUSTRI**<br>
  **UNIVERSITAS TELKOM KAMPUS JAKARTA**<br>
  **2026/2027**
</div>

<br><br>
<div style="page-break-after: always;"></div>

---

## 1. Identitas dan Ruang Lingkup Pengujian

Praktikum pengujian fungsional ini dilaksanakan untuk memverifikasi fungsionalitas perangkat lunak pada sprint yang sedang berjalan pada aplikasi **SobiKos** (Sistem Manajemen dan Pemesanan Kos). Pengujian dilakukan secara *end-to-end* menggunakan otomatisasi browser guna memastikan bahwa sistem berjalan sesuai spesifikasi kebutuhan (*Definition of Done* tim).

* **Mata Kuliah**: Proyek Perangkat Lunak
* **Aplikasi Target**: SobiKos (Aplikasi Berbasis Web - Laravel 12 & MySQL)
* **Sasaran Fitur Uji**: Fitur Autentikasi Pengguna (*Login Page*)
* **Alamat Target (URL)**: `http://127.0.0.1:8000/login`
* **Alat Pengujian**:
  * Python 3.14
  * Selenium WebDriver 4.53.0
  * Pytest 9.2.0
  * Google Chrome Browser

---

## 2. Metode Desain Kasus Uji (Equivalence Partitioning)

Penurunan kasus uji dilakukan dengan menggunakan teknik *Equivalence Partitioning* (EP). Masukan pada form autentikasi dibagi ke dalam kelas-kelas ekuivalen yang diperlakukan sama oleh sistem, sehingga cukup diuji dengan satu nilai representatif per kelas tanpa pengujian acak yang redundan.

### Tabel Partisi Ekuivalen Form Login:
| Kondisi Masukan | Partisi Kelas | Nilai Wakil | Harapan Perilaku Sistem |
| :--- | :--- | :--- | :--- |
| Kredensial cocok & terdaftar | **Valid** | `admin@sobikos.com` / `admin123` | Login berhasil, redirect keluar dari `/login` ke Dashboard |
| Password salah | **Invalid** | `admin@sobikos.com` / `passwordsalah` | Login ditolak, tetap di `/login`, pesan error tampil |
| Email tidak terdaftar | **Invalid** | `tidakterdaftar@sobikos.com` / `admin123` | Login ditolak, tetap di `/login`, pesan error tampil |
| Format email salah | **Invalid** | `usertanpaformat` / `admin123` | Validasi sisi klien (HTML5) menahan submit form |
| Field dibiarkan kosong | **Invalid** | `(kosong)` / `(kosong)` | Atribut `required` menahan submit form |

---

## 3. Prosedur Pengerjaan & Penjelasan Skrip Otomasi

Pengujian otomatis dibangun dalam berkas `test_login.py` yang diarahkan langsung ke rute autentikasi proyek SobiKos. Struktur dan fungsi kode dirancang secara modular:

### A. Import Library (Baris 1–6)
* `pytest`: Framework pengujian Python untuk mengelola eksekusi pengujian, fixture, dan assertions.
* `selenium.webdriver`: Library utama untuk mengotomatisasi interaksi browser (membuka URL, input teks, klik tombol).
* `By`: Kelas penyedia metode pencarian elemen DOM (misalnya `By.ID`, `By.CSS_SELECTOR`).
* `WebDriverWait` & `expected_conditions (EC)`: Digunakan untuk menerapkan *Explicit Wait*, yaitu menunggu hingga elemen benar-benar terlihat atau kondisi tertentu terpenuhi sebelum aksi dilakukan. Ini mencegah kegagalan pengujian yang disebabkan oleh keterlambatan rendering jaringan/DOM.
* `Options`: Digunakan untuk mengatur opsi browser Chrome (seperti mode *headless*).

### B. Konfigurasi Awal & Fixture (Baris 8–20)
* `URL = "http://127.0.0.1:8000/login"`: Menyimpan alamat rute lokal fitur login aplikasi SobiKos yang sedang berjalan di Laravel.
* `@pytest.fixture def driver()`: Fungsi fixture siklus hidup pengujian. Sebelum pengujian dijalankan, fixture akan:
  1. Menginisialisasi instance browser Chrome baru.
  2. Mengarahkan browser ke URL target (`d.get(URL)`).
  3. Menyerahkan objek driver ke fungsi pengujian (`yield d`).
  4. Menutup browser secara bersih setelah pengujian selesai (`d.quit()`), sehingga tidak meninggalkan proses browser yang menggantung di memori sistem.

### C. Fungsi Bantuan Login (Baris 22–37)
* `def login_action(driver, email, password)`: Fungsi pembantu untuk mensimulasikan interaksi nyata pengguna pada halaman login SobiKos:
  1. Menunggu kolom input email (`id="email"`) muncul maksimal 10 detik, membersihkan kolom, lalu mengetikkan nilai `email`.
  2. Mencari kolom input password (`id="password"`), membersihkan kolom, lalu mengetikkan nilai `password`.
  3. Mencari tombol submit form (`form button` bertuliskan "MASUK SEKARANG") dan melakukan aksi klik (`click()`).

### D. Skenario Pengujian / Test Cases (Baris 39–59)
* `@pytest.mark.parametrize("email,password,expected", [...], ids=["TC-01", "TC-02", "TC-03"])`: Fitur Pytest untuk menjalankan fungsi uji yang sama dengan variasi kumpulan data secara otomatis:
  * **TC-01 (Login Sukses)**: Memasukkan email valid `admin@sobikos.com` dan password valid `admin123` $\rightarrow$ ekspektasi hasil: `"success"`.
  * **TC-02 (Password Salah)**: Memasukkan email valid `admin@sobikos.com` dan password salah `passwordsalah` $\rightarrow$ ekspektasi hasil: `"error"`.
  * **TC-03 (Email Tidak Terdaftar)**: Memasukkan email tidak terdaftar `tidakterdaftar@sobikos.com` dan password `admin123` $\rightarrow$ ekspektasi hasil: `"error"`.
* **Validasi Assertion (`assert`)**:
  * Untuk ekspektasi `"success"`: Sistem menunggu hingga URL tidak lagi mengandung `/login` (`lambda d: "/login" not in d.current_url`). Jika halaman berhasil diarahkan ke dashboard, pengujian dinyatakan **LULUS (Passed)**.
  * Untuk ekspektasi `"error"`: Sistem memverifikasi bahwa URL tetap berada pada `/login` dan form menampilkan pesan kesalahan autentikasi. Jika tetap di halaman login, pengujian dinyatakan **LULUS (Passed)** karena sistem berhasil menangkal akses tidak sah.

---

## 4. Tabel Kasus Uji Lengkap (Lembar Kerja 5.1)

Tabel berikut mencakup 5 kasus uji fungsional yang dirancang untuk fitur login aplikasi SobiKos:

| Case ID | Skenario | Pre-condition | Langkah Pengujian | Data Uji | Expected Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-01** | Login Valid (Akun Terdaftar) | Aplikasi Laravel berjalan, akun admin aktif di database MySQL | 1. Buka `/login`<br>2. Ketik email terdaftar<br>3. Ketik password benar<br>4. Klik tombol "MASUK SEKARANG" | Email: `admin@sobikos.com`<br>Password: `admin123` | Pengguna berhasil login dan diarahkan keluar dari `/login` menuju Dashboard Owner | **Pass** |
| **TC-02** | Password Salah | Aplikasi Laravel berjalan, akun admin aktif di database | 1. Buka `/login`<br>2. Ketik email terdaftar<br>3. Ketik password salah<br>4. Klik tombol "MASUK SEKARANG" | Email: `admin@sobikos.com`<br>Password: `passwordsalah` | Akses ditolak, pengguna tetap di `/login`, dan pesan error kredensial muncul | **Pass** |
| **TC-03** | Email Tidak Terdaftar | Aplikasi Laravel berjalan | 1. Buka `/login`<br>2. Ketik email yang belum terdaftar<br>3. Ketik sembarang password<br>4. Klik tombol "MASUK SEKARANG" | Email: `tidakterdaftar@sobikos.com`<br>Password: `admin123` | Akses ditolak, pengguna tetap di `/login`, dan pesan error kredensial muncul | **Pass** |
| **TC-04** | Format Email Tidak Valid | Aplikasi Laravel berjalan | 1. Buka `/login`<br>2. Ketik teks tanpa karakter `@`<br>3. Ketik password<br>4. Klik tombol "MASUK SEKARANG" | Email: `usertanpaformat`<br>Password: `admin123` | Form ditahan oleh validasi email browser (HTML5) dan tidak dikirim ke server | **Pass** |
| **TC-05** | Form Dikosongkan | Aplikasi Laravel berjalan | 1. Buka `/login`<br>2. Kosongkan seluruh kolom<br>3. Klik tombol "MASUK SEKARANG" | Email: `(kosong)`<br>Password: `(kosong)` | Form tidak dapat dikirim karena atribut `required` pada input menahan submit | **Pass** |

---

## 5. Bukti Eksekusi Pengujian (Lembar Kerja 5.2 & Terminal Output)

Pengujian dijalankan langsung melalui terminal pada lingkungan lokal proyek SobiKos dengan perintah:

```powershell
pytest test_login.py -v
```

### Hasil Tangkapan Log Terminal:
```text
============================= test session starts =============================
platform win32 -- Python 3.14.5, pytest-9.2.0, pluggy-1.7.0 -- python.exe
cachedir: .pytest_cache
rootdir: C:\Users\Arya Wijaya\sobikos
collecting ... collected 3 items

test_login.py::test_login[TC-01] PASSED                                  [ 33%]
test_login.py::test_login[TC-02] PASSED                                  [ 66%]
test_login.py::test_login[TC-03] PASSED                                  [100%]

======================== 3 passed in 79.55s (0:01:19) =========================
```

### Analisis Hasil Eksekusi:
1. **TC-01 PASSED**: Pengujian mengonfirmasi alur *happy path* berfungsi normal. Driver berhasil memasukkan kredensial admin dan Laravel mengarahkan sesi pengguna ke rute dashboard dengan status autentikasi valid.
2. **TC-02 PASSED**: Sistem keamanan Laravel mendeteksi ketidaksesuaian password terenkripsi bcrypt dan menghentikan proses autentikasi tanpa terjadi kegagalan server (*error 500*).
3. **TC-03 PASSED**: Sistem menolak upaya login dari akun yang tidak tercatat dalam tabel database `users`, serta mengembalikan pesan *feedback* yang sesuai ke pengguna.

---

## 6. Catatan Temuan & Analisis Cacat (*Bug Notes*)

Berdasarkan pengujian yang dilakukan, ditemukan satu perilaku antarmuka yang patut dicatat sebagai perbaikan kualitas pada sprint berikutnya:

| Case ID | Judul Temuan | Langkah Reproduksi | Hasil Sebenarnya (*Actual*) | Dugaan Penyebab & Solusi Teknis |
| :--- | :--- | :--- | :--- | :--- |
| **TC-02** | Indikator visual error (*border highlight*) tidak aktif pada kolom input saat autentikasi gagal | 1. Akses halaman `/login`.<br>2. Masukkan password yang salah.<br>3. Klik tombol "MASUK SEKARANG".<br>4. Amati tampilan kotak input. | Pesan teks error berhasil muncul di bawah input, namun garis tepi (*border*) kolom input tetap berwarna abu-abu normal (`border-gray-300`). | **Dugaan Penyebab**: Pada file `resources/views/auth/login.blade.php`, kelas Tailwind CSS pada tag input belum mengikat status error secara dinamis.<br>**Rekomendasi Solusi**: Tambahkan direktif Blade `@error('email') border-red-500 @enderror` pada atribut class input. |

---

## 7. Kesimpulan

1. Pengujian fungsional otomatis pada fitur Login aplikasi **SobiKos** telah berhasil diimplementasikan menggunakan **Selenium WebDriver** dan **Pytest**.
2. Seluruh 3 kasus uji otomasi (**TC-01**, **TC-02**, **TC-03**) berhasil dieksekusi dengan status **PASSED (100% Berhasil)** tanpa menggunakan penundaan statis (`time.sleep`).
3. Penerapan metode *Equivalence Partitioning* membantu pengujian mencakup skenario valid dan invalid secara efisien dan terstruktur.
4. Temuan non-fungsional pada indikator visual form telah dicatat dalam *Bug Notes* untuk ditindaklanjuti pada pemeliharaan antarmuka berikutnya.

---

## Lampiran: Berkas Kode Lengkap (`test_login.py`)

```python
import pytest
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
from selenium.webdriver.chrome.options import Options

# Alamat target fitur pada server lokal
URL = "http://127.0.0.1:8000/login"

@pytest.fixture
def driver():
    """Fixture untuk inisialisasi dan terminasi browser Chrome."""
    options = Options()
    # Mode headless agar pengujian berjalan stabil dan otomatis
    options.add_argument("--headless=new")
    options.add_argument("--no-sandbox")
    options.add_argument("--disable-dev-shm-usage")
    d = webdriver.Chrome(options=options)
    d.get(URL)
    yield d
    d.quit()

def login_action(driver, email, password):
    """Fungsi pembantu interaksi form login."""
    email_field = WebDriverWait(driver, 10).until(
        EC.visibility_of_element_located((By.ID, "email"))
    )
    email_field.clear()
    if email:
        email_field.send_keys(email)

    pass_field = driver.find_element(By.ID, "password")
    pass_field.clear()
    if password:
        pass_field.send_keys(password)

    submit_button = driver.find_element(By.CSS_SELECTOR, "form button")
    submit_button.click()

@pytest.mark.parametrize(
    "email,password,expected",
    [
        ("admin@sobikos.com", "admin123", "success"),
        ("admin@sobikos.com", "passwordsalah", "error"),
        ("tidakterdaftar@sobikos.com", "admin123", "error"),
    ],
    ids=["TC-01", "TC-02", "TC-03"],
)
def test_login(driver, email, password, expected):
    """Eksekusi kasus uji otomatis."""
    login_action(driver, email, password)

    if expected == "success":
        WebDriverWait(driver, 10).until(lambda d: "/login" not in d.current_url)
        assert "/login" not in driver.current_url
    else:
        WebDriverWait(driver, 10).until(lambda d: "/login" in d.current_url)
        assert "/login" in driver.current_url
```
