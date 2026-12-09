# 4. UML Diagrams

> Part of the [To-Let Mama design documentation](README.md)

| # | Diagram | UML type | What it shows |
| --- | --- | --- | --- |
| 4.1 | Domain class diagram | Structural | Eloquent models, attributes, methods and associations |
| 4.2 | Controller class diagram | Structural | API layer and its dependencies |
| 4.3 | Student registration | Sequence | Academic email check |
| 4.4 | Google sign-in | Sequence | Server-side OAuth token verification |
| 4.5 | Publish a listing | Sequence | Upload, persistence and saved-search alerts |
| 4.6 | Viewing appointment | Sequence | Request, confirm and notify between student and owner |
| 4.7 | Report moderation | Sequence | Report, admin decision and listing takedown |
| 4.8 | Find a home | Activity | A student's end-to-end journey |
| 4.9 | Owner listing workflow | Activity | Draft → publish → manage |
| 4.10 – 4.13 | Lifecycles | State machine | Listing, appointment, report, verification |

---

## 4.1 Class diagram: domain model

```mermaid
classDiagram
    direction LR

    class User {
        +int id
        +string name
        +string email
        +string role
        +string google_id
        +bool is_admin
        +string verification_status
        +listings() HasMany~Listing~
        +sentMessages() HasMany~Message~
        +receivedMessages() HasMany~Message~
        +savedListings() BelongsToMany~Listing~
        +roommateProfile() HasOne~RoommateProfile~
        +savedSearches() HasMany~SavedSearch~
        +notify(Notification)
        +createToken(name) NewAccessToken
    }

    class Listing {
        +int id
        +int user_id
        +string title
        +string price
        +string location
        +string type
        +string gender
        +string status
        +array images
        +array amenities
        +array utility_costs
        +float latitude
        +float longitude
        +user() BelongsTo~User~
        +savedByUsers() BelongsToMany~User~
        +views() HasMany~ListingView~
    }

    class ListingDraft {
        +int user_id
        +array data
        +user() BelongsTo~User~
    }

    class ListingView {
        +int listing_id
        +int user_id
        +string ip_address
    }

    class SavedListing {
        +int user_id
        +int listing_id
    }

    class Message {
        +int sender_id
        +int receiver_id
        +int listing_id
        +string body
        +bool read
        +sender() BelongsTo~User~
        +receiver() BelongsTo~User~
        +listing() BelongsTo~Listing~
    }

    class ListingAppointment {
        +int listing_id
        +int student_id
        +int owner_id
        +datetime requested_for
        +string status
        +string note
        +listing() BelongsTo~Listing~
        +student() BelongsTo~User~
        +owner() BelongsTo~User~
    }

    class ListingReport {
        +int listing_id
        +int user_id
        +string reason
        +string status
    }

    class RoommateProfile {
        +int user_id
        +string preferred_location
        +int max_rent
        +string gender_preference
        +array preferences
        +bool is_active
    }

    class SavedSearch {
        +int user_id
        +string name
        +array filters
        +bool alerts_enabled
    }

    class MarketplaceNotice {
        <<Notification>>
        -string title
        -string body
        -string url
        +via(notifiable) array
        +toArray(notifiable) array
    }

    User "1" --> "0..*" Listing : owns
    User "1" --> "0..1" ListingDraft : drafts
    User "1" --> "0..1" RoommateProfile : has
    User "1" --> "0..*" SavedSearch : saves
    User "1" --> "0..*" Message : sends / receives
    User "1" --> "0..*" ListingAppointment : requests / hosts
    User "1" --> "0..*" ListingReport : files
    Listing "1" *-- "0..*" ListingView : composition
    Listing "1" *-- "0..*" ListingAppointment : composition
    Listing "1" *-- "0..*" ListingReport : composition
    Listing "0..1" o-- "0..*" Message : about
    User "1" --> "0..*" SavedListing : favourites
    Listing "1" --> "0..*" SavedListing : saved in
    User ..> MarketplaceNotice : receives via database channel
```

