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

    Repo -- "push / pull request" --> GA
    GA -- "after CI passes:<br/>scp release.tar.gz<br/>ssh: migrate, optimize" --> Laravel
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

The pipeline is defined in [`.github/workflows/ci-cd.yml`](../.github/workflows/ci-cd.yml). It has three jobs: two CI jobs that run in parallel, and one gated CD job.

```mermaid
flowchart LR
    T([push to main<br/>or pull request]) --> FE
    T --> BE

    subgraph CI["CI: runs on every change"]
        direction TB
        subgraph FE["frontend job"]
            direction TB
            F1[npm ci] --> F2[Oxlint] --> F3[vite build] --> F4{index.html<br/>exists?} --> F5[Upload SPA<br/>artifact]
        end
        subgraph BE["backend job · matrix PHP 8.4 / 8.5"]
            direction TB
            B1[composer install] --> B2[.env + key:generate] --> B3[PHPUnit<br/>SQLite in-memory]
        end
    end

    FE --> G
    BE --> G
    G{"push to main<br/>and DEPLOY_ENABLED<br/>== true?"}
    G -- no --> SK[⏭️ Deploy skipped]

    subgraph CD["CD: deploy job · environment production"]
        direction TB
        D1[composer install --no-dev] --> D2[Download CI<br/>SPA artifact] --> D3[tar release.tar.gz] --> D4[SSH key from<br/>Secrets] --> D5[scp to server] --> D6[extract · migrate --force<br/>· optimize] --> D7[✅ Live]
    end
    G -- yes --> D1
```

| Design choice | Why |
| --- | --- |
| **CI on every pull request** | Broken code is caught before it reaches `main` |
| **Frontend and backend run in parallel** | Faster feedback; one failing side doesn't hide the other |
| **PHP version matrix (8.4, 8.5)** | Shows the API works on the current and the next PHP release |
| **In-memory SQLite for tests** | No database service needed, so tests are fast and isolated |
| **Deploy `needs` both CI jobs** | Nothing is deployed unless every check passes |
| **Build once, deploy the artifact** | The bundle that was tested is exactly the one that ships |
| **Deploy behind a `DEPLOY_ENABLED` variable** | Deployment can be turned on or off from repository settings without changing code |
| **Host and user in variables, key in Secrets** | No server details or credentials are stored in the repository |
| **`concurrency` with cancel-in-progress** | A newer push cancels an older run on the same branch |

> [!NOTE]
> The production server was provided by the university and has been shut down, so `DEPLOY_ENABLED` is currently off. The deploy job is skipped and CI keeps running on every change.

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
| CI/CD | **GitHub Actions** | Lints, builds and tests every change; deploys `main` behind a switch |
