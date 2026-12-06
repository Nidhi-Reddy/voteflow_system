<div align="center">

# 🗳️ VoteFlow — Web-Based Online Voting System

**A secure, one-voter-one-vote web application, delivered with a complete Software Configuration Management (SCM) toolchain: Git · GitHub · Jira · Jenkins · Docker · Kubernetes.**

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/Frontend-HTML%20%7C%20CSS%20%7C%20JS-E34F26?logo=html5&logoColor=white)
![Jenkins](https://img.shields.io/badge/CI%2FCD-Jenkins-D24939?logo=jenkins&logoColor=white)
![Docker](https://img.shields.io/badge/Container-Docker-2496ED?logo=docker&logoColor=white)
![Kubernetes](https://img.shields.io/badge/Orchestration-Kubernetes-326CE5?logo=kubernetes&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

*ISWE403L – Software Configuration Management · M.Tech (SE) · Vellore Institute of Technology*

</div>

---

## 📑 Table of Contents

1. [Overview](#-overview)
2. [Features](#-features)
3. [Screenshots](#-screenshots)
4. [Tech Stack](#-tech-stack)
5. [Project Structure](#-project-structure)
6. [Getting Started](#-getting-started)
7. [API Reference](#-api-reference)
8. [Database Design](#-database-design)
9. [SCM & DevOps Workflow](#-scm--devops-workflow)
10. [Testing](#-testing)
11. [Known Limitations & Roadmap](#-known-limitations--roadmap)
12. [Team](#-team)
13. [License](#-license)

---

## 📖 Overview

Traditional paper-based elections suffer from long queues, hard-to-maintain voter records, limited transparency and counting errors. **VoteFlow** (the UI is branded *VoteSphere*) is a web-based voting platform that lets registered voters cast a single ballot online while administrators manage candidates and watch results update live.

Beyond the application itself, the project is a case study in **Software Configuration Management**: every artifact (source code, database scripts, build configuration, deployment manifests, documentation) is version-controlled, tracked in Jira, built by a Jenkins pipeline, packaged with Docker, and deployed to Kubernetes.

## ✨ Features

| Module | Capabilities |
|---|---|
| **Voter login** | Authenticate with Voter ID and password; invalid credentials are rejected with an alert. |
| **Voting** | View candidate cards and cast a vote. Each voter can vote **only once** — enforced server-side through a `has_voted` flag inside a locked database transaction (`SELECT … FOR UPDATE`). |
| **Admin panel** | Admin login, add new candidates (name + party / slogan), list current candidates. |
| **Live results** | Real-time tally with vote counts and percentages per candidate, total votes cast and a refresh button. |

## 🖼️ Screenshots

| Voter Login | Cast Your Vote |
|:---:|:---:|
| ![Voter login](docs/screenshots/01-voter-login.jpg) | ![Cast vote](docs/screenshots/02-cast-vote.jpg) |

| Admin Panel | Live Results |
|:---:|:---:|
| ![Admin panel](docs/screenshots/03-admin-panel.jpg) | ![Live results](docs/screenshots/04-live-results.jpg) |

## 🧰 Tech Stack

| Category | Tools |
|---|---|
| Frontend | HTML5, CSS3, JavaScript (Fetch API) |
| Backend | PHP (PDO, JSON REST-style endpoints) |
| Database | MySQL (MySQL Workbench for administration) |
| Version control | Git, GitHub |
| Issue / task tracking | Jira (Kanban board) |
| Continuous integration | Jenkins (declarative pipeline), Maven, JUnit 5 |
| Containerization | Docker |
| Orchestration | Kubernetes |
| Functional testing | Selenium IDE (exported as Java / JUnit) |

## 📂 Project Structure

```text
voteflow-online-voting-system/
├── web/                         # Application (deploy this folder to your web server)
│   ├── index.html               #   Single-page UI: voter login, admin panel, results
│   ├── api.php                  #   Backend API
│   ├── db_config.php            #   DB connection (reads credentials from env / local config)
│   └── config.example.php       #   Template for local, git-ignored credentials
├── database/
│   └── schema.sql               # Schema + demo seed data
├── src/                         # Java/Maven module used by the CI/CD demo pipeline
│   ├── main/java/com/demo/Main.java
│   └── test/java/com/demo/AppTest.java
├── k8s/
│   └── deployment.yaml          # Kubernetes Deployment + NodePort Service
├── docs/
│   ├── SCM_Case_Study_Report.pdf  # Full SCM case-study report
│   └── screenshots/
├── Dockerfile                   # Container image definition
├── Jenkinsfile                  # CI/CD pipeline
├── pom.xml                      # Maven build
├── .gitignore
├── LICENSE
└── README.md
```

## 🚀 Getting Started

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) (Apache + PHP + MySQL) — or any PHP 8 + MySQL stack
- Git
- *(Optional, for the CI/CD part)* JDK 17, Maven 3.8+, Docker, Jenkins, a Kubernetes cluster (e.g. Docker Desktop)

### 1. Clone the repository

```bash
git clone https://github.com/UserHarika2/voteflow-online-voting-system.git
cd voteflow-online-voting-system
```

### 2. Create the database

Start **Apache** and **MySQL** in XAMPP, then import the schema:

```bash
mysql -u root -p < database/schema.sql
```

*(or open `database/schema.sql` in MySQL Workbench / phpMyAdmin and run it)*

### 3. Configure database credentials

The defaults match a fresh XAMPP install (`root`, empty password). If your MySQL needs a password, **do not edit source files** — use one of:

```bash
# Option A – local config file (git-ignored)
cp web/config.example.php web/config.local.php   # then edit the password inside

# Option B – environment variables
# DB_HOST, DB_NAME, DB_USER, DB_PASS
```

### 4. Deploy the web app

Copy the `web/` folder into your server's document root, e.g. on Windows + XAMPP:

```powershell
xcopy /E /I web C:\xampp\htdocs\voteflow
```

Open **http://localhost/voteflow/** in your browser.

### 5. Demo credentials

| Role | Username / Voter ID | Password |
|---|---|---|
| Voter | `VOT1001`, `VOT1002`, `VOT1003` | `pass123` |
| Admin | `admin` | `admin123` |

> ⚠️ Demo credentials for local use only. See [Known Limitations](#-known-limitations--roadmap).

### Build, containerize and deploy (optional)

```bash
mvn clean test                       # compile + run JUnit tests
mvn package -DskipTests              # produces target/test-java-app-1.0.jar
docker build -t harika1305/voting:latest .
docker run --rm harika1305/voting:latest
kubectl apply -f k8s/deployment.yaml # service exposed on NodePort 30010
```

## 🔌 API Reference

All endpoints are served by `web/api.php` and return JSON.

| Action | Method | Endpoint | Body / Params | Description |
|---|---|---|---|---|
| Voter login | `POST` | `api.php?action=voterLogin` | `{ voter_id, password }` | Validates voter credentials |
| List candidates | `GET` | `api.php?action=getCandidates` | – | Returns `id`, `name`, `party` |
| Cast vote | `POST` | `api.php?action=castVote` | `{ voter_id, candidate_id }` | Records one vote atomically |
| Has voted? | `GET` | `api.php?action=hasVoted&voter_id=…` | – | Returns `{ voted: true/false }` |
| Admin login | `POST` | `api.php?action=adminLogin` | `{ username, password }` | Validates admin credentials |
| Add candidate | `POST` | `api.php?action=addCandidate` | `{ name, party }` | Adds a candidate |
| Results | `GET` | `api.php?action=getResults` | – | Candidates with vote counts, highest first |

## 🗄️ Database Design

**`tbl_candidates`**

| Column | Type | Notes |
|---|---|---|
| `id` | INT, PK, AUTO_INCREMENT | |
| `name` | VARCHAR(100) | NOT NULL |
| `party` | VARCHAR(100) | NOT NULL |
| `vote_count` | INT | Default 0 |

**`tbl_electors`**

| Column | Type | Notes |
|---|---|---|
| `id` | INT, PK, AUTO_INCREMENT | |
| `voter_id` | VARCHAR(50) | UNIQUE, NOT NULL |
| `pass_hash` | VARCHAR(255) | NOT NULL |
| `has_voted` | TINYINT | Default 0 — enforces one vote per voter |

## 🔄 SCM & DevOps Workflow

```text
 Developer ──► Git commit ──► GitHub ──► Jenkins pipeline
                                              │
        ┌─────────────────────────────────────┘
        ▼
  Clean workspace → Clone repo → Maven build & JUnit tests → Package JAR
        → Docker build → Push to Docker Hub → kubectl apply (Kubernetes)
```

**Configuration items (CIs)** managed in this project:

| CI | Location |
|---|---|
| Source code | `web/`, `src/` |
| Database schema | `database/schema.sql` |
| Build scripts | `pom.xml`, `Jenkinsfile`, `Dockerfile` |
| Deployment configuration | `k8s/deployment.yaml` |
| Test cases | `src/test/`, Selenium IDE scripts |
| Documentation | `README.md`, `docs/` |

**SCM activities carried out**

- **Version control** – Git + GitHub with a full commit history.
- **Change control** – commits on GitHub trigger Jenkins builds; each build lists the changes it contains.
- **Configuration audits** – functional audit with Selenium IDE against the running app.
- **Build & release management** – Jenkins pipeline producing a versioned JAR and a Docker image published to Docker Hub.
- **Task tracking** – Jira Kanban board (`scm_voting_system`) with epics, features, sub-tasks and bugs assigned per team member.

The full write-up with evidence screenshots is in [`docs/SCM_Case_Study_Report.pdf`](docs/SCM_Case_Study_Report.pdf).

### Jenkins prerequisites

- Maven and Docker available on the agent; `kubectl` configured for your cluster
- A *Username with password* credential with ID `dockerhub-creds` (Docker Hub login)

## 🧪 Testing

| Type | Tool | Scope |
|---|---|---|
| Unit / build verification | JUnit 5 via Maven Surefire (`mvn test`) | Build sanity checks, run on every Jenkins build |
| Functional (UI) | Selenium IDE → Java JUnit export | Invalid-login alert, valid voter login, logout flow |

## ⚠️ Known Limitations & Roadmap

This is an **academic prototype** built to demonstrate SCM practices; it is not intended for real elections. Known gaps and planned improvements:

- [ ] Replace MD5 password hashing with `password_hash()` / `password_verify()` (bcrypt/Argon2)
- [ ] Move admin credentials out of `api.php` into the database; add server-side sessions / tokens and protect `addCandidate`
- [ ] Restrict CORS (`Access-Control-Allow-Origin`) to the deployed origin
- [ ] Authenticate `castVote` against the logged-in session instead of a client-supplied voter ID
- [ ] Containerize the PHP + MySQL application itself (the current Docker/Kubernetes image packages the Java demo module used to exercise the pipeline)
- [ ] Add automated API tests and run the Selenium suite inside Jenkins
- [ ] Candidate update / delete and voter management in the admin panel

## 👥 Team

| Name | Reg. No. | Role |
|---|---|---|
| **Ch Srinidhi Reddy** | 23MIS0139 | SCM Implementation & Backend Development |
| **G Sadwik Reddy** | 23MIS0541 | Frontend Development |
| **T Harika** | 23MIS0154 | Testing & Documentation |

*School of Computer Science Engineering and Information Systems, Vellore Institute of Technology — Winter Semester 2025-26.*

## 📄 License

Released under the [MIT License](LICENSE).
