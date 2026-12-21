<div align="center">

# ContentFlux API

**A role-based content platform backend: admins publish blogs, readers get a personal feed that tracks what they have already seen.**

[![Tests](https://github.com/abhinand-codes/contentflux-backend/actions/workflows/tests.yml/badge.svg)](https://github.com/abhinand-codes/contentflux-backend/actions/workflows/tests.yml)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white)
![Sanctum](https://img.shields.io/badge/Auth-Sanctum-2C5364?style=flat-square)
![RBAC](https://img.shields.io/badge/Access-RBAC-4FC08D?style=flat-square)

Frontend: [contentflux-frontend](https://github.com/abhinand-codes/contentflux-frontend) (Vue 3)

</div>

## Features

- **Role-based access control:** a `Role` model plus a custom `role:admin` / `role:user` middleware (`RoleMiddleware`) guard separate route groups.
- **Separate admin and reader APIs:** admin blog management and a dashboard, and a reader feed split into *unseen* and *seen* blogs.
- **View tracking:** `BlogUserView` records which reader has seen which blog.
- **Policies and validation:** `BlogPolicy` and dedicated Form Requests for create, update and status toggle.
- **Layered code:** Controller → Service → Repository (`BlogService`, `UserBlogService`, `BlogRepository`).

## API

| Audience | Method | Endpoint |
|---|---|---|
| Public | `POST` | `/api/register`, `/api/login` |
| Any user | `GET` | `/api/me` |
| Reader | `GET` | `/api/user/unseen-blogs`, `/api/user/seen-blogs` |
| Reader | `GET`, `POST` | `/api/blogs/{blog}`, `/api/blogs/{blog}/view` |
| Admin | `GET` | `/api/admin/dashboard` |
| Admin | `GET/POST/PUT/DELETE` | `/api/admin/blogs` |
| Admin | `PATCH` | `/api/admin/blogs/{blog}/status` |

## Run locally

```bash
git clone https://github.com/abhinand-codes/contentflux-backend.git
cd contentflux-backend
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate
php artisan serve
```

## Tests

```bash
php artisan test
```

19 tests (16 feature, 3 unit) cover registration and login, token-protected routes, the admin/reader role split (403s both ways), admin blog create/update/publish/soft-delete, the dashboard counts, the unseen/seen reader feed, idempotent view tracking, draft visibility, pagination and the blog policy rules. CI runs them on PHP 8.2, 8.3 and 8.4.

## Roadmap

- Pagination and search on the blog feeds
