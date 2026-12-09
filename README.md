<div align="center">

<img src="docs/screenshots/hero.png" alt="To-Let Mama: Find What Moves You" width="100%" />

# To-Let Mama

**Verified rooms, seats and flats for bachelor students in Dhaka.**

A full-stack rental platform built only for bachelor students in Dhaka, who sign in with their **university email**.
It connects them with owners who rent to bachelors, and includes a scroll-driven 3D landing page,
in-app messaging, viewing appointments and roommate matching.

<p>
  <img src="https://img.shields.io/badge/React-19-2B1810?style=for-the-badge&logo=react&logoColor=F8F1E1" alt="React 19" />
  <img src="https://img.shields.io/badge/Vite-8-2B1810?style=for-the-badge&logo=vite&logoColor=F8F1E1" alt="Vite 8" />
  <img src="https://img.shields.io/badge/Tailwind_CSS-4-2B1810?style=for-the-badge&logo=tailwindcss&logoColor=F8F1E1" alt="Tailwind CSS 4" />
  <img src="https://img.shields.io/badge/Three.js-3D-2B1810?style=for-the-badge&logo=threedotjs&logoColor=F8F1E1" alt="Three.js" />
  <br />
  <img src="https://img.shields.io/badge/Laravel-13-6B3E26?style=for-the-badge&logo=laravel&logoColor=F8F1E1" alt="Laravel 13" />
  <img src="https://img.shields.io/badge/PHP-8.4-6B3E26?style=for-the-badge&logo=php&logoColor=F8F1E1" alt="PHP 8.4" />
  <img src="https://img.shields.io/badge/MySQL-8-6B3E26?style=for-the-badge&logo=mysql&logoColor=F8F1E1" alt="MySQL 8" />
  <img src="https://img.shields.io/badge/Docker-Compose-6B3E26?style=for-the-badge&logo=docker&logoColor=F8F1E1" alt="Docker Compose" />
</p>

<p>
  <a href="https://github.com/mubasshirahin/ToLet-Mama/actions/workflows/ci-cd.yml"><img src="https://img.shields.io/github/actions/workflow/status/mubasshirahin/ToLet-Mama/ci-cd.yml?branch=main&label=CI%2FCD&style=flat-square" alt="CI/CD status" /></a>
  <img src="https://img.shields.io/github/last-commit/mubasshirahin/ToLet-Mama?style=flat-square" alt="Last commit" />
  <img src="https://img.shields.io/github/repo-size/mubasshirahin/ToLet-Mama?style=flat-square" alt="Repo size" />
</p>

