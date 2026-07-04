<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## راه‌اندازی پروژه (ویژگی‌های اضافه‌شده: لاگین/ثبت‌نام، دیتابیس، آپلود فایل)

این پروژه به موارد زیر مجهز شده:

- **ثبت‌نام و ورود کاربران** (`/login` و `/register`) با کامپوننت‌های Livewire.
- هر کاربر فقط **کارهای خودش** را می‌بیند (رابطه‌ی `user_id` روی جدول `todos`).
- امکان **پیوست فایل دلخواه** به هر تسک هنگام ساخت آن، دانلود فایل، و حذف جداگانه‌ی فایل.
- خروج از حساب از طریق دکمه‌ی «خروج» در نوار بالا.

### مراحل نصب

```bash
composer install
cp .env.example .env
php artisan key:generate
```

سپس در فایل `.env` تنظیمات دیتابیس را با اطلاعات خودتان پر کنید (مثلاً MySQL):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todolist
DB_USERNAME=root
DB_PASSWORD=
```

اگر می‌خواهید سریع تست کنید و نیازی به MySQL نیست، می‌توانید از SQLite استفاده کنید:

```
DB_CONNECTION=sqlite
```

و یک فایل خالی بسازید: `touch database/database.sqlite`

سپس مایگریشن‌ها را اجرا کنید:

```bash
php artisan migrate
```

برای اینکه فایل‌های آپلودشده از طریق مرورگر قابل دسترسی باشند (لینک نمادین storage):

```bash
php artisan storage:link
```

در نهایت پروژه را اجرا کنید:

```bash
npm install && npm run build   # یا npm run dev برای حالت توسعه
php artisan serve
```

حالا با مراجعه به `http://localhost:8000` ابتدا باید ثبت‌نام کنید و سپس وارد شوید تا صفحه‌ی تسک‌ها را ببینید.

### فایل‌های اصلی اضافه‌شده

- `app/Livewire/Auth/Login.php`, `app/Livewire/Auth/Register.php`
- `resources/views/livewire/auth/login.blade.php`, `register.blade.php`
- `resources/views/layouts/app.blade.php` (نوار بالا با لینک ورود/ثبت‌نام/خروج)
- `database/migrations/2024_01_01_000000_add_user_id_and_file_to_todos_table.php`
- به‌روزرسانی `app/Livewire/Todos.php` برای فیلتر بر اساس کاربر و آپلود فایل (با `WithFileUploads`)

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

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 2000 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[OP.GG](https://op.gg)**
- **[WebReinvent](https://webreinvent.com/?utm_source=laravel&utm_medium=github&utm_campaign=patreon-sponsors)**
- **[Lendio](https://lendio.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
