# 8. Testing, Traceability and Project Plan

> Part of the [To-Let Mama design documentation](README.md)

## 8.1 Automated tests

The backend uses **PHPUnit** feature tests against a real database:

```bash
docker compose exec backend php artisan test
```

| Test | What it verifies | Requirement |
| --- | --- | --- |
| `test_public_browse_hides_pending_listings_and_serves_available_ones` | Guests never see `pending` listings; available ones are returned | FR-10, FR-11, BR-05 |
| `test_owner_can_upload_and_retain_listing_photos_as_storage_urls` | Multipart upload stores files and keeps existing photos on update | FR-08, BR-06 |
| `test_owner_listing_search_and_analytics_are_scoped_to_the_owner` | "My listings" and analytics never leak another owner's data | FR-17, BR-04 |

The frontend is checked with **Oxlint** (`npm run lint`) and visually with Playwright screenshots.

## 8.2 Manual test cases

| ID | Scenario | Steps | Expected result |
| --- | --- | --- | --- |
| TC-01 | Student signs up with Gmail | Register, role Student, `x@gmail.com` | 422, university email required |
| TC-02 | Student signs up with an academic email | Register, role Student, `x@aust.edu` | 201, dashboard opens |
| TC-03 | Owner signs up with Gmail | Register, role Owner, `x@gmail.com` | 201 |
| TC-04 | Student tries to create a listing | `POST /listings` as a student | 403, "Only owners can create listings" |
| TC-05 | Owner uploads 6 photos | Publish with 6 images | 422, "up to 5 photos total" |
| TC-06 | Student books a past date | `requested_for` = yesterday | 422 |
| TC-07 | Owner books a viewing | `POST /appointments` as an owner | 403, only students |
| TC-08 | User reports their own listing | Report own listing | 422 |
| TC-09 | Admin removes a reported listing | Resolve as `removed` | Listing becomes `pending` and returns 404 publicly |
| TC-10 | Non-admin opens the admin queue | `GET /admin/reports` | 403 |
| TC-11 | Saved-search alert | Save search "Mirpur", max 8000 → owner lists in Mirpur for 7000 | Student gets the notification |
| TC-12 | Draft recovery | Fill half the form, close the tab, reopen | Form is restored |

## 8.3 Requirements traceability matrix

| Requirement | Design artefact | Implementation | Verified by |
| --- | --- | --- | --- |
| FR-02 Academic email | UC-03, Seq 4.3, DFD 1.2 | `AuthController::isEduEmail` | TC-01, TC-02 |
| FR-03 Google sign-in | Seq 4.4, DFD 1.3 | `AuthController::googleLogin` | Manual |
| FR-06 Owner-only listings | UC-15, RBAC 6.6 | `ListingController::store` | TC-04 |
| FR-08 Photo limit | Seq 4.5 | `validatePhotoLimit` | PHPUnit, TC-05 |
| FR-09 Drafts | Activity 4.9, ERD `listing_drafts` | `getDraft/saveDraft` | TC-12 |
| FR-11 Hide pending | State 4.10 | `ListingController::index/show` | PHPUnit |
| FR-14 Search alerts | Seq 4.5 | `ListingController::store` | TC-11 |
| FR-18 / FR-19 Viewings | UC-12, Seq 4.6, State 4.11 | `requestAppointment / updateAppointment` | TC-06, TC-07 |
| FR-24 / FR-25 Reports | UC-20, Seq 4.7, State 4.12 | `reportListing / resolveReport` | TC-08, TC-09, TC-10 |
| FR-22 / FR-23 Verification | State 4.13 | `submitVerification / decideVerification` | Manual |

## 8.4 Project timeline

Built from the repository's commit history: **106 commits** and **44 merged pull requests** between July and October 2026.

```mermaid
gantt
    title To-Let Mama development timeline (2026)
    dateFormat YYYY-MM-DD
    axisFormat %d %b

    section Foundation
    Project setup and React landing page   :done, f1, 2026-07-24, 2026-08-21
    Dark mode and social sign-in           :done, f2, 2026-08-21, 2026-08-23

    section Core platform
    Laravel API with MySQL                 :done, c1, 2026-08-23, 2026-08-25
    Docker and Google OAuth                :done, c2, 2026-08-25, 2026-08-27
    Favourites, views and profiles         :done, c3, 2026-08-25, 2026-08-27
    Glassmorphism theme and 3D scene       :done, c4, 2026-08-27, 2026-08-29

    section Roles and UX
    Role-based auth with edu email         :done, r1, 2026-08-29, 2026-09-06
    Listing form, messaging, dashboard     :done, r2, 2026-08-29, 2026-09-06

    section Marketplace
    Listing media and owner workflows      :done, m1, 2026-09-06, 2026-09-28
    Viewings, reports, roommates, alerts   :done, m2, 2026-09-20, 2026-10-01

    section Delivery
    CI/CD deploy pipeline                  :done, d1, 2026-10-01, 2026-10-02
    Utility costs and map coordinates      :done, d2, 2026-10-02, 2026-10-05
    Responsive nav, skeletons, a11y        :done, d3, 2026-10-02, 2026-10-05
```

## 8.5 Future work

| Area | Improvement |
| --- | --- |
| Data | Store `price` as an unsigned integer for exact range queries |
| Real-time | WebSockets (Laravel Reverb) for live chat and notifications instead of polling |
| Search | Full-text index on title, location and description; map-based search with radius |
| Trust | Email verification link for university addresses; verified-owner badge on listing cards |
| Payments | Booking deposits through a local gateway (bKash, SSLCommerz) |
| Testing | Feature tests for appointments, reports and the edu-email rule; Playwright end-to-end tests in CI |
| Scale | Queue the saved-search matching job; cache popular listing queries |
