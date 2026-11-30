# Student and Course Management

Simple student and course management web app.

- **Framework:** Laravel 13, PHP 8.3+
- **Database:** SQLite (migrations for `students` and `courses`)
- **Web:** Blade pages — list, create, view, edit, delete for students and courses
- **API:** JSON CRUD for `/api/students` and `/api/courses` (`routes/api.php`)
- **Validation:** Form Requests — required fields, unique student email, valid course details (duration ≥ 1, fee ≥ 0, difficulty Easy/Medium/Hard)
- **Tests:** PHPUnit feature tests for the API

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000 — redirects to the student list.

## Web routes

| Method | URI | Action |
|---|---|---|
| GET | /students | List students |
| GET | /students/create | Create form |
| POST | /students | Store |
| GET | /students/{student} | View |
| GET | /students/{student}/edit | Edit form |
| PUT/PATCH | /students/{student} | Update |
| DELETE | /students/{student} | Delete |
| | | Same set for /courses |

## API

Header on all requests: `Accept: application/json`

| Method | URI | Success |
|---|---|---|
| GET | /api/students | 200, list |
| POST | /api/students | 201 |
| GET | /api/students/{id} | 200, 404 if missing |
| PUT/PATCH | /api/students/{id} | 200 |
| DELETE | /api/students/{id} | 204 |
| | | Same set for /api/courses |

Student body:
```json
{"name":"Ram Kumar","email":"ram@example.com","phone":"9800000000","address":"Biratnagar","date_of_birth":"2004-05-10"}
```

Course body:
```json
{"name":"Web Development","description":"Laravel basics","duration":12,"fee":15000,"difficulty":"Medium","is_active":true}
```

Invalid data returns `422` with validation errors.

## Tests

```bash
php artisan test
```
