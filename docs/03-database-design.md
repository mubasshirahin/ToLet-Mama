# 3. Database Design

> Part of the [To-Let Mama design documentation](README.md)

The database is **MySQL 8**. The schema is created by 15 Laravel migrations and accessed through Eloquent ORM models. This document covers the **11 domain tables**. Framework tables (`sessions`, `cache`, `jobs`, `password_reset_tokens`) are listed at the end.

## 3.1 Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ LISTINGS : "owns"
    USERS ||--o| LISTING_DRAFTS : "has draft"
    USERS ||--o| ROOMMATE_PROFILES : "has"
    USERS ||--o{ SAVED_SEARCHES : "creates"
    USERS ||--o{ SAVED_LISTINGS : "saves"
    LISTINGS ||--o{ SAVED_LISTINGS : "saved in"
    USERS |o--o{ LISTING_VIEWS : "makes"
    LISTINGS ||--o{ LISTING_VIEWS : "receives"
    USERS ||--o{ MESSAGES : "sends"
    USERS ||--o{ MESSAGES : "receives"
    LISTINGS |o--o{ MESSAGES : "is about"
    USERS ||--o{ LISTING_APPOINTMENTS : "requests (student)"
    USERS ||--o{ LISTING_APPOINTMENTS : "hosts (owner)"
    LISTINGS ||--o{ LISTING_APPOINTMENTS : "is viewed in"
    USERS ||--o{ LISTING_REPORTS : "files"
    LISTINGS ||--o{ LISTING_REPORTS : "is reported in"
    USERS ||--o{ NOTIFICATIONS : "is notified by"
    USERS ||--o{ PERSONAL_ACCESS_TOKENS : "authenticates with"

    USERS {
        bigint id PK
        string name
        string email UK "university email for students"
        string role "student or owner"
        string google_id "nullable"
        string avatar "nullable"
        string phone "nullable"
        string city "nullable"
        text bio "nullable"
        string password "bcrypt hash"
        boolean is_admin "default false"
        string verification_status "unverified, pending, verified, rejected"
        string verification_document "private disk path"
        timestamp email_verified_at
        timestamps created_updated
    }

    LISTINGS {
        bigint id PK
        bigint user_id FK "owner"
        string title
        string price "monthly rent"
        string location "Dhaka area"
        string type "Single Room, Shared Room, Studio, ..."
        string gender "Male, Female, Any"
        enum status "available, booked, pending"
        text description
        json images
        json washroom_images
        json balcony_images
        json highlights
        json specs
        json amenities
        json rules
        json nearby
        json utility_costs
        decimal latitude "10,7"
        decimal longitude "10,7"
        date available_from
        timestamps created_updated
    }

    LISTING_DRAFTS {
        bigint id PK
        bigint user_id FK,UK
        json data
        timestamps created_updated
    }

    SAVED_LISTINGS {
        bigint id PK
        bigint user_id FK
        bigint listing_id FK
        timestamps created_updated
    }

    LISTING_VIEWS {
        bigint id PK
        bigint listing_id FK
        bigint user_id FK "nullable for guests"
        string ip_address
        timestamps created_updated
    }

    MESSAGES {
        bigint id PK
        bigint sender_id FK
        bigint receiver_id FK
        bigint listing_id FK "nullable"
        text body
        boolean read
        timestamps created_updated
    }

    LISTING_APPOINTMENTS {
        bigint id PK
        bigint listing_id FK
        bigint student_id FK
        bigint owner_id FK
        datetime requested_for
        string status "pending, confirmed, declined, cancelled"
        text note
        timestamps created_updated
    }

    LISTING_REPORTS {
        bigint id PK
        bigint listing_id FK
        bigint user_id FK "reporter"
        string reason
        text details
        string status "open, reviewed, dismissed, removed"
        timestamps created_updated
    }

    ROOMMATE_PROFILES {
        bigint id PK
        bigint user_id FK,UK
        string preferred_location
        int max_rent
        string move_in_date
        string gender_preference "any, male, female"
        json preferences "lifestyle tags"
        text bio
        boolean is_active
        timestamps created_updated
    }

    SAVED_SEARCHES {
        bigint id PK
        bigint user_id FK
        string name
        json filters
        boolean alerts_enabled
        timestamps created_updated
    }

    NOTIFICATIONS {
        uuid id PK
        string type
        string notifiable_type "polymorphic"
        bigint notifiable_id "polymorphic"
        text data
        timestamp read_at
        timestamps created_updated
    }

    PERSONAL_ACCESS_TOKENS {
        bigint id PK
        string tokenable_type "polymorphic"
        bigint tokenable_id "polymorphic"
        text name
        string token UK "SHA-256"
        text abilities
        timestamp last_used_at
        timestamp expires_at
        timestamps created_updated
    }
```

## 3.2 Relationship summary

| Relationship | Cardinality | Implemented by | On delete |
| --- | --- | --- | --- |
| User → Listings | 1 : N | `listings.user_id` | Cascade |
| User → Listing draft | 1 : 0..1 | `listing_drafts.user_id` UNIQUE | Cascade |
| User → Roommate profile | 1 : 0..1 | `roommate_profiles.user_id` UNIQUE | Cascade |
| User ↔ Listing (favourites) | **M : N** | Junction table `saved_listings` (UNIQUE pair) | Cascade |
| Listing → Views | 1 : N | `listing_views.listing_id` | Cascade (user: set null) |
| User → Messages (sent / received) | 1 : N twice | `sender_id`, `receiver_id` (self-referencing pair) | Cascade |
| Listing → Messages | 0..1 : N | `messages.listing_id` | Set null |
| Listing → Appointments | 1 : N | `listing_appointments.listing_id` | Cascade |
| User → Appointments | 1 : N as student, 1 : N as owner | `student_id`, `owner_id` | Cascade |
| User ↔ Listing (reports) | **M : N with attributes** | `listing_reports` UNIQUE(listing_id, user_id) | Cascade |
| User → Saved searches | 1 : N | `saved_searches.user_id` | Cascade |
| User → Notifications | 1 : N (polymorphic) | `notifiable_type` + `notifiable_id` | — |
| User → Access tokens | 1 : N (polymorphic) | `tokenable_type` + `tokenable_id` | — |

## 3.3 Data dictionary

### `users`
| Column | Type | Null | Default | Constraint | Description |
| --- | --- | :---: | --- | --- | --- |
| id | BIGINT UNSIGNED | ✗ | auto | PK | Surrogate key |
| name | VARCHAR(255) | ✗ | | | Display name |
| email | VARCHAR(255) | ✗ | | UNIQUE | Login email; must be academic when `role = student` |
| role | VARCHAR(255) | ✗ | `student` | | `student` or `owner` |
| google_id | VARCHAR(255) | ✓ | | | Google `sub` claim, for linking a Google account |
| avatar | VARCHAR(255) | ✓ | | | Profile picture URL |
| phone, city | VARCHAR(255) | ✓ | | | Contact details |
| bio | TEXT | ✓ | | | About me |
| password | VARCHAR(255) | ✗ | | | Bcrypt hash (12 rounds) |
| is_admin | TINYINT(1) | ✗ | `0` | | Moderator flag |
| verification_status | VARCHAR(255) | ✗ | `unverified` | | `unverified` → `pending` → `verified` or `rejected` |
| verification_document | VARCHAR(255) | ✓ | | | Path on the **private** disk |

### `listings`
| Column | Type | Null | Default | Constraint | Description |
| --- | --- | :---: | --- | --- | --- |
| id | BIGINT UNSIGNED | ✗ | auto | PK | |
| user_id | BIGINT UNSIGNED | ✗ | | FK → users, CASCADE | The owner |
| title, location | VARCHAR(255) | ✗ | | | Headline and Dhaka area |
| price | VARCHAR(255) | ✗ | | | Monthly rent in BDT |
| type | VARCHAR(255) | ✗ | | | Single Room, Shared Room, Studio, Apartment, Flat, Drawing Space |
| gender | VARCHAR(255) | ✗ | `Any` | | Who may rent: Male, Female or Any |
| status | ENUM | ✗ | `available` | | `available`, `booked` or `pending` (hidden) |
| images, washroom_images, balcony_images | JSON | ✓ | | | Arrays of public URLs (5 photos in total at most) |
| highlights, specs, amenities, rules, nearby | JSON | ✓ | | | Structured listing attributes |
| utility_costs | JSON | ✓ | | | Gas, electricity, water, service charge… |
| latitude, longitude | DECIMAL(10,7) | ✓ | | | Map position |
| available_from | DATE | ✓ | | | Move-in date |

### `listing_appointments`
| Column | Type | Null | Default | Constraint | Description |
| --- | --- | :---: | --- | --- | --- |
| listing_id | BIGINT UNSIGNED | ✗ | | FK → listings, CASCADE | |
| student_id | BIGINT UNSIGNED | ✗ | | FK → users, CASCADE | The requester |
| owner_id | BIGINT UNSIGNED | ✗ | | FK → users, CASCADE | Copied from the listing, for faster lookups |
| requested_for | DATETIME | ✗ | | must be after now | Viewing slot |
| status | VARCHAR(255) | ✗ | `pending` | | `pending`, `confirmed`, `declined` or `cancelled` |
| note | TEXT | ✓ | | 1000 characters max | |

### `listing_reports`
| Column | Type | Null | Default | Constraint | Description |
| --- | --- | :---: | --- | --- | --- |
| listing_id, user_id | BIGINT UNSIGNED | ✗ | | FK, **UNIQUE pair** | One report per user per listing |
| reason | VARCHAR(255) | ✗ | | enum (validated) | Incorrect information, Scam or fraud, Already rented, Inappropriate content, Other |
| details | TEXT | ✓ | | 2000 characters max | |
| status | VARCHAR(255) | ✗ | `open` | | `open`, `reviewed`, `dismissed` or `removed` |

### `messages`
| Column | Type | Null | Default | Constraint | Description |
| --- | --- | :---: | --- | --- | --- |
| sender_id, receiver_id | BIGINT UNSIGNED | ✗ | | FK → users, CASCADE; composite INDEX | Both people in the conversation |
| listing_id | BIGINT UNSIGNED | ✓ | | FK → listings, SET NULL | Which listing the chat is about |
| body | TEXT | ✗ | | | Message text |
| read | TINYINT(1) | ✗ | `0` | | Drives the unread count |

### `roommate_profiles`, `saved_searches`, `saved_listings`, `listing_views`, `listing_drafts`
| Table | Key columns | Notes |
| --- | --- | --- |
| `roommate_profiles` | `user_id` UNIQUE, `preferred_location`, `max_rent` (UNSIGNED INT), `gender_preference`, `preferences` JSON, `is_active` | One per user; only active profiles appear in search |
| `saved_searches` | `user_id`, `name`, `filters` JSON, `alerts_enabled` | Checked each time a new listing is published |
| `saved_listings` | UNIQUE(`user_id`, `listing_id`) | Junction table for the M:N favourites relation |
| `listing_views` | INDEX(`listing_id`, `created_at`), nullable `user_id`, `ip_address` | Supports monthly view counts |
| `listing_drafts` | `user_id` UNIQUE, `data` JSON | Server-side autosave for the listing form |

## 3.4 Normalization

The schema is in **Third Normal Form (3NF)** for all relational attributes:

- **1NF:** every column holds one atomic value, and every table has a primary key.
- **2NF:** all tables use a single-column surrogate key (`id`), so no partial dependencies can exist. Composite natural keys (`saved_listings`, `listing_reports`) are enforced with UNIQUE constraints instead.
- **3NF:** non-key columns depend only on the key. For example, a listing's owner name is never copied into `listings`; it's always joined from `users`.

**Deliberate design decisions:**

| Decision | Reason |
| --- | --- |
| `amenities`, `rules`, `nearby`, `images` etc. stored as **JSON** | They're variable-length lists that are always read and written together with their listing and never queried on their own. JSON avoids 8 extra child tables and N+1 queries. |
| `owner_id` stored in `listing_appointments` (it could be derived from the listing) | Controlled denormalization. Owners load their appointments with one indexed condition (`owner_id = ?`) instead of a join, and the owner at booking time is preserved. |
| `price` stored as VARCHAR | Keeps owner-entered formats such as "12,000". The API strips non-digits before comparing. *Planned improvement: migrate to an unsigned integer.* |
| Polymorphic `notifications` and `personal_access_tokens` | Laravel conventions that let any model be notified or authenticated without schema changes. |

## 3.5 Indexes and integrity constraints

| Table | Index or constraint | Purpose |
| --- | --- | --- |
| `users` | UNIQUE(`email`) | No duplicate accounts |
| `listings` | FK INDEX(`user_id`) | Fast "My listings" query |
| `messages` | INDEX(`sender_id`, `receiver_id`) | Load a conversation thread |
| `listing_views` | INDEX(`listing_id`, `created_at`) | Monthly view analytics |
| `saved_listings` | UNIQUE(`user_id`, `listing_id`) | No duplicate favourites (BR-13) |
| `listing_reports` | UNIQUE(`listing_id`, `user_id`) | One report per user (BR-10) |
| `listing_drafts` | UNIQUE(`user_id`) | One draft per owner (BR-07) |
| `roommate_profiles` | UNIQUE(`user_id`) | One profile per user (BR-12) |
| `personal_access_tokens` | UNIQUE(`token`), INDEX(`expires_at`) | Token lookup and expiry cleanup |

## 3.6 Framework tables

| Table | Used for |
| --- | --- |
| `password_reset_tokens` | Password reset flow |
| `sessions` | Web session storage |
| `cache`, `cache_locks` | Database cache driver |
| `jobs`, `job_batches`, `failed_jobs` | Queue driver |
