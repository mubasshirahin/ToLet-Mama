# 6. System Architecture

> Part of the [To-Let Mama design documentation](README.md)

## 6.1 Architectural style

To-Let Mama is a **decoupled client–server system**:

- A **single-page application** (React 19) handles presentation, routing and the 3D landing scene.
- A **stateless REST API** (Laravel 13) handles business rules, validation, authorization and persistence.
- **Token-based authentication** (Sanctum bearer tokens) means the API keeps no session state per client, so it can scale horizontally.

Inside the API, the code follows Laravel's **MVC** pattern: routes → middleware → controllers → Eloquent models → MySQL. JSON responses take the place of views.

```mermaid
flowchart TB
    subgraph Presentation["Presentation layer (browser)"]
        R[React Router 7<br/>16 routes]
        P[Pages<br/>Landing · Auth · Dashboard · Listings · Messages · Profile]
        UI[Shared UI library<br/>Button · Card · Modal · Toast · Skeleton]
        TD[3D engine<br/>Three.js scene · GSAP scroll timeline]
        TH[ThemeProvider<br/>light / dark]
        AX[lib/api.js<br/>Axios + bearer token]
    end

    subgraph Application["Application layer (Laravel)"]
        RT[routes/api.php]
        MW[auth:sanctum middleware]
        C[Controllers<br/>Auth · Listing · Favorites · Message ·<br/>Dashboard · Profile · ListingView · MarketplaceExtras]
        V[Request validation]
        NT[Notifications<br/>MarketplaceNotice → database]
    end

    subgraph Domain["Domain layer"]
        M[Eloquent models<br/>User · Listing · Message · ListingAppointment ·<br/>ListingReport · RoommateProfile · SavedSearch · …]
    end

    subgraph Data["Data layer"]
        DB[(MySQL 8)]
        PUB[(Public disk<br/>listing photos)]
        PRV[(Private disk<br/>ID documents)]
    end

    R --> P --> UI
    P --> TD
    P --> AX
    TH -.-> P
    AX -- "HTTPS JSON<br/>Authorization: Bearer" --> RT
    RT --> MW --> C
    C --> V
    C --> M
    C --> NT
    NT --> M
    M --> DB
    C --> PUB
    C --> PRV
```

## 6.2 Component diagram (frontend)

```mermaid
flowchart LR
    main[main.jsx] --> TP[ThemeProvider]
    TP --> App[App.jsx<br/>Router]

    App --> Landing[LandingPage]
    App --> Auth[AuthPage / SignUpPage /<br/>ForgotPasswordPage]
    App --> Layout[AppLayout]
    App --> Info[About · Guidelines · Help<br/>InfoPageShell]
    App --> NF[NotFoundPage]

    Landing --> SC[3d/SceneCanvas]
    SC --> SCN[Scene.js]
    SCN --> BH[buildHouse.js]
    SCN --> PT[particles.js]
    SCN --> TL[scrollTimeline.js<br/>GSAP]

    Layout --> Nav[Navbar]
    Layout --> Side[Sidebar]
    Layout --> MBN[MobileBottomNav]
    Layout --> Dash[DashboardPage]
    Layout --> LD[ListingDetailPage]
    Layout --> LF[ListingFormPage]
    Layout --> ML[MyListingsPage]
    Layout --> Msg[MessagesPage]
    Layout --> Sav[SavedPage]
    Layout --> Prof[ProfilePage]

    Dash --> LDT[ListingDiscoveryTools]
    Auth --> GA[lib/googleAuth.js]

    subgraph ui["components/ui"]
        Btn[Button] 
        Crd[Card]
        Mdl[Modal]
        Tst[Toast]
        Skl[Skeleton /<br/>ListingCardSkeleton]
        Inp[Input]
        Drp[Dropdown]
        Bdg[Badge]
    end

    LD --> ui
    LF --> ui
    Dash --> ui
    Msg --> ui

    LD --> API[lib/api.js]
    LF --> API
    Dash --> API
    Msg --> API
    Sav --> API
    Prof --> API
    ML --> API
    Auth --> API
```

## 6.3 Deployment diagram

```mermaid
flowchart TB
    subgraph Client["«device» User browser"]
        SPA["«artifact» React SPA bundle<br/>(HTML · JS · CSS)"]
    end

    subgraph GH["«cloud» GitHub"]
        Repo["«repository» ToLet-Mama"]
        GA["«execution env» GitHub Actions<br/>ubuntu-latest"]
    end

    subgraph Server["«node» Production server (Linux)"]
        WS["«execution env» Web server + PHP 8.4"]
        subgraph Laravel["«component» ~/laravel"]
            API["Laravel 13 API<br/>/api/*"]
            APP["backend/public/app<br/>built SPA"]
            ST["storage/app<br/>public + private disks"]
        end
        DB[("«database» MySQL 8")]
    end

    GoogleAPI["«external» Google OAuth<br/>tokeninfo"]

    Repo -- "push to main" --> GA
    GA -- "scp release.tar.gz<br/>ssh: migrate, optimize" --> Laravel
    SPA -- "HTTPS" --> WS
    WS --> APP
    WS --> API
    API --> DB
    API --> ST
    API -- "HTTPS" --> GoogleAPI
```

