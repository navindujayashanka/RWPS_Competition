<p align="center">
  <img src="./assets/hero-banner.jpeg" alt="CONNEXION '26 Stage 01 Hero Banner" width="100%" />
</p>

<h1 align="center">[YOUR PROJECT TITLE]</h1>

<p align="center">
  <strong>CONNEXION '26 – Real World Problem Solving • Stage 01: Preliminary Development Round</strong>
</p>

<p align="center">
  <img src="https://readme-typing-svg.demolab.com?font=JetBrains+Mono&weight=600&size=19&pause=1200&color=38BDF8&center=true&vCenter=true&repeat=true&width=760&lines=3-Hour+Real+World+Problem+Solving+Sprint+(9%3A00+PM+%E2%80%93+12%3A00+AM);Theme-Adaptive+Web+POC+%E2%80%A2+Liquid+Glass+UI+%26+60fps+Motion;Built+for+Speed%2C+Clarity%2C+and+Judge+Evaluation" alt="Animated Typing Banner" />
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Event-CONNEXION%20%2726-0ea5e9?style=for-the-badge" alt="CONNEXION '26" />
  <img src="https://img.shields.io/badge/Round-Stage%2001%20POC-a855f7?style=for-the-badge" alt="Stage 01 POC" />
  <img src="https://img.shields.io/badge/Format-Web%20App%20Only-10b981?style=for-the-badge" alt="Web Application Only" />
  <img src="https://img.shields.io/badge/Window-9%3A00%20PM%20%E2%80%93%2012%3A00%20AM-f59e0b?style=for-the-badge" alt="Sprint Window" />
  <img src="https://img.shields.io/badge/Status-Submission%20Ready-22c55e?style=for-the-badge" alt="Status" />
</p>

<p align="center">
  <a href="#scenario-drop-in-900-pm-reveal">Scenario</a> •
  <a href="#team--submission-details">Team</a> •
  <a href="#proposed-solution--key-features">Features</a> •
  <a href="#animations--visual-polish">Motion & UI</a> •
  <a href="#system-architecture">Architecture</a> •
  <a href="#tech-stack-databases--apis">Tech Stack</a> •
  <a href="#ai-tool-disclosures">AI Disclosures</a> •
  <a href="#setup--installation">Setup</a> •
  <a href="#stage-02-roadmap">Roadmap</a>
</p>

<img src="https://capsule-render.vercel.app/api?type=rect&color=0:0ea5e9,50:a855f7,100:0f172a&height=3&section=header" width="100%" />

## Scenario Drop-In (9:00 PM Reveal)

> Built as a rapid, judge-ready **Web Application Proof of Concept (POC)** for the 3-hour **CONNEXION '26** sprint. Replace the bracketed fields immediately when the official scenario is announced at **9:00 PM**.

| Field | 9:00 PM Official Details |
| :--- | :--- |
| **Official Theme / Scenario** | `[Paste exact CONNEXION '26 theme released at 9:00 PM]` |
| **Problem Statement** | `[1–3 sentences describing the real-world pain point, affected users, and urgency]` |
| **Core POC Loop** | `[User Input] ➔ [Processing / Validation / Logic] ➔ [Interactive Result / Export]` |
| **Live Web Demo** | `[https://your-live-web-url]` |
| **Submission Date** | December 22, 2026 (9:00 PM – 12:00 AM +0530) |

---

## Team & Submission Details

| Attribute | Details |
| :--- | :--- |
| **Team / Studio** | Swift Studios (`swiftstudio.ct.ws` / `swiftdev.kesug.com`) • NJ Edits / NJ Editz |
| **Lead Developer** | P.L. Navindu Jayashanka (Navindu Jayashanka) |
| **Institution** | St. Thomas' College, Matale (Grade 10-E) • Java Institute for Advanced Technology, Kurunegala (Cohort 10) |
| **GitHub Repository** | `https://github.com/navindujayashanka/[REPO_NAME]` |
| **ZIP Archive** | `[project-name-connexion26-stage01.zip]` (uploaded via official portal) |

---

## Proposed Solution & Key Features

A responsive, **browser-only** web application engineered so judges can test the entire solution in under 30 seconds:

- **Scenario-Driven Workspace:** Purpose-built intake and action interface tailored strictly to `[OFFICIAL_THEME]`.
- **Instant Validation & Error States:** Clear inline feedback with zero dead ends or silent failures.
- **Live Filtering, Search & Triage:** Real-time state updates across workflow stages without full-page reloads.
- **Judge Demo Mode:** Pre-loaded realistic sample data + one-click reset for effortless live evaluation.
- **Exportable Snapshots:** Download structured JSON/CSV reports directly from the browser.
- **100% Web Compliant:** Runs in modern desktop and mobile browsers—no native mobile app binaries submitted.

---

