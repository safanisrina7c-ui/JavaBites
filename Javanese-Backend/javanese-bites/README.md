<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Javanese Bites API

The Laravel backend exposes public, read-only endpoints for the food catalog and
an authenticated admin area for managing the catalog.
The development environment connects to the existing MySQL database configured
for Laragon in `.env`.

Start MySQL in Laragon, then run the backend from `Javanese-Backend\javanese-bites`:

```powershell
php artisan serve
```

Available endpoints:

- `GET /api/kuliners` — paginated catalog (20 items by default, up to 50).
- `GET /api/kuliners?q=gudeg` — search names, descriptions, history, and location.
- `GET /api/kuliners?daerah=Surabaya` — filter by district or province.
- `GET /api/kuliners/{id}` — one food item with its location, recipe, history, and reviews.
- `GET /api/kuliners/slug/{slug}` — find a food item by a name slug.

Recipe details use the active catalog tables: `resep` stores preparation time,
cooking time, and servings; `bahan_kuliner` stores ingredient amounts;
`langkah_resep` stores numbered instructions; and `sejarah_kuliner` adds history
notes. The API also returns ratings and reader reviews from `ulasan`. The recipe
page and story page render those records directly, and the admin recipe form
edits the normalized ingredient and instruction rows.

For example, the frontend can request the catalog with:

```js
const response = await fetch("http://127.0.0.1:8000/api/kuliners?q=gudeg");
if (!response.ok) {
    throw new Error(`Catalog request failed: ${response.status}`);
}
const result = await response.json();
console.log(result.data);
```

The frontend loads shared and page-specific JavaScript from
`Javanese-Frontend\Java-Script` and stylesheets from `Javanese-Frontend\CSS`.
Serve the workspace with VS Code Live Server on port 5501, then open
`http://127.0.0.1:5501/Javanese-Frontend/beranda.html`. The shared `api.js`
calls the Laravel API at `http://127.0.0.1:8000`; run `php artisan serve` from
this backend directory at the same time. Laravel's root URL returns an API
status response, and the application pages are served by the frontend rather
than Laravel. The Google OAuth start and callback routes remain on Laravel.
The API reads the existing `kuliner`, `resep`, `bahan_kuliner`,
`langkah_resep`, `sejarah_kuliner`, `ulasan`, `kategori`,
`kota_kabupaten`, and `provinsi` tables. Do not use
`php artisan migrate:fresh`; it can delete database data. CORS is enabled for
the frontend development origins.

### Daftar provinsi dan kota/kabupaten

Halaman `http://127.0.0.1:5501/Javanese-Frontend/jelajahi.html` menampilkan semua 100 kota dan
kabupaten di Jawa Timur, Jawa Tengah, dan Jawa Barat, terlepas dari apakah
daerah tersebut memiliki data kuliner. Daftar memakai tabel `provinsi`,
`kota_kabupaten`, dan `kuliner` yang sudah ada; tidak ada tabel baru.

Untuk melengkapi data wilayah yang belum tersedia, jalankan seeder berikut dari
folder backend. Seeder aman dijalankan berulang kali dan tidak menghapus data:

```powershell
php artisan db:seed --class=JavaProvinceDirectorySeeder
```

Setiap daerah menampilkan nama kuliner yang tersedia atau keterangan “Belum ada
data kuliner”.

### Admin access

Admin pages are served by the frontend (`admin-login.html` and `admin.html`).
Admin API routes require a Sanctum token belonging to a user with
`is_admin = true`. Newly registered users are not admins.
The user login page offers Google sign-in and creates a regular account
automatically for a verified Google email. Google sign-in from the admin login
page still requires an existing admin account.

Configure `GOOGLE_CLIENT_ID` and `GOOGLE_CLIENT_SECRET` in `.env`, and register
`http://127.0.0.1:8000/auth/google/callback` as an authorized redirect URI for
the Google OAuth client. The callback exchanges a short-lived code with the
frontend; the access token is not placed in the redirect URL.

After applying migrations with `php artisan migrate`, register an account from
the frontend at `http://127.0.0.1:5501/Javanese-Frontend/register.html`.
Promote that account from the backend terminal:

```powershell
php artisan tinker
```

Then enter the following in Tinker, replacing the email with the registered
account's email:

```php
$user = \App\Models\User::where('email', 'admin@example.com')->firstOrFail();
$user->forceFill(['is_admin' => true])->save();
```

That account can sign in with Google from the admin login page. Keep the Tinker
session private; do not share passwords or `.env` values.

Username/password admin access is stored separately in `admin_logins`; its
`user_id` links to an internal admin user so existing API authorization and
user-related records remain unchanged. Set `ADMIN_USERNAME` and
`ADMIN_PASSWORD` in `.env` to the desired credentials, then run:

```powershell
php artisan migrate
php artisan db:seed --class=AdminLoginSeeder
```

The password is hashed before it is stored. The admin login credentials are
independent of user login credentials.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