### Local development (Docker Compose)

```mermaid
flowchart LR
    Dev([Developer]) -->|":5173"| FE
    Dev -->|":8000"| BE
    subgraph compose["docker compose"]
        FE["frontend<br/>Vite dev server + HMR"]
        BE["backend<br/>Laravel API<br/>entrypoint: storage:link · migrate · seed"]
        DB[("mysql:8.0<br/>volume mysql_data")]
    end
    FE -- "REST /api" --> BE
    BE --> DB
```

## 6.4 CI/CD pipeline

```mermaid
flowchart LR
    A[git push main] --> B[Checkout]
    B --> C[Set up PHP 8.4]
    C --> D[composer install<br/>--no-dev --optimize-autoloader]
    D --> E[Set up Node LTS]
    E --> F[npm ci + vite build<br/>→ backend/public/app]
    F --> G{SPA index.html<br/>exists?}
    G -- No --> X[❌ Fail build]
    G -- Yes --> H[tar release.tar.gz<br/>vendor + public/app]
    H --> I[SSH key from<br/>GitHub Secrets]
    I --> J[scp to server]
    J --> K[Extract · chmod storage]
    K --> L[php artisan migrate --force]
    L --> M[php artisan optimize]
    M --> N[✅ Live]
```

## 6.5 Security design

| Threat | Mitigation in To-Let Mama |
| --- | --- |
| Non-students posing as students | The academic-domain check runs on register, login and Google sign-in (BR-01) |
| Forged Google login | The ID token is verified on the server with Google's `tokeninfo`, checking `aud` (client ID) and `exp` |
| Password theft from the database | Bcrypt hashing (`'password' => 'hashed'` cast, 12 rounds) |
| Unauthorized writes | `auth:sanctum` middleware plus explicit ownership checks (`listing.user_id == me`) |
| Privilege escalation | Role checks (`role === 'owner'`, `role === 'student'`) and `requireAdmin()` on every admin route |
| Exposure of identity documents | Stored on the **private** disk and downloadable only through an admin-only endpoint |
| Malicious uploads | MIME-type checks (`jpg, jpeg, png, webp, pdf`), 5 MB size cap, 5-photo cap |
| Mass assignment | Fillable whitelists on every model (`$fillable` or the `#[Fillable]` attribute) |
| SQL injection | Eloquent and the query builder use parameter binding |
| Secret leakage in CI | The SSH key lives in GitHub Secrets and is deleted in an `always()` step |
| Spam reports | One report per user per listing (UNIQUE constraint); you can't report your own listing |

## 6.6 Authorization matrix (RBAC)

| Resource / action | Guest | Student | Owner | Admin |
| --- | :---: | :---: | :---: | :---: |
| Browse available listings | ✅ | ✅ | ✅ | ✅ |
| View a pending listing | ❌ | ❌ | own only | own only |
| Create a listing | ❌ | ❌ | ✅ | owner role only |
| Update or delete a listing | ❌ | ❌ | own only | own only |
| Favourites and saved searches | ❌ | ✅ | ✅ | ✅ |
| Request a viewing | ❌ | ✅ (not own) | ❌ | ❌ |
| Confirm or decline a viewing | ❌ | ❌ | own listing | ❌ |
| Message | ❌ | ✅ | ✅ | ✅ |
| Roommate profile | ❌ | ✅ | ✅ | ✅ |
| Report a listing | ❌ | ✅ (not own) | ✅ (not own) | ✅ |
| Submit verification | ❌ | ✅ | ✅ | ✅ |
| Report and verification queues | ❌ | ❌ | ❌ | ✅ |

## 6.7 Technology choices

| Need | Choice | Why |
| --- | --- | --- |
| UI framework | **React 19** | Component model, large ecosystem, concurrent rendering |
| Build tool | **Vite 8** | Instant HMR, fast production builds |
| Styling | **Tailwind CSS 4** | Utility-first, consistent design tokens, easy dark mode |
| 3D and motion | **Three.js + GSAP** | A scroll-driven 3D city that gives the brand a memorable first impression |
| API framework | **Laravel 13** | Mature ORM, validation, notifications, migrations |
| Auth | **Sanctum** | Lightweight token auth that suits SPAs |
| Database | **MySQL 8** | Relational integrity (FKs), JSON columns, well supported on shared hosting |
| Environment | **Docker Compose** | Same setup on every machine, one-command start |
| CI/CD | **GitHub Actions** | Deploys automatically on every merge |
