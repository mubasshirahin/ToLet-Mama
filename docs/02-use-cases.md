# 2. Use Case Model

> Part of the [To-Let Mama design documentation](README.md)

## 2.1 Use case diagram

The diagram shows every actor, the use cases inside the system boundary, and the main `«include»` and `«extend»` relationships. Students and owners both inherit from **Registered User**.

```mermaid
flowchart LR
    Guest(("👤<br/>Guest"))
    User(("👤<br/>Registered<br/>User"))
    Student(("🎓<br/>Student"))
    Owner(("🏠<br/>Owner"))
    Admin(("🛡️<br/>Admin"))
    Google(("🔑<br/>Google<br/>Identity"))

    Student -.->|is a| User
    Owner -.->|is a| User

    subgraph SYS["To-Let Mama system"]
        direction TB
        UC1([Browse and search listings])
        UC2([View listing details])
        UC3([Register])
        UC4([Log in])
        UC4a([Verify university email])
        UC4b([Sign in with Google])

        UC5([Manage profile])
        UC6([Message another user])
        UC7([Read notifications])
        UC8([Report a listing])
        UC9([Submit identity verification])

        UC10([Save listing to favourites])
        UC11([Save search and get alerts])
        UC12([Request a viewing])
        UC13([Create roommate profile])
        UC14([Find roommates])

        UC15([Create listing])
        UC15a([Upload photos])
        UC15b([Auto-save draft])
        UC16([Edit or delete listing])
        UC17([Confirm or decline viewing])
        UC18([View listing analytics])
        UC19([See interested students])

        UC20([Moderate reports])
        UC21([Review verifications])
    end

    Guest --- UC1
    Guest --- UC2
    Guest --- UC3
    Guest --- UC4

    User --- UC5
    User --- UC6
    User --- UC7
    User --- UC8
    User --- UC9

    Student --- UC10
    Student --- UC11
    Student --- UC12
    Student --- UC13
    Student --- UC14

    Owner --- UC15
    Owner --- UC16
    Owner --- UC17
    Owner --- UC18
    Owner --- UC19

    Admin --- UC20
    Admin --- UC21

    UC3 -.->|«include»| UC4a
    UC4 -.->|«include»| UC4a
    UC4b -.->|«extend»| UC4
    UC4b --- Google
    UC15 -.->|«include»| UC15a
    UC15b -.->|«extend»| UC15
    UC12 -.->|«include»| UC2
```

> `UC4a` (university email check) applies to the **Student** role only. Owners may register with any email address.

## 2.2 Actor and use case matrix

| Use case | Guest | Student | Owner | Admin |
| --- | :---: | :---: | :---: | :---: |
| Browse and search listings | ✅ | ✅ | ✅ | ✅ |
| View listing details | ✅ | ✅ | ✅ | ✅ |
| Register / log in | ✅ | | | |
| Manage profile, message, notifications | | ✅ | ✅ | ✅ |
| Save favourites and searches | | ✅ | | |
| Request a viewing | | ✅ | | |
| Roommate matching | | ✅ | | |
| Create, edit and delete listings | | | ✅ | |
| Confirm or decline viewings | | | ✅ | |
| Listing analytics and interested students | | | ✅ | |
| Report a listing | | ✅ | ✅ | |
| Submit identity verification | | ✅ | ✅ | |
| Moderate reports and verifications | | | | ✅ |

## 2.3 Use case specifications

### UC-03: Register as a Student

| Field | Description |
| --- | --- |
| **Actor** | Guest |
| **Goal** | Create a student account to look for housing in Dhaka |
| **Precondition** | The guest has a university email address |
| **Postcondition** | A `users` row with `role = student` exists, and a Sanctum token is returned |
| **Main flow** | 1. Guest opens **Sign up** and picks **Student**.<br/>2. Guest enters name, university email, password and confirmation.<br/>3. System validates the fields (unique email, password of at least 8 characters, matching confirmation).<br/>4. System checks the email domain against the approved academic suffixes.<br/>5. System creates the user with a hashed password.<br/>6. System issues a token and opens the dashboard. |
| **Alternative flow** | **4a.** The domain is not academic → the system returns **422** "Student registration requires a university email" and suggests registering as an Owner. |
| **Business rules** | BR-01 |

### UC-15: Create a listing

| Field | Description |
| --- | --- |
| **Actor** | Owner |
| **Goal** | Publish a room or flat for bachelor students |
| **Precondition** | The owner is logged in with `role = owner` |
| **Postcondition** | A new `listings` row exists, the owner's draft is deleted, and matching students are notified |
| **Main flow** | 1. Owner opens **Add listing**; the system restores any saved draft.<br/>2. Owner fills in the details; the form auto-saves to `/my/draft`.<br/>3. Owner uploads up to 5 photos.<br/>4. Owner publishes.<br/>5. System validates the fields and photo limits and stores the images on the public disk.<br/>6. System creates the listing.<br/>7. System checks every saved search with alerts on and notifies the students it matches.<br/>8. System deletes the draft. |
| **Exceptions** | The user is not an owner → **403**. More than 5 photos, or the wrong type or size → **422**. |
| **Business rules** | BR-03, BR-06, BR-07 |

### UC-12: Request a viewing

| Field | Description |
| --- | --- |
| **Actor** | Student |
| **Goal** | Book a time to visit a property |
| **Precondition** | The student is logged in, and the listing is `available` and not their own |
| **Postcondition** | A `listing_appointments` row with `status = pending` exists, and the owner is notified |
| **Main flow** | 1. Student opens a listing and clicks **Request viewing**.<br/>2. Student picks a future date and time and adds an optional note.<br/>3. System checks the role, the listing status and the date.<br/>4. System creates the appointment and notifies the owner. |
| **Alternative flow** | **3a.** Not a student → **403**. **3b.** The listing is not available, or it belongs to the student → **422**. **3c.** The date is in the past → **422**. |
| **Business rules** | BR-08 |

### UC-20: Moderate a report

| Field | Description |
| --- | --- |
| **Actor** | Admin |
| **Goal** | Keep fake or harmful listings off the platform |
| **Precondition** | The user has `is_admin = true`, and at least one report is `open` |
| **Main flow** | 1. Admin opens the reports queue (30 per page).<br/>2. Admin reviews the listing and the reporter's reason.<br/>3. Admin marks it as `reviewed`, `dismissed` or `removed`.<br/>4. If `removed`, the system sets the listing to `pending`, which hides it from public view. |
| **Exceptions** | Not an admin → **403** "Administrator access required". |
| **Business rules** | BR-10, BR-11 |

## 2.4 User stories

| As a… | I want to… | So that… |
| --- | --- | --- |
| Student | sign up with my university email | owners know I'm a real student |
| Student | filter by gender policy and rent including utilities | I only see places I can live in and afford |
| Student | save a search and get alerts | I'm first to know when a matching room is listed |
| Student | find a roommate with a similar budget and area | I can share a flat and pay less |
| Owner | see which students are interested in my listing | I can follow up with serious renters |
| Owner | get my draft back if I close the browser | I don't lose a half-written listing |
| Owner | get verified | students trust my listing |
| Admin | take down a reported listing in one action | scams disappear quickly |
