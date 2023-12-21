<div align="center">

# 🎓 Student Management System

**Gestion des Etudiants** · final year project (PFE)

Enroll students, record exam notes and print each program's results sheet (PV) with weighted averages, rankings and decisions.

[![Tests](https://github.com/ael-mouz/student-management-system/actions/workflows/tests.yml/badge.svg)](https://github.com/ael-mouz/student-management-system/actions/workflows/tests.yml)
![Laravel 10](https://img.shields.io/badge/Laravel-10-FF2D20?logo=laravel&logoColor=white)
![PHP 8.2](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![React 19](https://img.shields.io/badge/React-19-61DAFB?logo=react&logoColor=black)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-Neon-4169E1?logo=postgresql&logoColor=white)
![Render](https://img.shields.io/badge/Deployed%20on-Render-46E3B7?logo=render&logoColor=black)

[**Web app**](https://gestion-etudiants-web.onrender.com) · [**API docs**](https://gestion-etudiants-api-6gtg.onrender.com/docs/api) · [**React front end**](https://gestion-etudiants-front-ocd0.onrender.com)

<img src="docs/screenshots/web-dashboard.png" alt="Dashboard of the web app" width="900">

</div>

> The live demo runs on Render's free plan. The first request after a quiet period can take up to a minute while the service wakes up.

## Contents

- [Overview](#overview)
- [Features](#features)
- [Screenshots](#screenshots)
- [Architecture](#architecture)
- [Getting started](#getting-started)
- [Using the API](#using-the-api)
- [Deployment](#deployment)
- [Tech stack](#tech-stack)

## Overview

The repository holds three apps that work on **one shared database** with **the same business rules**:

| App | Folder | What it is | Sign-in |
| --- | --- | --- | --- |
| **V1 · REST API** | [`V1_API`](V1_API) | Laravel JSON API with interactive OpenAPI docs | Passport bearer token |
| **V2 · Web app** | [`V2_VIEWS`](V2_VIEWS) | Laravel Blade + Bootstrap 5 admin panel | Session |
| **Front end** | [`FRONT_UI`](FRONT_UI) | React + Vite single-page app built on the API | API token |

A student created in the web app shows up in the API and the React app straight away, and the other way around.

## Features

| | |
| --- | --- |
| 👩‍🎓 **Students** | Create, edit and delete students with a photo and a PDF CV. Search by name, CNE or email, and filter by program. |
| 🏫 **Programs (filières)** | Each program has a capacity. Enrollment is refused once it is full, and the capacity can't drop below the enrolled count. |
| 📝 **Enrollments** | A student can be enrolled once per program. |
| 📚 **Modules** | Each module belongs to a program and has a coefficient. |
| 💯 **Exam notes (EFM)** | Notes out of 20. A note is only accepted if the student is enrolled in the module's program. |
| 📊 **Results** | PV per program (notes, weighted average, rank, *Admis* at 10/20), transcript per student, general averages and a dashboard with the pass rate. Every results page prints cleanly. |
| 👥 **Accounts** | Profile page (name, email, password) and user management in the web app. Public sign-up on the API is closed by default. |
| 🗂️ **Persistent uploads** | Photos and CVs can be stored in the database, so they survive restarts on hosts without a disk. |

## Screenshots

### Web app (V2)

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/web-login.png" alt="Sign-in page"><p align="center">Sign in</p></td>
    <td width="50%"><img src="docs/screenshots/web-etudiants.png" alt="Students list"><p align="center">Students</p></td>
  </tr>
  <tr>
    <td><img src="docs/screenshots/web-pv.png" alt="PV of a program"><p align="center">PV of a program with ranking and decision</p></td>
    <td><img src="docs/screenshots/web-releve.png" alt="Student transcript"><p align="center">Student profile and transcript</p></td>
  </tr>
  <tr>
    <td><img src="docs/screenshots/web-users.png" alt="User accounts"><p align="center">User accounts</p></td>
    <td><img src="docs/screenshots/web-dashboard.png" alt="Dashboard"><p align="center">Dashboard</p></td>
  </tr>
</table>

### API documentation (V1)

Interactive docs generated from the code with [Scramble](https://scramble.dedoc.co), served at [`/docs/api`](https://gestion-etudiants-api-6gtg.onrender.com/docs/api). Every endpoint lists its parameters, request body and typed responses, and can be tried from the browser.

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/api-docs-overview.png" alt="API docs overview"><p align="center">Overview and authentication</p></td>
    <td width="50%"><img src="docs/screenshots/api-docs-endpoint.png" alt="API docs endpoint"><p align="center">Endpoint with a typed response and "try it"</p></td>
  </tr>
  <tr>
    <td colspan="2"><img src="docs/screenshots/api-docs-schema.png" alt="API docs schema"><p align="center">Resource schemas</p></td>
  </tr>
</table>

### React front end

A separate single-page app that only talks to the REST API, as a front end for V1 would.

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/front-login.png" alt="Front end sign in"><p align="center">Sign in with an API token</p></td>
    <td width="50%"><img src="docs/screenshots/front-dashboard.png" alt="Front end dashboard"><p align="center">Dashboard</p></td>
  </tr>
  <tr>
    <td><img src="docs/screenshots/front-etudiants.png" alt="Front end students"><p align="center">Students with search, filter and pages</p></td>
    <td><img src="docs/screenshots/front-pv.png" alt="Front end PV"><p align="center">PV of a program</p></td>
  </tr>
</table>

## Architecture

```
                 ┌──────────────────┐
                 │  FRONT_UI        │  React + Vite (static site)
                 └────────┬─────────┘
                          │ HTTPS + Bearer token
┌──────────────────┐ ┌────▼─────────────┐
│  V2_VIEWS        │ │  V1_API          │
│  Blade web app   │ │  REST API + docs │
└────────┬─────────┘ └────────┬─────────┘
         │   same models, rules and migrations
         └──────────┬─────────┘
             ┌──────▼──────┐
             │ PostgreSQL  │  Neon
             └─────────────┘
```

### Data model

```
filieres     (id, codefiliere, libelle, effectif)
etudiants    (id, cne, nom, prenom, email, ville, datenaissance, photo, cv)
inscriptions (id, etudiant_id → etudiants, filiere_id → filieres, dateinscription)
modules      (id, filiere_id → filieres, codemodule, libellemodule, coef)
efms         (id, etudiant_id → etudiants, module_id → modules, note)
fichiers     (id, path, mime, size, contenu)   uploads when UPLOADS_DISK=database
```

The migrations, models, validation rules (`app/Services/Regles.php`), business rules (`app/Services/GestionService.php`), results (`app/Services/ResultatService.php`) and seeders are **identical files in both Laravel apps**. CI fails if they drift apart.

## Getting started

### Requirements

- PHP 8.2 with `pdo_sqlite` or `pdo_pgsql`, `gd`, `zip`
- Composer 2
- Node.js 20 or later (front end only)

### Laravel apps

Repeat for `V1_API` and `V2_VIEWS`:

```bash
cd V2_VIEWS                       # or V1_API
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite    # SQLite by default
php artisan migrate --seed
php artisan storage:link
php artisan serve                 # http://127.0.0.1:8000
```

For the API, run these once as well:

```bash
php artisan passport:keys
php artisan app:passport-setup    # creates the personal access client
```

The seed creates demo data and the account `admin@example.com` / `password` (set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` to change it). To use PostgreSQL, set `DB_CONNECTION=pgsql` and `DATABASE_URL`.

### React front end

```bash
cd FRONT_UI
cp .env.example .env              # VITE_API_URL=http://localhost:8000/api
npm install
npm run dev                       # http://localhost:5173
```

### Tests

```bash
php artisan test                  # in V1_API and in V2_VIEWS
```

GitHub Actions runs both suites on SQLite and PostgreSQL on every push and pull request.

## Using the API

1. `POST /api/login` with `email` and `password`. The response holds `success.token`.
2. Send `Authorization: Bearer <token>` and `Accept: application/json` on every other request.

| Method | Endpoint | Description |
| --- | --- | --- |
| POST | `/api/login` | Get a token (`/api/register` answers 403 unless `ALLOW_REGISTRATION=true`) |
| GET · POST | `/api/profile` · `/api/logout` | Current user · revoke the token |
| CRUD | `/api/etudiant` | Students (`?search=`, `?filiere_id=`). Send `multipart/form-data` for `photo` and `cv`; to update with files use `POST` with `_method=PUT`. |
| CRUD | `/api/filiere/{codefiliere}` | Programs, addressed by code (for example `/api/filiere/DDOFS`) |
| CRUD | `/api/inscription` | Enrollments (`?etudiant_id=`, `?filiere_id=`) |
| CRUD | `/api/module` | Modules (`?filiere_id=`) |
| CRUD | `/api/efm` | Notes (`?etudiant_id=`, `?module_id=`, `?filiere_id=`) |
| GET | `/api/pv/{codefiliere}` | PV of a program |
| GET | `/api/releve/{etudiant}` | Transcript of a student |
| GET | `/api/mg` · `/api/dashboard` | General averages · totals and pass rate |

Every list returns an array, or one page (`{ data, links, meta }`) when you add `?per_page=` (1 to 100) or `?page=`. Validation errors return **422** with an `errors` object. The OpenAPI file at `/docs/api.json` can be imported into Postman or used to generate a typed client.

## Deployment

| Part | Where | Notes |
| --- | --- | --- |
| Database | [Neon](https://neon.tech) PostgreSQL | One database shared by both Laravel apps |
| `V1_API`, `V2_VIEWS` | [Render](https://render.com) Docker web services | `docker/start.sh` runs migrations, creates the Passport client and seeds on the first deploy only |
| `FRONT_UI` | Render static site | Also ready for Vercel: import the repo with root directory `FRONT_UI` (see `vercel.json`) |

The three services are described in [`render.yaml`](render.yaml). Environment variables:

| Variable | Used by | Notes |
| --- | --- | --- |
| `APP_KEY` | API, Web | `php artisan key:generate --show` |
| `APP_ENV=production`, `APP_DEBUG=false`, `LOG_CHANNEL=stderr` | API, Web | |
| `DB_CONNECTION=pgsql`, `DATABASE_URL` | API, Web | Neon connection string with `?sslmode=require` |
| `ADMIN_EMAIL`, `ADMIN_PASSWORD` | API, Web | Creates the admin on start, and replaces the demo password if it is still set |
| `UPLOADS_DISK=database` | API, Web | Keeps photos and CVs in the database (Render's free plan has no disk) |
| `PASSPORT_PRIVATE_KEY`, `PASSPORT_PUBLIC_KEY` | API | Keeps tokens valid across restarts |
| `CORS_ALLOWED_ORIGINS` | API | Comma-separated front-end origins |
| `ALLOW_REGISTRATION` | API | `false` by default |
| `APP_DEMO_HINT` | Web | `true` shows the demo account on the login page |
| `VITE_API_URL` | Front end | Base URL of the API, for example `https://…onrender.com/api` |

## Tech stack

Laravel 10 · PHP 8.2 · Laravel Passport · Scramble · Blade · Bootstrap 5 · React 19 · Vite · PostgreSQL (Neon) · Docker · Render · GitHub Actions
