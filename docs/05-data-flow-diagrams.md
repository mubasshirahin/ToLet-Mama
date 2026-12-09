# 5. Data Flow Diagrams (DFD)

> Part of the [To-Let Mama design documentation](README.md)

The DFDs use **Gane-Sarson style** notation:

| Symbol | Meaning |
| --- | --- |
| Rectangle | External entity |
| Rounded box | Process |
| Open-ended cylinder | Data store |
| Arrow | Data flow, labelled with the data that moves |

## 5.1 Level 0: context diagram

The whole system is treated as one process, showing what flows between it and the outside world.

```mermaid
flowchart LR
    S[Student]
    O[Owner]
    A[Admin]
    G[Google Identity]

    P0(("0<br/>To-Let Mama<br/>System"))

    S -- "registration (edu email), search filters,<br/>messages, viewing requests, roommate profile, reports" --> P0
    P0 -- "listings, matches, alerts,<br/>notifications, appointment status" --> S

    O -- "listing details and photos, drafts,<br/>appointment decisions, messages" --> P0
    P0 -- "analytics, interested students,<br/>viewing requests, notifications" --> O

    A -- "report decisions,<br/>verification decisions" --> P0
    P0 -- "report queue, verification queue,<br/>ID documents" --> A

    P0 -- "ID token" --> G
    G -- "verified claims<br/>(sub, email, aud, exp)" --> P0
```

## 5.2 Level 1: main processes

```mermaid
flowchart TB
    S[Student]
    O[Owner]
    A[Admin]
    G[Google Identity]

    P1("1.0<br/>Authenticate<br/>and manage accounts")
    P2("2.0<br/>Manage<br/>listings")
    P3("3.0<br/>Search and<br/>discover")
    P4("4.0<br/>Communicate<br/>(messages)")
    P5("5.0<br/>Schedule<br/>viewings")
    P6("6.0<br/>Match<br/>roommates")
    P7("7.0<br/>Moderate and<br/>verify")
    P8("8.0<br/>Notify<br/>users")

    D1[("D1 Users")]
    D2[("D2 Listings")]
    D3[("D3 Listing drafts")]
    D4[("D4 Saved listings and searches")]
    D5[("D5 Listing views")]
    D6[("D6 Messages")]
    D7[("D7 Appointments")]
    D8[("D8 Roommate profiles")]
    D9[("D9 Reports")]
    D10[("D10 Notifications")]
    D11[("D11 Access tokens")]
    FS[("F1 Photo storage<br/>(public disk)")]
    FP[("F2 ID documents<br/>(private disk)")]

    S -- credentials --> P1
    O -- credentials --> P1
    P1 -- ID token --> G
    G -- claims --> P1
    P1 <--> D1
    P1 -- token --> D11
    P1 -- token --> S

    O -- listing data and photos --> P2
    P2 <--> D3
    P2 --> D2
    P2 --> FS
    P2 -- check saved searches --> D4
    P2 -- match event --> P8

    S -- filters --> P3
    P3 -- query --> D2
    D2 -- results --> P3
    P3 -- listings --> S
    P3 -- view record --> D5
    S -- favourite or saved search --> P3
    P3 --> D4
    D5 -- monthly views --> O

    S -- message --> P4
    O -- message --> P4
    P4 <--> D6
    P4 -- new message event --> P8

    S -- viewing request --> P5
    O -- decision --> P5
    P5 <--> D7
    P5 -- request or update event --> P8

    S -- roommate profile and filters --> P6
    P6 <--> D8
    P6 -- matches --> S

    S -- report --> P7
    O -- ID document --> P7
    P7 --> FP
    P7 <--> D9
    A -- decisions --> P7
    P7 -- queues --> A
    P7 -- verification status --> D1
    P7 -- takedown --> D2
    P7 -- decision event --> P8

    P8 --> D10
    D10 -- bell and unread count --> S
    D10 -- bell and unread count --> O
```

## 5.3 Level 2: process 1.0, authentication

```mermaid
flowchart LR
    U[Student or Owner]
    G[Google Identity]
    D1[("D1 Users")]
    D11[("D11 Access tokens")]

    P11("1.1<br/>Validate input")
    P12("1.2<br/>Check academic<br/>email domain")
    P13("1.3<br/>Verify Google<br/>ID token")
    P14("1.4<br/>Create or<br/>link account")
    P15("1.5<br/>Check password")
    P16("1.6<br/>Issue token")

    U -- "register or login form" --> P11
    U -- "Google credential" --> P13
    P13 -- id_token --> G
    G -- "aud, exp, email, sub" --> P13
    P13 -- email --> P12
    P11 -- "email, role" --> P12
    P12 -- "rejected (student, non-edu)" --> U
    P12 -- "approved register" --> P14
    P12 -- "approved login" --> P15
    P15 -- lookup --> D1
    P14 <--> D1
    P14 --> P16
    P15 -- "valid" --> P16
    P16 --> D11
    P16 -- "user and bearer token" --> U
```