> **Composition (◆)** means the child can't exist without its listing: the foreign keys use `cascadeOnDelete`. **Aggregation (◇)** on messages means a message survives when its listing is deleted (`nullOnDelete`).

## 4.2 Class diagram: API layer

```mermaid
classDiagram
    direction TB
    class Controller {
        <<abstract>>
    }
    class AuthController {
        -isEduEmail(email) bool
        +register(Request) JsonResponse
        +login(Request) JsonResponse
        +googleLogin(Request) JsonResponse
        +logout(Request) JsonResponse
        +me(Request) JsonResponse
    }
    class ListingController {
        +index(Request) JsonResponse
        +show(Listing) JsonResponse
        +store(Request) JsonResponse
        +update(Request, Listing) JsonResponse
        +destroy(Request, Listing) JsonResponse
        +my(Request) JsonResponse
        +myAnalytics(Request) JsonResponse
        +getDraft(Request) JsonResponse
        +saveDraft(Request) JsonResponse
        +deleteDraft(Request) JsonResponse
        +interested(Request, Listing) JsonResponse
        -validatePhotoLimit(Request) void
        -applyPhotoFields(Request, array, bool) array
    }
    class MarketplaceExtrasController {
        +requestAppointment(Request, Listing)
        +updateAppointment(Request, id)
        +reportListing(Request, Listing)
        +resolveReport(Request, id)
        +submitVerification(Request)
        +decideVerification(Request, id)
        +roommates(Request)
        +saveRoommateProfile(Request)
        +saveSearch(Request)
        +notifications(Request)
        -requireAdmin(Request) void
    }
    class MessageController {
        +index(Request)
        +conversation(Request, userId)
        +send(Request)
        +unreadCount(Request)
    }
    class FavoritesController {
        +index(Request)
        +toggle(Request, listingId)
        +store(Request, listingId)
        +destroy(Request, listingId)
    }
    class DashboardController {
        +stats(Request)
    }
    class ListingViewController {
        +record(Request, Listing)
        +monthlyCount(Listing)
    }
    class ProfileController {
        +show(Request)
        +update(Request)
        +changePassword(Request)
    }
    class Sanctum {
        <<middleware>>
        +handle(Request, next)
    }

    Controller <|-- AuthController
    Controller <|-- ListingController
    Controller <|-- MarketplaceExtrasController
    Controller <|-- MessageController
    Controller <|-- FavoritesController
    Controller <|-- DashboardController
    Controller <|-- ListingViewController
    Controller <|-- ProfileController
    Sanctum ..> ListingController : guards writes
    Sanctum ..> MarketplaceExtrasController : guards all
    Sanctum ..> MessageController : guards all
```

---

## 4.3 Sequence diagram: student registration (academic email check)

```mermaid
sequenceDiagram
    autonumber
    actor S as Student
    participant UI as React SPA<br/>(SignUpPage)
    participant API as Laravel API<br/>(AuthController)
    participant DB as MySQL

    S->>UI: Pick "Student", enter name, email, password
    UI->>API: POST /api/auth/register {role: student}
    API->>API: validate(name, email unique, password ≥ 8, confirmed)
    alt validation fails
        API-->>UI: 422 field errors
    end
    API->>API: isEduEmail(email)?
    alt not .edu / .edu.bd / .ac.bd / .ac.uk / .ac.in
        API-->>UI: 422 "Student registration requires a university email"
        UI-->>S: Show error and suggest registering as Owner
    else academic domain
        API->>DB: INSERT users (role = student, password = bcrypt)
        DB-->>API: user
        API->>DB: INSERT personal_access_tokens
        API-->>UI: 201 {user, token}
        UI->>UI: store token, set Authorization header
        UI-->>S: Redirect to /dashboard
    end
```

## 4.4 Sequence diagram: Google sign-in