## Animations & Visual Polish

Designed with a sleek **Liquid Glass & Neon** aesthetic that stays fast and accessible:

- **Glassmorphic Surfaces:** Translucent cards (`backdrop-filter: blur`) with subtle cyan-to-violet border highlights.
- **Staggered Micro-Interactions:** Smooth entrance choreography, hover elevation, and tactile button press states.
- **Live Motion Telemetry:** Animated progress indicators, counters, and state transitions respecting `prefers-reduced-motion`.
- **Optional Audio Feedback:** Subtle Web Audio API interaction cues (user-triggered and muteable).

---

## System Architecture

<p align="center">
  <img src="./assets/architecture.jpeg" alt="3D Glassmorphic Web Architecture" width="92%" />
</p>

```text
Browser (HTML, CSS, JavaScript)
            │
            ▼
PHP application (index.php and api/)
            │ PDO
            ▼
MySQL database (rwps_db)
```

### Folder Map

```text
.
├── .gitignore
├── api/
│   ├── fetch.php
│   ├── response.php
│   └── submit.php
├── assets/
│   ├── css/
│   │   ├── style.css
│   │   └── tokens.css
│   ├── images/
│   │   └── .gitkeep
│   └── js/
│       └── app.js
├── config/
│   ├── app.php
│   ├── db.example.php
│   └── db.php            # Local only; ignored by Git
├── database/
│   ├── schema.sql
│   └── seed.sql
├── docs/
│   └── ARCHITECTURE.md
├── includes/
│   ├── csrf.php
│   ├── footer.php
│   ├── header.php
│   └── nav.php
├── index.php
└── README.md
```

---

## Tech Stack, Databases & APIs

| Layer | Technology | Purpose |
| :--- | :--- | :--- |
| **Frontend** | HTML5, CSS3, vanilla JavaScript | Responsive browser UI |
| **Backend / Logic** | PHP 8+ with PDO | Page rendering and JSON endpoints |
| **Database** | MySQL 8+ | Local application data |
| **APIs** | Internal JSON endpoints in `api/` | Application requests |
| **Tooling** | Git, GitHub, VS Code | Version control and sprint delivery |

---

## AI Tool Disclosures

In full compliance with **CONNEXION '26** rules, every AI tool utilized during Stage 01 is disclosed below:

| AI Tool | How It Was Utilized | Human Verification Performed |
| :--- | :--- | :--- |
| **Gemini** | Drafted documentation structure, generated hero & architecture banner graphics, and built sprint checklists | Reviewed, customized, and verified against official rules and actual repo code |
| **`[Coding Assistant / IDE]`** | `[Scaffolding boilerplate, CSS motion utilities, debugging helpers]` | Manually inspected all diffs, tested live user flows, and validated outputs |
| **Copilot coding assistant** | Assisted with this PHP project-structure refactoring, shared helpers, and setup documentation | Review the changes and validate application behavior locally before submission |

---

## Setup & Installation

### Prerequisites

- Git
- PHP 8+ with PDO and the PDO MySQL driver
- MySQL 8+ and MySQL Workbench
- Modern web browser (Chrome, Edge, or Firefox)

### Local Setup Instructions

1. Clone the repository and open its root directory.
2. Copy `config/db.example.php` to `config/db.php` and enter your own MySQL credentials. The local config is Git-ignored; never commit it.
3. In MySQL Workbench, connect to `localhost:3306` as `root` (use your own password), then open and run `database/schema.sql`. It creates and selects `rwps_db`.
4. Start PHP's built-in server from the repository root:

   ```sh
   php -S localhost:8000
   ```

5. Visit `http://localhost:8000`.

If the app is hosted under a subdirectory, set `APP_BASE_URL` in the PHP environment to that URL path.
---

## Fair Play & Submission Checklist

- [ ] **Web Application Only** (no mobile app submitted)
- [ ] **9:00 PM Scenario** accurately documented above
- [ ] **Complete Source Code** pushed to GitHub before 12:00 AM
- [ ] **Compressed ZIP Archive** matches the final repository commit (excluding `node_modules` and `.env`)
- [ ] **AI Tool Disclosures** updated with every tool actually used
- [ ] **Original Work** verified—no unauthorized copying or plagiarism

---

## Stage 02 Roadmap

- **Authentication & RBAC:** Secure user accounts, role permissions, and organization workspaces.
- **Production Persistence:** Full database migrations, automated backups, and rate limiting.
- **Real-Time Alerts & Integrations:** Webhooks, email/SMS notifications, and external data pipelines.
- **Automated Testing:** End-to-end test suite, accessibility audit, and performance profiling.

<p align="center">
  <img src="https://capsule-render.vercel.app/api?type=waving&color=0:a855f7,50:38bdf8,100:0f172a&height=110&section=footer" width="100%" />
</p>