[About](#about) · [Features](#features) · [Screenshots](#screenshots) · [Design docs](#design-documentation) · [Tech stack](#tech-stack) · [Getting started](#getting-started) · [API](#api-overview) · [CI/CD](#cicd)

</div>

---

## About

Every year thousands of students move to Dhaka for university, and many landlords won't rent to bachelors. The places that do are advertised on wall posters, mixed in with family and commercial listings, and often come with hidden utility costs or fake photos.

**To-Let Mama** is built only for this group. Students search, compare and save rooms, message owners, book viewings and find roommates. Owners who welcome bachelors list their properties with photos, rent and utility costs. Admins verify identities and remove fake listings.

### Who it's for

| | Student | Owner | Admin |
| --- | --- | --- | --- |
| **Who** | Bachelor students living in or moving to Dhaka | Landlords who rent to bachelors | Platform moderators |
| **Sign-up** | 🎓 **University email required** (`.edu`, `.edu.bd`, `.ac.bd`…) | Any email | Admin flag |
| **Can do** | Search, save, alerts, message, book viewings, roommate matching | List properties, manage viewings, analytics | Moderate reports, verify identities |

> [!IMPORTANT]
> **Student accounts need a university email address.** The rule is checked on the server for sign-up, login and Google sign-in, so a student registering with `name@gmail.com` is rejected. Owners can register with any email.

### Coverage

The platform is focused on Dhaka: Gulshan, Banani, Dhanmondi, Mirpur, Uttara, Mohammadpur, Bashundhara, Nilkhet and other areas near universities.

## Features

<table>
<tr>
<td width="50%" valign="top">

### For renters
- **Smart discovery**: search by area, budget and amenities, with gender-specific listings
- **Rent comparison** that includes utility costs, so the monthly total is clear up front
- **Saved listings and saved searches** to come back to later
- **Viewing appointments** requested directly from a listing
- **Roommate matching** with a personal roommate profile

</td>
<td width="50%" valign="top">

### For owners
- **Listing editor** with up to 5 photos (JPG, PNG or WebP, 5 MB each), plus utility costs and map coordinates
- **Server-side drafts**, so a half-finished listing is never lost
- **Analytics dashboard** with monthly views and interested renters
- **Appointment management**: confirm or decline viewing requests
- **My Listings**: edit, update or remove properties

</td>
</tr>
<tr>
<td width="50%" valign="top">

### Trust and safety
- **Identity verification** with an admin review queue
- **Listing reports** that moderators can review and resolve
- **Role-based access** for owners, students and admins
- **University email check** for every student account
- **Token auth** with Laravel Sanctum, plus **Google sign-in** verified on the server

</td>
<td width="50%" valign="top">

### Experience
- **Scroll-driven 3D landing page** built with Three.js and GSAP
- **Messaging** with unread counts and notifications
- **Light and dark themes**
- **Mobile-first layout** with a bottom navigation bar
- **Loading skeletons, empty states** and accessible shared UI components

</td>
</tr>
</table>

## Screenshots

<div align="center">
<table>
<tr>
<td><img src="docs/screenshots/hero.png" alt="Landing page hero" /></td>
<td><img src="docs/screenshots/showcase.png" alt="3D city showcase section" /></td>
</tr>
<tr>
<td align="center"><sub><b>Landing</b>: search across Dhaka's neighbourhoods</sub></td>
<td align="center"><sub><b>Showcase</b>: the scroll-animated 3D city</sub></td>
</tr>
</table>
</div>

## Design documentation

The [`docs/`](docs/README.md) folder contains the full software engineering documentation. Every diagram is written in Mermaid, so GitHub renders it inline, and each one is based on the real code.

| | Document | Highlights |
| --- | --- | --- |
| 📋 | [Requirements (SRS)](docs/01-requirements.md) | 26 functional and 9 non-functional requirements, 13 business rules |
| 🎭 | [Use cases](docs/02-use-cases.md) | Use case diagram, detailed specifications, user stories |
| 🗄️ | [Database design](docs/03-database-design.md) | **ERD**, data dictionary, 3NF normalization, indexes |
| 🧩 | [UML diagrams](docs/04-uml-diagrams.md) | **Class**, **sequence** (×5), **activity** (×2), **state machine** (×4) |
| 🔀 | [Data flow diagrams](docs/05-data-flow-diagrams.md) | DFD Level 0, 1 and 2 |
| 🏗️ | [Architecture](docs/06-architecture.md) | Layered architecture, **component** and **deployment** diagrams, CI/CD, security, RBAC |
| 🔌 | [API reference](docs/07-api-reference.md) | 50+ REST endpoints with roles and error codes |
| 🧪 | [Testing and plan](docs/08-testing-and-project-plan.md) | Test cases, traceability matrix, **Gantt chart** |

<details>
<summary><b>Preview: Entity Relationship Diagram</b></summary>

```mermaid
erDiagram
    USERS ||--o{ LISTINGS : owns
    USERS ||--o{ SAVED_LISTINGS : saves
    LISTINGS ||--o{ SAVED_LISTINGS : "saved in"
    USERS ||--o{ MESSAGES : "sends / receives"
    LISTINGS |o--o{ MESSAGES : "is about"
    USERS ||--o{ LISTING_APPOINTMENTS : "requests / hosts"
    LISTINGS ||--o{ LISTING_APPOINTMENTS : "viewed in"
    USERS ||--o{ LISTING_REPORTS : files
    LISTINGS ||--o{ LISTING_REPORTS : "reported in"
    LISTINGS ||--o{ LISTING_VIEWS : receives
    USERS ||--o| ROOMMATE_PROFILES : has
    USERS ||--o| LISTING_DRAFTS : drafts
    USERS ||--o{ SAVED_SEARCHES : creates
    USERS ||--o{ NOTIFICATIONS : receives
```

See the [full ERD with every attribute →](docs/03-database-design.md)

</details>

<details>
<summary><b>Preview: student sign-up sequence</b></summary>

```mermaid
sequenceDiagram
    autonumber
    actor S as Student
    participant UI as React SPA
    participant API as Laravel API
    participant DB as MySQL
    S->>UI: Sign up as Student
    UI->>API: POST /api/auth/register
    API->>API: isEduEmail(email)?
    alt not a university email
        API-->>UI: 422 university email required
    else .edu / .ac.bd
        API->>DB: INSERT user (bcrypt password)
        API-->>UI: 201 user + Sanctum token
    end
```

</details>

## Tech stack

| Layer | Technology |
| --- | --- |
| **Frontend** | React 19, React Router 7, Vite 8, Tailwind CSS 4 |
| **Motion and 3D** | Three.js, GSAP, Framer Motion |
| **UI** | Custom component library (`src/components/ui`), Lucide icons |
| **Backend** | Laravel 13 (PHP 8.4), Laravel Sanctum |
| **Database** | MySQL 8 |
| **Auth** | Email and password, Google OAuth (verified on the server) |
| **DevOps** | Docker Compose, Nginx, GitHub Actions CI/CD |
| **Tooling** | Oxlint, Laravel Pint, PHPUnit |

## Architecture

```mermaid
flowchart LR
    U([Renter / Owner / Admin]) --> FE

    subgraph Client
      FE[React 19 SPA<br/>Vite · Tailwind · Three.js]
    end

    subgraph Server
      API[Laravel 13 REST API<br/>Sanctum auth]
      ST[(Public disk<br/>listing photos)]
      DB[(MySQL 8)]
    end

    G[[Google OAuth]]

    FE -- "Axios /api" --> API
    FE -- "ID token" --> G
    API -- "verify token" --> G
    API --> DB
    API --> ST
```

## Getting started

### Prerequisites
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) with the Linux container engine running
- *(Optional)* A Google OAuth **Web application client ID**, to enable Google sign-in

