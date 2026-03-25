# CNA Supplier Pre-Qualification System

A web-based supplier pre-qualification management system built for the **Comissão Nacional de Aprovisionamento (CNA)** of Timor-Leste. The system manages the full lifecycle of supplier pre-qualification — from tender publication and application submission through document verification, multi-evaluator scoring, and final qualification decisions.

---

## Features

### Tender Management
- Create, publish, close, and delete tenders with category classification (Works, Goods, Services, Consultancy)
- Auto-generated CNA reference numbers (`CNA/YYYY/CAT/NNN`)
- Configurable pre-qualification and tender submission deadlines
- Automatic creation of standard CNA evaluation criteria on tender creation

### 7-Step Application Wizard
Suppliers complete a structured application across 7 sections:

| Section | Description |
|---------|-------------|
| **A — Applicant Information** | Company registration details, address, contact info |
| **B — Legal Documents** | SORCA certificate, NIF, tax clearance, directors list (file uploads) |
| **C — Financial Capacity** | 3-year audited turnover, net worth, bank details |
| **D — Technical Capacity** | Equipment inventory, facilities, ISO/quality certifications |
| **E — Past Experience** | Relevant contracts from the past 5 years with client references |
| **F — Key Personnel** | Qualifications and experience of key staff |
| **G — Declarations** | Anti-corruption, conflict of interest, and accuracy declarations |

Applications can be saved as drafts and submitted only when all 7 sections are complete.

### Document Management
- Per-section document upload (PDF, JPG, PNG — max 5 MB)
- Documents stored privately (not publicly accessible via URL)
- Procurement officer verification workflow (verify / reject with reason)
- Automatic replacement when a document is re-uploaded

### Multi-Evaluator Scoring
CNA scoring framework (100 points total):

| Criterion | Type | Max Score | Min to Pass |
|-----------|------|-----------|-------------|
| Legal Compliance | Pass/Fail | — | Must pass |
| Financial Capacity | Scored | 30 | 18 |
| Technical Capacity | Scored | 30 | 18 |
| Past Experience | Scored | 25 | 15 |
| Key Personnel | Scored | 15 | 9 |

- Multiple evaluators score independently
- Scores are averaged across evaluators for the consolidated result
- Supplier qualifies if: legal compliance passes **and** each category meets its minimum **and** total ≥ 60/100

### Reports & Audit
- Tender pre-qualification results report (HTML + PDF export via DomPDF)
- Supplier application history report
- Full audit log of all actions (status changes, document downloads, evaluation submissions, etc.)

### Role-Based Access Control
Four roles managed via Spatie Laravel Permission:

| Role | Capabilities |
|------|-------------|
| **Supplier** | Register company, apply to tenders, upload documents, submit application |
| **Evaluator** | Score assigned applications, view application details and documents |
| **Procurement Officer** | Manage tenders, verify documents, update application status, view reports |
| **Super Admin** | All of the above + user management, audit log, final qualification decision |

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Framework | Laravel 13 (PHP 8.3) |
| Auth | Laravel Breeze (Blade stack) |
| UI | Tailwind CSS 4, Alpine.js 3 |
| Roles & Permissions | Spatie Laravel Permission 7 |
| PDF Generation | barryvdh/laravel-dompdf |
| Database | SQLite (dev) / MySQL (production) |
| Build | Vite |

---

## Installation

### Requirements
- PHP 8.3+
- Composer
- Node.js 20+

### Setup

```bash
# Clone the repository
git clone <repo-url>
cd Supplier-Registration-Pre-qualification-System

# Install PHP dependencies
composer install

# Install Node dependencies and build assets
npm install && npm run build

# Copy environment file and configure
cp .env.example .env
php artisan key:generate

# Run database migrations
php artisan migrate

# Seed with roles, test users, and sample tenders
php artisan db:seed
```

### Test Accounts

| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@cna.gov.tl | password |
| Procurement Officer | officer@cna.gov.tl | password |
| Evaluator | evaluator1@cna.gov.tl | password |
| Supplier (sample) | supplier1@example.com | password |

---

## Project Structure

```
app/
├── Http/Controllers/
│   ├── ApplicationController.php       # Application lifecycle
│   ├── ApplicationSectionController.php # 7-step wizard
│   ├── DocumentController.php          # Upload, download, verify
│   ├── EvaluationController.php        # Scoring and submission
│   ├── TenderController.php            # Tender CRUD + publish/close
│   ├── SupplierController.php          # Supplier registry + profile
│   ├── ReportController.php            # HTML + PDF reports
│   └── DashboardController.php         # Role-based dashboard routing
├── Models/
│   ├── Application.php                 # 7-section progress tracking
│   ├── ApplicationSection.php          # JSON section data storage
│   ├── Document.php                    # File metadata + verification
│   ├── Evaluation.php                  # Per-evaluator criteria scores
│   ├── EvaluationCriteria.php          # Tender-specific scoring criteria
│   ├── Supplier.php                    # Company profile
│   ├── Tender.php                      # Procurement tender
│   ├── AuditLog.php                    # Immutable action history
│   └── User.php                        # Auth + role
├── Services/
│   ├── DocumentService.php             # Secure file upload/storage
│   └── EvaluationService.php           # Score aggregation + qualification logic
└── Http/Requests/
    └── Application/                    # Per-section form validation
        ├── ApplicantInfoRequest.php
        ├── FinancialCapacityRequest.php
        ├── TechnicalCapacityRequest.php
        ├── PastExperienceRequest.php
        ├── KeyPersonnelRequest.php
        └── DeclarationsRequest.php

resources/views/
├── dashboard/          # supplier.blade.php, evaluator.blade.php, officer.blade.php
├── tenders/            # index, show, create, edit, admin-index
├── applications/       # index, create, show
│   └── sections/       # One view per section (A–G) + _progress component
├── evaluations/        # score.blade.php, summary.blade.php
├── suppliers/          # index.blade.php, show.blade.php
├── supplier/           # profile.blade.php
└── reports/
    ├── tender-summary.blade.php
    ├── supplier-history.blade.php
    ├── audit-log.blade.php
    └── pdf/tender-summary.blade.php    # DomPDF landscape template

database/
├── migrations/         # 12 migrations (users, suppliers, tenders, applications,
│                       #   sections, documents, evaluations, criteria, audit_logs)
└── seeders/
    ├── RoleSeeder.php              # 4 roles + 13 permissions
    ├── UserSeeder.php              # Test accounts for all roles
    ├── TenderSeeder.php            # 3 sample tenders
    └── EvaluationCriteriaSeeder.php # Standard CNA criteria for all tenders
```

---

## Application Workflow

```
Tender Published
      │
      ▼
Supplier applies → 7-section wizard (save as draft) → Submit
      │
      ▼
Procurement Officer reviews → Updates status → "Under Review"
      │
      ▼
Evaluators score independently (legal pass/fail + 4 scored criteria)
      │
      ▼
Admin views consolidated scores → Applies final decision
      │
      ├── Qualified (total ≥ 60, all minimums met, legal passed)
      └── Not Qualified
```

---

## License

This project is developed for the Government of Timor-Leste / CNA. All rights reserved.
