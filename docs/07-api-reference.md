# 7. REST API Reference

> Part of the [To-Let Mama design documentation](README.md)

- **Base URL:** `/api`
- **Format:** JSON (photo and document uploads use `multipart/form-data`)
- **Auth:** send `Authorization: Bearer <token>` on routes marked 🔒. You get a token from register, login or Google sign-in.

### Common responses

| Code | Meaning |
| --- | --- |
| `200` / `201` | Success / created |
| `401` | Missing or invalid token, or wrong credentials |
| `403` | Wrong role, not the owner, not an admin, or a student without a university email |
| `404` | Not found, or a pending listing viewed by someone who isn't its owner |
| `422` | Validation failed (the body contains `errors`) |

## Authentication

| Method | Endpoint | Auth | Body | Notes |
| --- | --- | :---: | --- | --- |
| POST | `/auth/register` | | `name, email, password, password_confirmation, role` | Students need an academic email → 422 |
| POST | `/auth/login` | | `email, password, role?` | `role=student` with a non-academic email → 403 |
| POST | `/auth/google` | | `credential, role?` | Verified with Google `tokeninfo` (aud, exp) |
| POST | `/auth/logout` | 🔒 | | Revokes the current token |
| GET | `/auth/me` | 🔒 | | The current user |

## Profile and dashboard

| Method | Endpoint | Auth | Notes |
| --- | --- | :---: | --- |
| GET | `/profile` | 🔒 | |
| PUT | `/profile` | 🔒 | name, phone, city, bio, avatar |
| PUT | `/profile/password` | 🔒 | current password plus the new one |
| POST | `/profile/verification` | 🔒 | `document` (jpg/png/pdf, ≤ 5 MB), `phone?` → status `pending` |
| GET | `/dashboard/stats` | 🔒 | total_listings, active_chats, saved_properties, monthly_visits |

## Listings

| Method | Endpoint | Auth | Role | Notes |
| --- | --- | :---: | --- | --- |
| GET | `/listings` | | any | Filters: `type, gender, status, search, min_price, max_price`. 12 per page. Pending listings are excluded. |
| GET | `/listings/{id}` | | any | Pending → 404 unless you are the owner |
| POST | `/listings` | 🔒 | owner | Multipart, ≤ 5 photos in total. Triggers saved-search alerts. |
| PUT | `/listings/{id}` | 🔒 | owner (own) | |
| DELETE | `/listings/{id}` | 🔒 | owner (own) | |
| GET | `/my/listings` | 🔒 | owner | `search, status` |
| GET | `/my/listings/analytics` | 🔒 | owner | Monthly views and inquiries per listing |
| GET · POST · DELETE | `/my/draft` | 🔒 | owner | Server-side autosave |
| POST | `/listings/{id}/view` | 🔒 | any | Records a view |
| GET | `/listings/{id}/views/monthly` | 🔒 | any | |
| GET | `/listings/{id}/interested` | 🔒 | owner (own) | Students who messaged about this listing |

## Favourites and saved searches

| Method | Endpoint | Auth | Notes |
| --- | --- | :---: | --- |
| GET | `/favorites` | 🔒 | Also available as `/users/favorites` |
| POST | `/favorites/{id}` | 🔒 | Toggle |
| DELETE | `/favorites/{id}` | 🔒 | |
| GET | `/saved-searches` | 🔒 | |
| POST | `/saved-searches` | 🔒 | `name, filters{search, max_price…}, alerts_enabled` |
| DELETE | `/saved-searches/{id}` | 🔒 | |

## Messages and notifications

| Method | Endpoint | Auth | Notes |
| --- | --- | :---: | --- |
| GET | `/messages` | 🔒 | Conversation list |
| GET | `/messages/{userId}` | 🔒 | Thread with one user |
| POST | `/messages` | 🔒 | `receiver_id, body, listing_id?` → notifies the receiver |
| GET | `/messages/unread/count` | 🔒 | |
| GET | `/notifications` | 🔒 | The latest 50 |
| GET | `/notifications/unread/count` | 🔒 | |
| POST | `/notifications/{id}/read` | 🔒 | |

## Viewings and roommates

| Method | Endpoint | Auth | Role | Notes |
| --- | --- | :---: | --- | --- |
| GET | `/appointments` | 🔒 | any | Where you are the student or the owner |
| POST | `/listings/{id}/appointments` | 🔒 | student | `requested_for` (future), `note?`. The listing must be available and not yours. |
| PUT | `/appointments/{id}` | 🔒 | owner (own) | `status: confirmed, declined or cancelled` |
| GET | `/roommates` | 🔒 | any | `location, max_rent, gender_preference`. 24 per page. |
| GET · PUT | `/roommates/profile` | 🔒 | any | Upsert, one per user |

## Trust and safety (admin)

| Method | Endpoint | Auth | Role | Notes |
| --- | --- | :---: | --- | --- |
| POST | `/listings/{id}/reports` | 🔒 | any (not own) | `reason` (enum), `details?` |
| GET | `/admin/reports` | 🔒 | admin | 30 per page |
| PUT | `/admin/reports/{id}` | 🔒 | admin | `status: reviewed, dismissed or removed`. `removed` hides the listing. |
| GET | `/admin/verifications` | 🔒 | admin | Users with a pending verification |
| GET | `/admin/verifications/{id}/document` | 🔒 | admin | Download from the private disk |
| PUT | `/admin/verifications/{id}` | 🔒 | admin | `status: verified or rejected` → notifies the user |

## Example

```http
POST /api/auth/register
Content-Type: application/json

{
  "name": "Rahim Uddin",
  "email": "rahim@student.aust.edu",
  "password": "secret123",
  "password_confirmation": "secret123",
  "role": "student"
}
```

```json
201 Created
{
  "user": { "id": 7, "name": "Rahim Uddin", "email": "rahim@student.aust.edu", "role": "student" },
  "token": "12|Qx3…"
}
```

The same request with `"email": "rahim@gmail.com"` returns **422**: *"Student registration requires a university email (.edu / .ac.bd)."*
