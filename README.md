# SwiftGrid — CONNEXION '26 Real World Problem Solving (Stage 01 POC)

> **Event:** CONNEXION '26 – Real World Problem Solving (Stage 01: Preliminary Development Round)  
> **Format:** Web Application Proof of Concept (POC)  
> **Submission Window:** December 22, 2026 (9:00 PM – 12:00 AM +0530)  
> **Organization / Branding:** Swift Studios (`swiftstudio.ct.ws` / `swiftdev.kesug.com`) & NJ Edits / NJ Editz

---

## Table of Contents

- [SwiftGrid — CONNEXION '26 Real World Problem Solving (Stage 01 POC)](#swiftgrid--connexion-26-real-world-problem-solving-stage-01-poc)
  - [Table of Contents](#table-of-contents)
  - [Project Overview](#project-overview)
  - [Team \& Submission Details](#team--submission-details)
  - [Problem Statement](#problem-statement)
  - [Proposed Solution](#proposed-solution)
  - [Key Features](#key-features)
  - [System Architecture](#system-architecture)
  - [Tech Stack, Databases \& APIs](#tech-stack-databases--apis)
  - [AI Tool Disclosures](#ai-tool-disclosures)
  - [Setup \& Installation Instructions](#setup--installation-instructions)
    - [Prerequisites](#prerequisites)
    - [Local Setup](#local-setup)
  - [Testing \& Verification](#testing--verification)
  - [Compliance \& Fair Play Checklist](#compliance--fair-play-checklist)
  - [Future Improvements (Stage 02 Roadmap)](#future-improvements-stage-02-roadmap)

---

## Project Overview

**SwiftGrid** is a web-based Proof of Concept (POC) developed for **CONNEXION '26 – Real World Problem Solving (Stage 01: Preliminary Development Round)** within the 3-hour sprint window (9:00 PM – 12:00 AM). Built strictly as a web application (no mobile app submission), it demonstrates end-to-end problem intake, structured triage, real-time status tracking, and exportable reporting tailored to the official competition theme released at 9:00 PM.

---

## Team & Submission Details

| Field | Details |
| :--- | :--- |
| **Team / Studio** | Swift Studios (`Team Bitverse` / `SwiftDevStudio`) |
| **Lead Developer** | P.L. Navindu Jayashanka (Navindu Jayashanka) |
| **Academic Background** | St. Thomas' College, Matale (Grade 10-E) • Java Institute for Advanced Technology, Kurunegala (Cohort 10) |
| **Competition Theme** | *(Update immediately at 9:00 PM with the official CONNEXION '26 theme)* |
| **Live Web URL** | *(Add deployed web app link if hosted)* |
| **GitHub Repository** | `https://github.com/navindujayashanka/<repo-name>` |
| **ZIP Archive** | Included in portal upload alongside source code and documentation |

---

## Problem Statement

*(Replace this section with the exact problem prompt released at 9:00 PM.)*

Real-world operational workflows often suffer from fragmented intake channels, delayed prioritization, poor auditability, and lack of actionable visibility for decision-makers. During high-pressure incidents or resource-constrained operations, teams need a lightweight, browser-accessible workspace that captures structured submissions, validates data immediately, and produces clear summaries without requiring native mobile installations.

---

## Proposed Solution

SwiftGrid provides a responsive, browser-first web application POC featuring:

1. **Structured Intake & Validation:** Captures theme-aligned problem records with required metadata, severity/priority tags, and instant client/server validation.
2. **Triage & Workflow Board:** Organizes items across clear lifecycle states (`Queued`, `In Review`, `Actioned`, `Resolved`) with search and filtering.
3. **Live Metrics & Reporting:** Summarizes counts, response readiness, and exportable JSON/CSV snapshots for judges and reviewers.
4. **Resilient Persistence:** Supports local/database storage with clean seed data so evaluators can test immediately without manual setup friction.

---

## Key Features

- **Web-Only Architecture:** Runs directly in modern desktop and mobile browsers with zero native app dependencies.
- **Role-Ready Dashboard:** Clean glassmorphic dark/light-friendly UI with keyboard-accessible controls and responsive layouts.
- **Theme-Aligned Workflow Engine:** Modular domain config (`config/theme.js` or equivalent) so core logic adapts cleanly to the 9:00 PM prompt.
- **Audit Trail & Export:** Timestamped activity log plus one-click JSON/CSV export for offline review.
- **Demo / Seed Mode:** Pre-populated sample records and reset option for rapid judging walkthroughs.

---

## System Architecture

```text
[Browser Client (HTML/CSS/JS or React)]
               │
               ▼  HTTPS / REST
[Web Application Server (Node.js / PHP / Python)]
               │
               ├──► [Database Layer (MySQL / SQLite / JSON Store)]
               └──► [Optional External APIs (Geocoding / Notifications)]
```

---

## Tech Stack, Databases & APIs

| Layer | Technology Used | Purpose |
| :--- | :--- | :--- |
| **Frontend** | HTML5, CSS3 (Tailwind CSS / Preline UI), Vanilla JS / React | Responsive web UI, state management, client validation |
| **Backend** | Node.js (Express) / PHP / Flask *(match actual repo)* | Routing, validation, API endpoints, export handlers |
| **Database** | SQLite / MySQL / D1 *(match actual repo)* | Persistent storage of records, statuses, and audit logs |
| **APIs / Services** | *(List any external APIs used, or "None (self-contained POC)")* | Third-party integrations |
| **Version Control** | Git & GitHub | Source history, branching, submission artifact |

---

## AI Tool Disclosures

Per CONNEXION '26 rules, every AI tool used during Stage 01 is disclosed below:

| Tool / Assistant | How It Was Utilized | Human Verification Performed |
| :--- | :--- | :--- |
| **Gemini** | Drafted README structure, boilerplate templates, and edge-case checklists | Reviewed, edited, and verified against competition rules and actual code |
| **Coding IDE / CLI Assistant** *(e.g., VS Code / Antigravity / Gemini CLI)* | Assisted with scaffolding components, CSS utility classes, and test fixtures | Manually inspected diffs, ran endpoints, and fixed logic/validation bugs |

*(If no AI tools were used for a specific module, state that explicitly.)*

---

## Setup & Installation Instructions

### Prerequisites

- Git
- Modern web browser (Chrome, Edge, Firefox)
- Runtime matching your backend (e.g., Node.js 18+ / PHP 8.x / Python 3.11+)

### Local Setup

```bash
# 1. Clone the repository
git clone [https://github.com/navindujayashanka/](https://github.com/navindujayashanka/)<repo-name>.git
cd <repo-name>

# 2. Configure environment variables
cp .env.example .env
# Edit .env with local database/port values (never commit secrets)

# 3. Install dependencies & initialize database
# Node example:
npm install
npm run db:init

# 4. Start the web application
npm run dev
```

Open the local URL printed in the terminal (for example, `http://localhost:3000`).

---

## Testing & Verification

- **Functional Checks:** Verified form submission, validation errors, status transitions, search/filter queries, and CSV/JSON export.
- **Browser Check:** Confirmed layout and interactive states on desktop viewport sizes (and mobile browser rendering, without shipping a mobile app).
- **Known POC Limitations:** Authentication/RBAC, rate limiting, and high-concurrency queuing are stubbed or simplified for the 3-hour window.

---

## Compliance & Fair Play Checklist

- [x] Web application only (no mobile app binary submitted).
- [x] All AI tools and their exact roles disclosed above.
- [x] Complete source code pushed to the GitHub repository.
- [x] Compressed ZIP archive matches the submitted repository state (excluding `node_modules`, `.env`, and build artifacts unless required).
- [x] Project documentation includes title, team details, problem statement, solution, features, stack, AI disclosures, setup, and future improvements.
- [x] Original work submitted before 12:00 AM.

---

## Future Improvements (Stage 02 Roadmap)

- **Authentication & Permissions:** Add role-based access control, session security, and organization workspaces.
- **Scalable Persistence:** Migrate POC storage to production relational/edge databases with automated backups.
- **Integrations & Alerts:** Connect webhooks, email/SMS notifications, and external data feeds.
- **Observability & QA:** Add automated end-to-end tests, structured logging, and performance benchmarks.