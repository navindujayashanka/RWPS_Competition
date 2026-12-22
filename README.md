<p align="center">
  <img src="./assets/hero-banner.jpeg" alt="CONNEXION '26 Stage 01 Hero Banner" width="100%" />
</p>

<h1 align="center">PhishGuard Lens — AI-Powered Phishing Detection and Prevention (CONNEXION '26, Stage 01 POC)</h1>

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
  <a href="#problem-statement">Problem</a> •
  <a href="#team--submission-details">Team</a> •
  <a href="#proposed-solution--key-features">Features</a> •
  <a href="#animations--visual-polish">Motion & UI</a> •
  <a href="#system-architecture">Architecture</a> •
  <a href="#tech-stack--databases--apis-used">Tech Stack</a> •
  <a href="#ai-tool-disclosures">AI Disclosures</a> •
  <a href="#setup--installation">Setup</a> •
  <a href="#stage-02-roadmap">Roadmap</a>
</p>

<img src="https://capsule-render.vercel.app/api?type=rect&color=0:0ea5e9,50:a855f7,100:0f172a&height=3&section=header" width="100%" />

## Problem Statement

**Theme:** Cybersecurity and Digital Protection — **Problem Area 1: AI-Powered Phishing Detection and Prevention**

| Field | 9:00 PM Official Details |
| :--- | :--- |
| **Project** | PhishGuard Lens — AI-Powered Phishing Detection and Prevention |
| **Stage** | CONNEXION '26, Stage 01 POC |
| **Core POC Loop** | Paste an email, SMS, or URL → analyze risk → review indicators and safety guidance |
| **Live Web Demo** | `[Add demo URL when available]` |
| **Submission Date** | December 22, 2026 (9:00 PM – 12:00 AM +0530) |

Phishing attempts increasingly reach people through email, SMS, and malicious URLs. Everyday users may have only seconds to decide whether to click, yet spoofed senders, urgent social-engineering language, and disguised links can make fraudulent messages difficult to distinguish from legitimate ones.

---

## Team & Submission Details

| Attribute | Details |
| :--- | :--- |
| **Team Name** | Team Firewalls |
| **Team Leader** | P.L. Navindu Jayashanka Liyanagei |
| **Member 2** | H.P.G. Akain Sansilu Abeyrathna |
| **Member 3** | G.G. Sudasna Nisankara Kulathunga |
| **Member 4** | W.G. Janidu Erandika Weerawickrama |

---

## Proposed Solution & Key Features

PhishGuard Lens lets users paste a suspicious email, SMS message, or URL and receive an AI-powered risk score from 0–100, a `Safe`, `Suspicious`, or `Phishing` verdict, highlighted red flags, a plain-English explanation, and recommended next steps. A scan-history dashboard backed by MySQL helps users review previous scans and summary statistics.

- **Multi-mode scanner:** Analyze email, SMS, or URL content.
- **Risk score and verdict:** Show a 0–100 score with a color-coded `Safe`, `Suspicious`, or `Phishing` badge.
- **Red-flag breakdown:** Surface urgency tactics, spoofed domains, suspicious links, and credential requests.
- **Clear guidance:** Provide a plain-English AI explanation and practical safety actions.
- **Persistent history:** Store scan history and summary stats in MySQL (`rwps_db`).
- **Responsive dashboard:** Use a high-contrast cybersecurity interface across screen sizes.

---

## Animations & Visual Polish

The interface will prioritize a clear, high-contrast cybersecurity dashboard:

- Color-coded results will be paired with text labels and explanations.
- Scan input, findings, and recommended actions will be easy to distinguish.
- Layout and motion will remain responsive and respect reduced-motion preferences.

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

## Tech Stack / Databases / APIs Used

| Layer | Technology | Purpose |
| :--- | :--- | :--- |
| **Frontend** | HTML5, CSS3, JavaScript | Responsive scanning and dashboard UI |
| **Backend / Logic** | PHP with PDO | Application logic and MySQL access |
| **Database** | MySQL 8.0 (`rwps_db`) | Scan history and summary statistics |
| **AI analysis API** | `[Add provider and model, or describe hybrid fallback logic]` | Risk analysis and plain-English explanation |
| **Application API** | PHP JSON endpoints in `api/` | Scanner and history requests |

---

## AI Tool Disclosures

In full compliance with **CONNEXION '26** rules, every AI tool utilized during Stage 01 is disclosed below:

| AI Tool | How It Was Utilized | Human Verification Performed |
| :--- | :--- | :--- |
| **Gemini** | Drafted documentation structure, generated hero & architecture banner graphics, and built sprint checklists | Reviewed, customized, and verified against official rules and actual repo code |
| **`[Coding Assistant / IDE]`** | `[Scaffolding boilerplate, CSS motion utilities, debugging helpers]` | Manually inspected all diffs, tested live user flows, and validated outputs |
| **Copilot coding assistant** | Assisted with this PHP project-structure refactoring, shared helpers, and setup documentation | Review the changes and validate application behavior locally before submission |
| **Copilot coding assistant (README update)** | Updated project documentation for the PhishGuard Lens theme, proposed solution, features, stack, and setup | Review project-specific claims and replace remaining placeholders before submission |
| **Copilot coding assistant (team details update)** | Added the Team Firewalls leader and member details to the README | Confirm names and spelling before submission |
| **Figma AI agent** | Assisted in building the application design | Team to review design choices before implementation |
| **Antigravity** | Assisted with PHP and CSS development | Team to review and test generated code |
| **ChatGPT** | Assisted with prototype design concepts | Team to review concepts against project requirements |
| **Gemini (prototype design)** | Assisted with prototype design concepts | Team to review concepts against project requirements |

---

## Setup & Installation

### Prerequisites

- Git
- PHP 8+ with PDO and the PDO MySQL driver
- MySQL 8.0 and MySQL Workbench or HeidiSQL
- Modern web browser (Chrome, Edge, or Firefox)

### Local Setup Instructions

1. Clone the repository and open its root directory.
2. Copy `config/db.example.php` to `config/db.php` and enter your own MySQL credentials. The local config is Git-ignored; never commit it.
3. In MySQL Workbench or HeidiSQL, connect to `localhost:3306` as `root` (use your own password), then open and run `database/schema.sql`. It creates and selects `rwps_db`.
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

- **Browser extension:** Warn users about suspicious destinations during real-time link hovering.
- **Email integrations:** Explore Gmail and Outlook plugins for in-context phishing checks.
- **Multilingual detection:** Improve phishing detection for Sinhala, Tamil, and English.
- **Threat intelligence:** Integrate domain reputation and threat-intelligence APIs.
- **Accounts and alerts:** Add user accounts and configurable security notifications.

<p align="center">
  <img src="https://capsule-render.vercel.app/api?type=waving&color=0:a855f7,50:38bdf8,100:0f172a&height=110&section=footer" width="100%" />
</p>