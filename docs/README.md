<div align="center">

# 📐 To-Let Mama: Design Documentation

**Software engineering documentation for To-Let Mama, a rental platform for bachelor students in Dhaka.**

Every diagram on these pages was written from the actual source code: the migrations, models, controllers and routes.

</div>

## Contents

| # | Document | Contains |
| --- | --- | --- |
| 1 | [**Software Requirements Specification**](01-requirements.md) | Problem statement, scope, actors, 26 functional and 9 non-functional requirements, 13 business rules |
| 2 | [**Use Case Model**](02-use-cases.md) | Use case diagram, actor matrix, detailed use case specifications, user stories |
| 3 | [**Database Design**](03-database-design.md) | **ERD**, relationship cardinalities, data dictionary, normalization (3NF), indexes and constraints |
| 4 | [**UML Diagrams**](04-uml-diagrams.md) | **Class diagrams**, 5 **sequence diagrams**, 2 **activity diagrams**, 4 **state machine diagrams** |
| 5 | [**Data Flow Diagrams**](05-data-flow-diagrams.md) | DFD Level 0 (context), Level 1, Level 2 (authentication) |
| 6 | [**System Architecture**](06-architecture.md) | Layered architecture, **component diagram**, **deployment diagram**, CI/CD pipeline, security design, RBAC matrix |
| 7 | [**REST API Reference**](07-api-reference.md) | All 50+ endpoints with auth, roles, parameters and error codes |
| 8 | [**Testing and Project Plan**](08-testing-and-project-plan.md) | Test cases, requirements traceability matrix, **Gantt chart**, future work |

## Diagram index

| Diagram | Type | Location |
| --- | --- | --- |
| Entity Relationship Diagram | Database | [3.1](03-database-design.md#31-entity-relationship-diagram-erd) |
| Use case diagram | UML behavioural | [2.1](02-use-cases.md#21-use-case-diagram) |
| Domain class diagram | UML structural | [4.1](04-uml-diagrams.md#41-class-diagram-domain-model) |
| API-layer class diagram | UML structural | [4.2](04-uml-diagrams.md#42-class-diagram-api-layer) |
| Sequence: student registration | UML interaction | [4.3](04-uml-diagrams.md#43-sequence-diagram-student-registration-academic-email-check) |
| Sequence: Google sign-in | UML interaction | [4.4](04-uml-diagrams.md#44-sequence-diagram-google-sign-in) |
| Sequence: publish a listing | UML interaction | [4.5](04-uml-diagrams.md#45-sequence-diagram-publish-a-listing) |
| Sequence: viewing appointment | UML interaction | [4.6](04-uml-diagrams.md#46-sequence-diagram-viewing-appointment) |
| Sequence: report moderation | UML interaction | [4.7](04-uml-diagrams.md#47-sequence-diagram-report-and-moderation) |
| Activity: student finds a home | UML behavioural | [4.8](04-uml-diagrams.md#48-activity-diagram-student-finds-a-home) |
| Activity: owner listing workflow | UML behavioural | [4.9](04-uml-diagrams.md#49-activity-diagram-owner-listing-workflow) |
| State machines (listing, appointment, report, verification) | UML behavioural | [4.10 – 4.13](04-uml-diagrams.md#410-state-machine-listing) |
| DFD Level 0, 1, 2 | Structured analysis | [5](05-data-flow-diagrams.md) |
| Layered architecture | Architecture | [6.1](06-architecture.md#61-architectural-style) |
| Component diagram | UML structural | [6.2](06-architecture.md#62-component-diagram-frontend) |
| Deployment diagram | UML structural | [6.3](06-architecture.md#63-deployment-diagram) |
| CI/CD pipeline | DevOps | [6.4](06-architecture.md#64-cicd-pipeline) |
| Gantt chart | Project management | [8.4](08-testing-and-project-plan.md#84-project-timeline) |

> All diagrams are written in [Mermaid](https://mermaid.js.org/), so GitHub renders them directly and they can be edited as text next to the code.