```mermaid
sequenceDiagram
    autonumber
    actor U as User
    participant UI as React SPA
    participant GIS as Google Identity<br/>Services
    participant API as AuthController
    participant G as oauth2.googleapis.com<br/>/tokeninfo
    participant DB as MySQL

    U->>UI: Click "Continue with Google" (role = student | owner)
    UI->>GIS: Open Google prompt
    GIS-->>UI: ID token (JWT credential)
    UI->>API: POST /api/auth/google {credential, role}
    API->>G: GET tokeninfo?id_token=…
    G-->>API: {aud, exp, sub, email, name, picture}
    API->>API: aud == GOOGLE_CLIENT_ID? and exp > now?
    alt invalid or expired token
        API-->>UI: 401
    else role = student and email not academic
        API-->>UI: 403 "Student login requires a university email"
    else valid
        API->>DB: find user by google_id, then by email
        alt user exists
            API->>DB: link google_id and avatar
        else new user
            API->>DB: INSERT users (role = requested role)
        end
        API->>DB: create Sanctum token
        API-->>UI: 200 {user, token}
    end
```

## 4.5 Sequence diagram: publish a listing

```mermaid
sequenceDiagram
    autonumber
    actor O as Owner
    participant UI as ListingFormPage
    participant API as ListingController
    participant FS as Public disk<br/>(storage/listings)
    participant DB as MySQL
    participant N as Notification<br/>channel

    O->>UI: Open /listings/new
    UI->>API: GET /api/my/draft
    API-->>UI: saved draft or null
    loop while editing
        UI->>API: POST /api/my/draft {data}
    end
    O->>UI: Publish
    UI->>API: POST /api/listings (multipart)
    API->>API: role == owner? else 403
    API->>API: validate fields and validatePhotoLimit (≤ 5)
    loop each photo
        API->>FS: store(file)
        FS-->>API: public URL
    end
    API->>DB: INSERT listings
    API->>DB: SELECT saved_searches WHERE alerts_enabled
    loop each saved search
        API->>API: keyword in title or location AND price ≤ max_price?
        opt match
            API->>N: notify(student, "New listing matches your search")
        end
    end
    API->>DB: DELETE listing_drafts WHERE user_id
    API-->>UI: 201 listing
    UI-->>O: Redirect to the new listing
```

## 4.6 Sequence diagram: viewing appointment

```mermaid
sequenceDiagram
    autonumber
    actor S as Student
    actor O as Owner
    participant API as MarketplaceExtrasController
    participant DB as MySQL
    participant N as Notifications

    S->>API: POST /api/listings/{id}/appointments {requested_for, note}
    API->>API: role == student? (403)<br/>listing available and not own? (422)<br/>requested_for after now? (422)
    API->>DB: INSERT listing_appointments (status = pending)
    API->>N: notify(owner, "Viewing request")
    API-->>S: 201 appointment

    O->>API: GET /api/appointments
    API-->>O: appointments where owner_id = me
    O->>API: PUT /api/appointments/{id} {status: confirmed | declined | cancelled}
    API->>API: appointment.owner_id == me? (403)
    API->>DB: UPDATE status
    API->>N: notify(student, "Your viewing request is confirmed")
    API-->>O: 200
    N-->>S: Bell badge updates (unread count)
```

## 4.7 Sequence diagram: report and moderation

```mermaid
sequenceDiagram
    autonumber
    actor R as Reporter
    actor A as Admin
    participant API as MarketplaceExtrasController
    participant DB as MySQL

    R->>API: POST /api/listings/{id}/reports {reason, details}
    API->>API: listing.user_id != me? (422)
    API->>DB: updateOrCreate listing_reports (status = open)
    API-->>R: 201 "Report sent for review"

    A->>API: GET /api/admin/reports
    API->>API: requireAdmin() (403)
    API-->>A: paginated reports with listing and reporter
    A->>API: PUT /api/admin/reports/{id} {status}
    alt status = removed
        API->>DB: UPDATE report status = removed
        API->>DB: UPDATE listings SET status = pending
        Note over DB: Listing is now hidden from public browse<br/>and returns 404 to non-owners
    else reviewed or dismissed
        API->>DB: UPDATE report status
    end
    API-->>A: 200
```

---

## 4.8 Activity diagram: student finds a home

