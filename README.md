# CI4_Project_0013

Integrasi template dashboard admin **AdminLTE 4** (Bootstrap 5) ke dalam struktur Views **CodeIgniter 4** menggunakan fitur View Layouts.

## Identitas

- Nama: Nera Nur Afni Mainita
- NIM: 25.230.0013
- Program Studi: Sistem Informasi
- Kampus: Institut Widya Pratama

## Fitur

- Layout modular di `app/Views/layout/`:
  - `header.php` (tag `<head>` dan pemanggilan CSS)
  - `sidebar.php` (menu navigasi samping)
  - `topbar.php` (navbar atas dan profil user)
  - `footer.php` (copyright dan pemanggilan JS)
  - `main.php` (kerangka utama dengan `$this->renderSection('content')`)
- 2 halaman dinamis yang mewarisi layout utama (`$this->extend('layout/main')`):
  - Dashboard (`app/Views/dashboard.php`)
  - Profil Mahasiswa (`app/Views/profil.php`)
- Routing di `app/Config/Routes.php` sehingga halaman dapat diakses tanpa `index.php` di URL.
- Aset statis AdminLTE di `public/assets/` (`dist`, `img`, `vendor`).
- Tampilan responsif, termasuk di layar HP.

## Routing

| URL | Controller | Halaman |
|---|---|---|
| `/` | `Dashboard::index` | Dashboard |
| `/profil` | `Profil::index` | Profil Mahasiswa |

## Cara menjalankan

1. Clone repositori ini, lalu masuk ke foldernya.
2. Instal dependensi:
   ```bash
   composer install
   ```
3. Salin file environment:
   ```bash
   copy env .env
   ```
   Lalu atur isi `.env`:
   ```
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'
   ```
4. Jalankan server:
   ```bash
   php spark serve
   ```
5. Buka di browser:
   - Dashboard: `http://localhost:8080/`
   - Profil: `http://localhost:8080/profil`

## Teknologi

- CodeIgniter 4.7.7
- PHP 8.2
- AdminLTE 4 (Bootstrap 5.3)
- Bootstrap Icons
- OverlayScrollbars