### 1. Clone the repository

```bash
git clone https://github.com/mubasshirahin/ToLet-Mama.git
cd ToLet-Mama
```

### 2. Configure the environment

```powershell
Copy-Item .env.example .env
```

Set `VITE_GOOGLE_CLIENT_ID` in `.env` to your Google client ID, and add `http://localhost:5173` as an authorized JavaScript origin in Google Cloud Console. Compose passes the same ID to Laravel for server-side token verification. Without it, the app works normally but Google sign-in is turned off.

### 3. Start the app

```bash
docker compose up --build
```

| Service | URL |
| --- | --- |
| Frontend | http://localhost:5173 |
| Laravel API | http://localhost:8000 |

On startup, the backend entrypoint runs migrations, creates the public storage link and seeds repeatable demo data.

> [!NOTE]
> The checked-in `docker.env` contains **local-only** sample database credentials. Replace them before deploying or exposing the services to a network.

### Demo accounts

The seeder creates one owner and four students. Every demo account uses the password `password`.

| Role | Email |
| --- | --- |
| Owner | `demo-owner@toletmama.local` |
| Students | `demo-student-1@toletmama.edu.bd` … `demo-student-4@toletmama.edu.bd` |

The student accounts use an `.edu.bd` address, so they pass the university email check. Choose **Student** on the login page.

The seeder is safe to run more than once and keeps existing users and listings. The demo credentials are for local development only.

### Useful commands

```bash
# Stop the app
docker compose down

# Run backend feature tests
docker compose exec backend php artisan test

# Re-run the demo seeder
docker compose exec backend php artisan db:seed --class=ListingSeeder

# Lint the frontend
npm run lint
```

<details>
<summary><b>Environment files explained</b></summary>

| File | Used by | Purpose |
| --- | --- | --- |
| `.env` (root) | Vite, Compose | Frontend variables and the Google client ID |
| `docker.env` | Compose | Backend and MySQL variables for the Docker setup |
| `backend/.env.example` | Laravel | For running Laravel directly, outside Compose |

</details>

## Project structure

```text
ToLet-Mama/
├── src/                      # React frontend
│   ├── components/
│   │   ├── 3d/               # Three.js scene, house builder, scroll timeline
│   │   ├── ui/               # Shared UI library (Button, Modal, Toast, ...)
│   │   └── *Page.jsx         # Route-level pages
│   ├── lib/                  # API client and Google auth helpers
│   └── theme/                # Light/dark theme provider
├── backend/                  # Laravel 13 API
│   ├── app/Http/Controllers/Api/
│   ├── app/Models/
│   ├── database/migrations/
│   ├── database/seeders/
│   └── routes/api.php
├── docs/                     # SRS, ERD, UML, DFD, architecture, API docs
│   └── screenshots/          # README images
├── docker-compose.yml        # Local development stack
├── docker-compose.prod.yml   # Production stack
└── .github/workflows/        # CI/CD pipeline (lint, test, build, deploy)
```

## API overview

All endpoints are under `/api`. Routes marked 🔒 need a Sanctum bearer token. The [full API reference](docs/07-api-reference.md) lists roles, parameters and error codes for every endpoint.

<details>
<summary><b>Show endpoints</b></summary>

