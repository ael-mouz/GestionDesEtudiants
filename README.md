# Student Management System (Gestion des Etudiants)

Final year project (PFE) for managing students, programs (filières), enrollments, modules and exam grades (EFM).

The repository holds two Laravel 10 applications that share **the same database schema and the same business rules**:

| App | Folder | What it is | Auth |
| --- | --- | --- | --- |
| **V1 – REST API** | [`V1_API`](V1_API) | JSON API meant to be used by a separate front end. Interactive docs at `/docs/api`. | Laravel Passport (Bearer token) |
| **V2 – Web app** | [`V2_VIEWS`](V2_VIEWS) | Blade + Bootstrap 5 admin interface with two looks: a modern sidebar UI and the classic top-navbar UI. | Session login |

Both apps can point at the same database, so a student created in the web app shows up in the API and the other way around.

## Features

- **Etudiants (students):** CRUD, photo and PDF CV upload, search by name, CNE or email, filter by filière.
- **Filières (programs):** CRUD with a capacity (*effectif*). Enrollment is refused when a filière is full.
- **Inscriptions (enrollments):** a student can be enrolled once per filière.
- **Modules:** each module belongs to a filière and has a coefficient.
- **Notes EFM (grades):** grades out of 20. A grade can only be added if the student is enrolled in the module's filière.
- **Results:**
  - **PV** of a filière: notes per module, weighted average, rank and decision (*Admis* at 10/20 or more).
  - **General average** per filière, **transcript** per student, and a **dashboard** with totals and pass rate.

## Data model

```
filieres (id, codefiliere, libelle, effectif)
etudiants (id, cne, nom, prenom, email, ville, datenaissance, photo, cv)
inscriptions (id, etudiant_id → etudiants, filiere_id → filieres, dateinscription)
modules (id, filiere_id → filieres, codemodule, libellemodule, coef)
efms (id, etudiant_id → etudiants, module_id → modules, note)
```

Migrations, models, validation rules (`app/Services/Regles.php`), business rules (`app/Services/GestionService.php`), results (`app/Services/ResultatService.php`) and the demo seeder are **identical files in both apps**. If you change one, copy it to the other app.

## Requirements

- PHP 8.1 – 8.3 with `pdo_pgsql` (or `pdo_mysql` / `pdo_sqlite`), `gd`, `zip`
- Composer 2
- PostgreSQL, MySQL or SQLite

## Running locally

Repeat for each app (`V1_API` and `V2_VIEWS`):

```bash
cd V2_VIEWS            # or V1_API
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # default local database is SQLite
php artisan migrate --seed
php artisan storage:link
php artisan serve                # http://127.0.0.1:8000
```

For the API, also run once:

```bash
php artisan passport:keys
php artisan app:passport-setup   # creates the personal access client
```

To use PostgreSQL or MySQL instead, set `DB_CONNECTION` and either `DATABASE_URL` or the `DB_HOST`, `DB_DATABASE`, … variables in `.env`.

**Demo account (both apps):** `admin@example.com` / `password`

### Tests

```bash
php artisan test
```

## Using the API

1. `POST /api/login` with `email` and `password`. The response contains `success.token`.
2. Send `Authorization: Bearer <token>` and `Accept: application/json` on every other request.

| Method | Endpoint | Description |
| --- | --- | --- |
| POST | `/api/register`, `/api/login` | Create an account / get a token |
| GET | `/api/profile` · POST `/api/logout` | Current user / revoke token |
| CRUD | `/api/etudiant` | Students (`?search=`, `?filiere_id=`). Send `multipart/form-data` for `photo` and `cv`; to update with files use `POST` + `_method=PUT`. |
| CRUD | `/api/filiere/{codefiliere}` | Filières, addressed by code (for example `/api/filiere/DDOFS`) |
| CRUD | `/api/inscription` | Enrollments (`?etudiant_id=`, `?filiere_id=`) |
| CRUD | `/api/module` | Modules (`?filiere_id=`) |
| CRUD | `/api/efm` | Grades (`?etudiant_id=`, `?module_id=`, `?filiere_id=`) |
| GET | `/api/pv/{codefiliere}` | PV of a filière |
| GET | `/api/mg` | General average per filière |
| GET | `/api/releve/{etudiant}` | Transcript of a student |
| GET | `/api/dashboard` | Totals, general average and pass rate |

Validation errors return **422** with an `errors` object. The full OpenAPI description is served at `/docs/api` (UI) and `/docs/api.json`, which you can import into Postman or use to generate a typed client for a front end.

## Deployment (Render + Neon)

- **Database:** one [Neon](https://neon.tech) PostgreSQL database shared by both apps.
- **Apps:** two Docker web services on [Render](https://render.com), described in [`render.yaml`](render.yaml). Each app folder has its own `Dockerfile` and `docker/start.sh`, which runs migrations, creates the Passport client (API) and seeds the demo data on the first deploy only.

Environment variables to set on Render:

| Variable | Both apps | Notes |
| --- | --- | --- |
| `APP_KEY` | ✓ | `php artisan key:generate --show` |
| `APP_ENV=production`, `APP_DEBUG=false`, `LOG_CHANNEL=stderr` | ✓ | |
| `DB_CONNECTION=pgsql`, `DATABASE_URL` | ✓ | Neon connection string with `?sslmode=require` |
| `PASSPORT_PRIVATE_KEY`, `PASSPORT_PUBLIC_KEY` | API | Keeps tokens valid across restarts |
| `CORS_ALLOWED_ORIGINS` | API | Comma-separated front-end origins, `*` by default |
| `APP_DEMO_HINT=true` | Web | Shows the demo account on the login page |
| `APP_UI` | Web | Default interface: `modern` (sidebar) or `classic` (original top navbar). Users can switch from the menu. |

> Render's free plan has no persistent disk, so uploaded photos and CVs are lost when a service restarts. For permanent uploads, attach a Render disk or use an S3-compatible bucket.

## Tech stack

Laravel 10 · PHP 8.2 · Laravel Passport · Scramble (OpenAPI docs) · Bootstrap 5 · PostgreSQL (Neon) · Docker · Render