```mermaid
flowchart TD
    start((●)) --> A[Open To-Let Mama]
    A --> B{Has account?}
    B -- No --> C[Sign up as Student]
    C --> D{University email?}
    D -- No --> C2[Rejected: use .edu / .ac.bd email] --> C
    D -- Yes --> E[Account created]
    B -- Yes --> F[Log in]
    E --> G
    F --> G[Search listings by area, rent, type, gender]
    G --> H{Found a match?}
    H -- No --> I[Save search with alerts] --> J[/Wait for notification/] --> G
    H -- Yes --> K[Open listing details<br/>photos, utilities, rules, map]
    K --> L{Want to share rent?}
    L -- Yes --> M[Find roommate by area and budget] --> N
    L -- No --> N[Message the owner]
    N --> O[Request a viewing]
    O --> P{Owner response}
    P -- Declined --> G
    P -- Confirmed --> Q[Visit the property]
    Q --> R{Satisfied?}
    R -- No --> G
    R -- Yes --> S[Agree with owner and move in]
    S --> stop(((●)))
    K -. suspicious .-> T[Report listing]
```

## 4.9 Activity diagram: owner listing workflow

```mermaid
flowchart TD
    start((●)) --> A[Log in as Owner]
    A --> B{Verified?}
    B -- No --> C[Upload ID document] --> C1[/Admin reviews/] --> B
    B -- Yes --> D
    B -- Skip for now --> D[Open Add listing]
    D --> E{Draft exists?}
    E -- Yes --> F[Restore draft]
    E -- No --> G[Empty form]
    F --> H
    G --> H[Fill details, utilities, rules, location]
    H --> I[Upload up to 5 photos]
    I -. autosave .-> H
    I --> J{Valid?}
    J -- No --> H
    J -- Yes --> K[Publish]
    K --> L[(Listing available)]
    L --> M[Students view, save, message]
    M --> N[Review dashboard analytics<br/>and interested students]
    N --> O{Viewing request?}
    O -- Yes --> P[Confirm or decline]
    P --> Q{Rented?}
    O -- No --> Q
    Q -- Yes --> R[Set status to Booked]
    Q -- No --> M
    R --> stop(((●)))
```

---

## 4.10 State machine: listing

```mermaid
stateDiagram-v2
    [*] --> Draft : owner starts form
    Draft --> Draft : autosave
    Draft --> Available : publish
    [*] --> Available : publish directly
    Available --> Booked : owner marks rented
    Booked --> Available : tenant leaves
    Available --> Pending : owner hides it
    Available --> Pending : admin removes it after a report
    Pending --> Available : owner republishes
    Available --> [*] : owner deletes
    Booked --> [*] : owner deletes
    Pending --> [*] : owner deletes

    note right of Pending
        Hidden from public browse.
        GET /listings/{id} returns 404
        to everyone except the owner.
    end note
```

## 4.11 State machine: viewing appointment

```mermaid
stateDiagram-v2
    [*] --> Pending : student requests a future slot
    Pending --> Confirmed : owner confirms
    Pending --> Declined : owner declines
    Pending --> Cancelled : owner cancels
    Confirmed --> Cancelled : owner cancels
    Declined --> [*]
    Cancelled --> [*]
    Confirmed --> [*] : viewing happens

    note left of Pending
        Each transition sends
        the student a notification.
    end note
```

## 4.12 State machine: listing report

```mermaid
stateDiagram-v2
    [*] --> Open : user reports
    Open --> Open : same user reports again (updateOrCreate)
    Open --> Reviewed : admin
    Open --> Dismissed : admin
    Open --> Removed : admin
    Removed --> [*] : listing set to pending
    Reviewed --> [*]
    Dismissed --> [*]
```

## 4.13 State machine: identity verification

```mermaid
stateDiagram-v2
    [*] --> Unverified : account created
    Unverified --> PendingReview : upload document
    PendingReview --> Verified : admin approves
    PendingReview --> Rejected : admin rejects
    Rejected --> PendingReview : upload a new document
    Verified --> PendingReview : upload a new document
    Verified --> [*]
```