| Area | Method and endpoint |
| --- | --- |
| **Auth** | `POST /auth/register` · `POST /auth/login` · `POST /auth/google` · 🔒 `POST /auth/logout` · 🔒 `GET /auth/me` |
| **Listings** | `GET /listings` · `GET /listings/{id}` · 🔒 `POST /listings` · 🔒 `PUT /listings/{id}` · 🔒 `DELETE /listings/{id}` |
| **My listings** | 🔒 `GET /my/listings` · 🔒 `GET /my/listings/analytics` · 🔒 `GET/POST/DELETE /my/draft` |
| **Favorites** | 🔒 `GET /favorites` · 🔒 `POST /favorites/{id}` · 🔒 `DELETE /favorites/{id}` |
| **Insights** | 🔒 `POST /listings/{id}/view` · 🔒 `GET /listings/{id}/views/monthly` · 🔒 `GET /listings/{id}/interested` |
| **Messages** | 🔒 `GET /messages` · 🔒 `GET /messages/{userId}` · 🔒 `POST /messages` · 🔒 `GET /messages/unread/count` |
| **Appointments** | 🔒 `GET /appointments` · 🔒 `POST /listings/{id}/appointments` · 🔒 `PUT /appointments/{id}` |
| **Roommates** | 🔒 `GET /roommates` · 🔒 `GET/PUT /roommates/profile` |
| **Saved searches** | 🔒 `GET /saved-searches` · 🔒 `POST /saved-searches` · 🔒 `DELETE /saved-searches/{id}` |
| **Notifications** | 🔒 `GET /notifications` · 🔒 `GET /notifications/unread/count` · 🔒 `POST /notifications/{id}/read` |
| **Trust and safety** | 🔒 `POST /listings/{id}/reports` · 🔒 `POST /profile/verification` |
| **Admin** | 🔒 `GET /admin/reports` · 🔒 `PUT /admin/reports/{id}` · 🔒 `GET /admin/verifications` · 🔒 `PUT /admin/verifications/{id}` |

</details>

## CI/CD

The [**CI/CD workflow**](.github/workflows/ci-cd.yml) runs on GitHub Actions:

```mermaid
flowchart LR
    P([push / pull request]) --> FE[Frontend<br/>Oxlint · Vite build]
    P --> BE[Backend<br/>PHPUnit · PHP 8.4 / 8.5]
    FE --> G{main branch and<br/>DEPLOY_ENABLED?}
    BE --> G
    G -- yes --> D[Deploy over SSH<br/>migrate · optimize]
    G -- no --> S[Skip deploy]
```

| Stage | Runs on | What it does |
| --- | --- | --- |
| **CI: frontend** | Every push and pull request | Lints with Oxlint, builds the React app, uploads the bundle as an artifact |
| **CI: backend** | Every push and pull request | Runs the PHPUnit feature tests on a PHP 8.4 / 8.5 matrix, using in-memory SQLite |
| **CD: deploy** | `main`, after both CI jobs pass | Installs production dependencies, reuses the CI bundle, uploads a release over SSH, then runs migrations and `php artisan optimize` |

Deployment is controlled by repository settings, not code. It runs only when the repository variable `DEPLOY_ENABLED` is `true`, using the `DEPLOY_USER` and `DEPLOY_HOST` variables and the `SSH_PRIVATE_KEY` secret.

> [!NOTE]
> The app was deployed to a university-provided server that has since been shut down, so `DEPLOY_ENABLED` is currently off and the deploy stage is skipped. CI still runs on every change.

## Authors

<table>
<tr>
<td align="center" width="160">
<a href="https://github.com/mubasshirahin">
<img src="https://github.com/mubasshirahin.png" width="90" alt="Mubasshir Ahin" /><br />
<sub><b>Mubasshir Ahin</b></sub>
</a>
</td>
<td align="center" width="160">
<a href="https://github.com/AmitDey108">
<img src="https://github.com/AmitDey108.png" width="90" alt="Amit Dey" /><br />
<sub><b>Amit Dey</b></sub>
</a>
</td>
<td align="center" width="160">
<a href="https://github.com/CodeWizard973">
<img src="https://github.com/CodeWizard973.png" width="90" alt="Raiyan Yousuf Sami" /><br />
<sub><b>Raiyan Yousuf Sami</b></sub>
</a>
</td>
<td align="center" width="160">
<a href="https://github.com/mdalamin39">
<img src="https://github.com/mdalamin39.png" width="90" alt="Md Al Amin" /><br />
<sub><b>Md Al Amin</b></sub>
</a>
</td>
</tr>
</table>

<div align="center">

If you find this project useful, consider giving it a ⭐

</div>
