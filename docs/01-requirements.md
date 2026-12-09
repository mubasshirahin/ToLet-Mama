# 1. Software Requirements Specification

> Part of the [To-Let Mama design documentation](README.md)

## 1.1 Problem statement

Thousands of university students and bachelors move to Dhaka every year. Finding a room is hard for them:

- Many landlords refuse to rent to bachelors, and the "To-Let" signs that welcome them are scattered across walls and lamp posts.
- Listings on general marketplaces mix families, commercial space and bachelors, with no way to filter for what a student needs.
- Fake listings, outdated photos and hidden utility costs waste time and money.
- There is no trusted way to contact an owner, book a viewing or find a roommate to share the rent.

## 1.2 Proposed solution

**To-Let Mama** is a web platform made **only for bachelor students in Dhaka**. It connects verified students with owners who are willing to rent to them.

| Principle | How the system supports it |
| --- | --- |
| **Students only** | A student account needs a university email (`.edu`, `.edu.bd`, `.ac.bd`, `.ac.uk`, `.ac.in`). This is checked on the server on sign-up, on login and on Google sign-in. |
| **Dhaka focused** | The product, landing page and area shortcuts (Gulshan, Banani, Dhanmondi, Mirpur, Uttara) target Dhaka neighbourhoods, and search works on area names. |
| **Trust** | Owners can be identity-verified, renters can report listings, and admins moderate both. |
| **Transparency** | Every listing shows rent together with its utility costs, its gender policy and photos of the rooms. |

## 1.3 Scope

**In scope:** student and owner accounts, listing management, search and filters, favourites, saved searches with alerts, messaging, viewing appointments, roommate matching, notifications, identity verification, listing reports and an admin moderation queue.

**Out of scope (current version):** online rent payment, signing a rental agreement, cities other than Dhaka, and native mobile apps (the web app is responsive and mobile-first instead).

## 1.4 Stakeholders and actors

| Actor | Description | How they authenticate |
| --- | --- | --- |
| **Guest** | Any visitor who is not signed in | — |
| **Student** | A bachelor student looking for a room, seat or flat in Dhaka | University email and password, or Google with a university email |
| **Owner** | A landlord or property manager who rents to students | Any email and password, or Google |
| **Admin** | A platform moderator (`is_admin = true`) | Their own account, plus the admin flag |
| **Google Identity** | External OAuth provider | Issues the ID tokens that the API verifies |

## 1.5 Functional requirements

### Authentication and accounts
| ID | Requirement | Actor |
| --- | --- | --- |
| FR-01 | The system shall let a user register as **Student** or **Owner** with a name, email and a password of at least 8 characters. | Guest |
| FR-02 | The system shall **reject a Student registration or login** unless the email ends with an approved academic domain. | Guest |
| FR-03 | The system shall support **Google sign-in**, verify the ID token on the server (audience and expiry) and apply the same academic-email rule to students. | Guest |
| FR-04 | The system shall issue a personal access token (Laravel Sanctum) on login and revoke it on logout. | All |
| FR-05 | Users shall be able to view and update their profile (phone, city, bio, avatar) and change their password. | Student, Owner |

### Listings
| ID | Requirement | Actor |
| --- | --- | --- |
| FR-06 | Only **Owners** shall be able to create, edit and delete listings. | Owner |
| FR-07 | A listing shall store a title, rent, location, type (Single Room, Shared Room, Studio, Apartment, Flat, Drawing Space), gender policy, description, amenities, rules, nearby places, availability date, utility costs and map coordinates. | Owner |
| FR-08 | A listing shall accept up to **5 photos in total** across the room, washroom and balcony galleries (JPG, PNG or WebP, 5 MB each). | Owner |
| FR-09 | The system shall **auto-save one listing draft per owner** on the server and delete it when the listing is published. | Owner |
| FR-10 | Guests and users shall be able to browse listings with filters for type, gender, price range and keyword (12 per page). | All |
| FR-11 | Listings with status `pending` shall be **hidden** from public browsing and visible only to their owner. | System |

### Discovery and engagement
| ID | Requirement | Actor |
| --- | --- | --- |
| FR-12 | Users shall be able to save and unsave listings as favourites. | Student |
| FR-13 | Users shall be able to save a search (named filter set) and opt in to alerts. | Student |
| FR-14 | When a new listing matches a saved search with alerts on (keyword in its title or location, rent within the saved maximum), the system shall **notify** that user. | System |
| FR-15 | The system shall record each listing view and show owners the monthly view count. | System |
| FR-16 | Students and owners shall be able to **message** each other, optionally about a specific listing, with an unread count. | Student, Owner |
| FR-17 | Users shall see a dashboard with total listings, active chats, saved properties and monthly visits. Owners also get per-listing analytics and a list of **interested students** (people who messaged about a listing). | Student, Owner |

### Viewings and roommates
| ID | Requirement | Actor |
| --- | --- | --- |
| FR-18 | Only a **Student** shall be able to request a viewing, and only of an `available` listing they do not own, at a future date and time. | Student |
| FR-19 | Only the listing's **Owner** shall be able to confirm, decline or cancel a viewing request. Each change notifies the student. | Owner |
| FR-20 | A student shall be able to create one **roommate profile** (preferred area, maximum rent, move-in date, gender preference, lifestyle tags, bio). | Student |
| FR-21 | Students shall be able to browse active roommate profiles filtered by area, budget and gender preference. | Student |

### Trust, safety and administration
| ID | Requirement | Actor |
| --- | --- | --- |
| FR-22 | Users shall be able to submit an identity document (JPG, PNG or PDF, 5 MB or less), which is stored on a **private** disk. | Student, Owner |
| FR-23 | Admins shall review a verification queue, download the document and mark the user as `verified` or `rejected`. | Admin |
| FR-24 | Users shall be able to report a listing (incorrect information, scam, already rented, inappropriate, other), once per listing, but never their own. | Student, Owner |
| FR-25 | Admins shall resolve reports as `reviewed`, `dismissed` or `removed`. A `removed` report **unpublishes** the listing (sets it to `pending`). | Admin |
| FR-26 | The system shall send in-app notifications for messages, viewing requests and updates, verification decisions and saved-search matches. | System |

## 1.6 Non-functional requirements

| ID | Category | Requirement |
| --- | --- | --- |
| NFR-01 | **Security** | Passwords are hashed with bcrypt. API access uses Sanctum bearer tokens. Role and ownership checks run on the server for every write. |
| NFR-02 | **Privacy** | Verification documents are stored on a private disk and can be downloaded only by admins. |
| NFR-03 | **Validation** | Every request is validated on the server (types, enums, sizes, MIME types). |
| NFR-04 | **Usability** | The interface is responsive and mobile-first, with light and dark themes, loading skeletons, empty states and accessible components. |
| NFR-05 | **Performance** | Listings are paginated (12 per page), frequent queries are indexed, and the SPA is built and minified by Vite. |
| NFR-06 | **Portability** | The whole stack runs with one command (`docker compose up`). |
| NFR-07 | **Maintainability** | The code is layered (SPA, REST API, ORM, database), uses a shared UI library and is linted with Oxlint and Pint. |
| NFR-08 | **Deployability** | Every push and pull request is linted, built and tested by GitHub Actions. When deployment is enabled, `main` is deployed automatically after CI passes, including database migrations. |
| NFR-09 | **Reliability** | Foreign keys use cascade or null-on-delete rules, so no orphaned records are left behind. |

## 1.7 Business rules

| ID | Rule | Enforced in |
| --- | --- | --- |
| BR-01 | Student email domain must end in `.edu`, `.edu.bd`, `.ac.bd`, `.ac.uk` or `.ac.in` | `AuthController::isEduEmail` |
| BR-02 | Owner accounts may use any email address | `AuthController` |
| BR-03 | Only owners can create listings | `ListingController::store` |
| BR-04 | Only the owner of a listing can update or delete it | `ListingController::update/destroy` |
| BR-05 | Pending listings return 404 to everyone except their owner | `ListingController::show` |
| BR-06 | At most 5 photos per listing in total, 5 MB each | `ListingController::validatePhotoLimit` |
| BR-07 | One draft per owner, deleted on publish | `listing_drafts.user_id UNIQUE` |
| BR-08 | Only students can request viewings, and only for available listings they don't own | `MarketplaceExtrasController::requestAppointment` |
| BR-09 | Only the listing owner can change a viewing's status | `MarketplaceExtrasController::updateAppointment` |
| BR-10 | One report per user per listing, and never on your own listing | `listing_reports UNIQUE(listing_id, user_id)` |
| BR-11 | A report resolved as `removed` sets the listing to `pending` | `MarketplaceExtrasController::resolveReport` |
| BR-12 | One roommate profile per user | `roommate_profiles.user_id UNIQUE` |
| BR-13 | A user can save a listing only once | `saved_listings UNIQUE(user_id, listing_id)` |

## 1.8 Assumptions and constraints

- Students have access to their university email account.
- Owners willing to rent to bachelors register themselves; the platform doesn't scrape listings.
- Google sign-in needs a configured OAuth client ID. Without one, email and password login still works.
- The production server runs PHP 8.4 and MySQL 8.
