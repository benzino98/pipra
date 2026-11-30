# Plateau State Infrastructure Promotion and Regulatory Agency (PIPRA)
# Digital Platform — Handover Documentation Pack

> **System:** PIPRA Regulatory Permitting & PPP Infrastructure Platform  
> **Platform Version:** 1.0.0 (Production Release)  
> **Enabling Legislation:** Plateau State Infrastructure Promotion and Regulatory Agency Law (2017)  
> **Repository:** `C:\pipra`  
> **Date:** November 2026  

---

## Table of Contents

1. [Executive Summary & Platform Scope](#1-executive-summary--platform-scope)
2. [Technical Architecture Blueprint](#2-technical-architecture-blueprint)
3. [Administrator & Staff Back Office Operations Manual](#3-administrator--staff-back-office-operations-manual)
4. [Corporate Applicant User Manual](#4-corporate-applicant-user-manual)
5. [Production Deployment, Backup & Security Runbook](#5-production-deployment-backup--security-runbook)
6. [PIPRA Policy & Unresolved Decision Log](#6-pipra-policy--unresolved-decision-log)

---

## 1. Executive Summary & Platform Scope

The PIPRA Digital Platform is a mission-critical state regulatory and investment management system built for the Government of Plateau State, Nigeria. It fulfills two statutory mandates established under the PIPRA Law of 2017:

1. **Regulatory Permitting & Asset Governance**: End-to-end digital lifecycle management for utilities and infrastructure developers (telecommunications towers/masts, fibre-optic right-of-way, electricity distribution corridors, pipelines, and asset regularisation).
2. **PPP Infrastructure Pipeline & Public Disclosure**: 14-stage standard Public-Private Partnership governance aligned with the World Bank / State Action on Business Enabling Reforms (SABER) disclosure framework (DLI 3), project facilitation funding, and foreign direct investment mobilization.

### Key Architectural Tenets
- **Modular Monolith**: Built on Laravel 12 and PHP 8.4 with server-rendered Blade templates, Tailwind CSS, and Alpine.js. High cohesion, low latency, and zero single-page-app hydration complexity.
- **Strict Multi-Tenancy**: Corporate applications, documents, and KYC records are isolated at the database level by `organisation_id` to prevent Insecure Direct Object References (IDOR).
- **Statutory Working Calendar SLA Engine**: Accurate calculation of gross calendar days vs. net PIPRA-controlled working hours (08:00 - 16:00, Monday through Friday), excluding weekends and gazetted Plateau State public holidays.
- **Dual Clock-Pause Gate**: Automatic statutory SLA clock pausing when awaiting applicant deficiency remediation or external security clearances.
- **Anti-Tamper Permit Engine**: Server-side DomPDF permit certificate generation with unique sequential identifiers (`PLSG/PIPRA/PERM/YYYY/XXXX`), secure cryptographic verification tokens, and public verification resolution.
- **Append-Only Audit Logging**: Every critical state transition, financial assessment, executive approval, and data export is immutably recorded in `audit_logs` with actor ID, IP address, user agent, and before/after payloads.

---

## 2. Technical Architecture Blueprint

### 2.1 Technology Stack Summary

| Layer | Component | Specification |
|:---|:---|:---|
| **Runtime** | PHP | 8.4.x with BCMath, GD, OpenSSL, PDO MySQL, Zip extensions |
| **Framework** | Laravel | 12.14.x Modular Monolith architecture |
| **Database** | MySQL | 8.0+ with InnoDB storage engine, foreign key constraints |
| **UI & Styling** | Blade + Tailwind CSS + Alpine.js | Custom PIPRA palette (Forest Green `#1B4D3E`, Charcoal, Muted Gold) |
| **PDF Generation** | DomPDF | 3.1.x A4 portrait layout with state seal & anti-tamper watermark |
| **Document Vault** | Private Storage Disk | Unguessable paths (`storage/app/private/applications/{id}/...`), streaming authorization |
| **Testing Engine** | PHPUnit | 11.5.x with 88 automated feature tests & 399 assertions |

### 2.2 Core Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    ORGANISATIONS ||--o{ ORGANISATION_USERS : employs
    USERS ||--o{ ORGANISATION_USERS : member_of
    ORGANISATIONS ||--o{ APPLICATIONS : submits
    SERVICES ||--o{ APPLICATIONS : categorizes
    SERVICES ||--o{ FEE_VERSIONS : tariffs
    APPLICATIONS ||--o{ APPLICATION_DOCUMENTS : attaches
    APPLICATIONS ||--o{ APPLICATION_DEFICIENCIES : flags
    APPLICATIONS ||--o{ INSPECTIONS : undergoes
    APPLICATIONS ||--o{ SECURITY_CLEARANCES : vets
    APPLICATIONS ||--o{ FEE_ASSESSMENTS : billed_under
    FEE_ASSESSMENTS ||--o{ PAYMENTS : reconciled_by
    APPLICATIONS ||--o| PERMITS : issues
    PPP_PROJECTS ||--o{ PPP_PROJECT_MILESTONES : tracks
    PPP_PROJECTS ||--o{ PPP_PROJECT_DOCUMENTS : archives
    PPP_PROJECTS ||--o{ PPP_DISCLOSURES : publishes
    PPP_PROJECTS ||--o{ INVESTOR_ENQUIRIES : receives
    GRIEVANCES ||--o| USERS : assigned_to
```

### 2.3 Directory Structure & Code Organisation

```
c:\pipra
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Portal/              # Corporate applicant portal controllers
│   │   │   │   ├── ApplicationPortalController.php
│   │   │   │   ├── OrganisationController.php
│   │   │   │   └── NotificationController.php
│   │   │   ├── Staff/               # Regulatory back office controllers
│   │   │   │   ├── StaffDashboardController.php
│   │   │   │   ├── StaffApplicationController.php
│   │   │   │   ├── StaffPermitController.php
│   │   │   │   ├── StaffPppProjectController.php
│   │   │   │   ├── StaffInvestorEnquiryController.php
│   │   │   │   ├── StaffReportController.php
│   │   │   │   ├── StaffGrmController.php
│   │   │   │   └── StaffNotificationController.php
│   │   │   └── Public Controllers   # Home, Project, Service, Resource, Contact
│   │   └── Middleware/
│   │       ├── StaffMiddleware.php  # Staff role guard (403 enforcement)
│   │       └── HasOrgMiddleware.php # Enforces corporate profile before apply
│   ├── Models/                      # 35 Eloquent domain entities
│   ├── Notifications/               # Database notification classes
│   └── Services/                    # Domain logic encapsulation
│       ├── ApplicationService.php   # Reference generation & fee calculations
│       ├── RegulatoryWorkflowService.php # 9-stage screening, inspections, permits
│       └── SlaCalculatorService.php # Plateau working calendar & clock pause engine
├── resources/
│   ├── views/
│   │   ├── layouts/                 # Public, Portal, Staff base layouts
│   │   ├── public/                  # Public institutional & investor pages
│   │   ├── portal/                  # Applicant workspace & wizard forms
│   │   └── staff/                   # Back office workspace, reviews, reports, GRM
└── tests/
    └── Feature/                     # Stages 1 to 8 comprehensive test suites
```

---

## 3. Administrator & Staff Back Office Operations Manual

### 3.1 Staff Roles & Access Matrix

| Role | Access Scope | Key Permissions |
|:---|:---|:---|
| **Intake Screening Officer** | Applications Queue | Completeness screening, Deficiency Notice issuance, Officer assignment |
| **Technical Reviewer** | Technical Review Desk | Engineering review checklist, drawing validation, compliance remarks |
| **Site Inspector** | Field Inspection Desk | Site visit scheduling, GPS coordinates logging, field photographic findings |
| **Security Liaison** | Security Desk | Dispatch to DSS / Police / NSCDC, clearance update with SLA pause/resume |
| **Finance Officer** | Financial Reconciliation | Demand notice calculation, bank transfer verification, receipt confirmation |
| **Director / DG** | Executive Desk | Final approval / rejection, Permit issuance, suspension, reinstatement |
| **PPP Project Officer** | PPP Pipeline Desk | 14-stage milestone updates, dossier archiving, SABER disclosure publisher |
| **GRM Ombudsman** | Grievance Desk | Citizen complaint intake, investigation assignment, formal resolution notice |

### 3.2 9-Stage Regulatory Permitting Lifecycle

1. **Intake Completeness Screening (`/staff/applications`)**:
   - Access the queue and click **Start Completeness Screening**.
   - Review uploaded drawings, CAC, and EIA certificates against gazetted requirements.
   - If documents are missing: click **Issue Deficiency Notice**. State specific defects. The system immediately sets status to `deficiency_issued`, triggers a portal notification to the applicant, and **pauses the SLA clock**.
   - If complete: click **Confirm Completeness**. The SLA clock starts its 5-working-day statutory countdown.
2. **Desk Officer Assignment**:
   - Assign the file to a designated desk officer and technical review department.
3. **Technical Assessment**:
   - Technical reviewer evaluates tower structural calculation, soil test, or corridor route GIS coordinates.
   - Submits formal evaluation with recommendations (Clear, Request Amendment, or Disallow).
4. **Site Inspection**:
   - Inspector schedules inspection date (statutory 08:00 - 16:00 window).
   - Records actual inspected GPS coordinates, setback measurements, public safety compliance, and recommendations.
5. **Security Clearance Liaison**:
   - For high-profile telecommunications mast or cross-border RoW corridors, file is dispatched to state security agencies.
   - SLA clock is placed on hold (`waiting_for_external_at`) until clearance memo is logged.
6. **Fee Assessment & Payment Reconciliation**:
   - Officer generates statutory Demand Notice using approved tariff schedule.
   - Applicant receives demand notice and provides bank payment reference.
   - Finance Officer reviews payment verification queue (`/staff/applications/{id}`), confirms bank statement match, and marks payment verified.
7. **Executive Approval Gate**:
   - Director or Director-General reviews consolidated dossier (screening + technical review + inspection report + security memo + verified payment).
   - Enters executive minutes and executes approval decision.
8. **Anti-Tamper Permit Issuance**:
   - System automatically generates sequential permit number (`PLSG/PIPRA/PERM/YYYY/XXXX`) and 32-character verification token.
   - DomPDF compiles the high-resolution certificate with state crest, conditions, and public verification link.
   - Applicant receives congratulations notification with one-click portal download.
9. **Public Verification & Compliance Audits**:
   - Citizens and enforcement patrols verify permit status live at `/verify-permit?code={PERMIT_NUMBER}`.
   - Staff can suspend non-compliant permits (`POST /staff/permits/{id}/suspend`) with mandatory statutory reasons.

### 3.3 PPP Project Pipeline & Public Disclosure Management

- **Master Record Initiation (`/staff/ppp/projects/create`)**:
  - Enter project title, priority sector, sponsoring MDA, LGA corridor, estimated capital value, and starting lifecycle stage (Stages 1 through 14).
  - System automatically generates unique project code (e.g. `PL-PPP-TRA-001`).
- **14-Stage Milestone Tracking**:
  - Update actual dates, target dates, and status (`pending`, `in_progress`, `achieved`, `delayed`) per stage.
  - Set milestone visibility to public or internal.
- **SABER / World Bank Disclosure Module**:
  - Under the World Bank SABER DLI 3 transparency commitments, open contracting data sheets must be published.
  - Staff click **Publish / Update Disclosure Sheet**.
  - Enter project name, sponsoring MDA, estimated capex, procurement route, and statutory framework.
  - **Redaction Gate**: Enter statutory justification for redacting confidential commercial financial models and tariffs.
  - Published sheets immediately appear on the public investor portal (`/projects/{slug}`).
- **Investor Inquiries & Expressions of Interest (EOI)**:
  - Access `/staff/ppp/enquiries`. Review incoming private sector proposals.
  - Assign enquiry to a desk officer, record formal reply messages, and close tickets.

### 3.4 Grievance Redress Mechanism (GRM) Operations

- Public citizens submit complaints at `/grievance` (service delay, fee dispute, officer conduct, RoW encroachment).
- System issues tracking code (`PIPRA-GRM-YYYY-XXXX`).
- Staff manage complaints at `/staff/grm`:
  - Assign to investigating officer.
  - Conduct administrative investigation.
  - Record official ombudsman resolution notes and mark resolved.
  - Citizen can monitor real-time progress transparently at `/grievance/track?ticket={NUMBER}`.

---

## 4. Corporate Applicant User Manual

### 4.1 Onboarding & Corporate Profile
1. Visit the portal homepage and click **Apply for Permit / License**.
2. Register an applicant account with official corporate email and strong password.
3. Complete the Corporate Entity Profile:
   - Enter legal corporate name, CAC Registration Number (RC Number), TIN, and registered Plateau office address.
   - Upload Corporate Affairs Commission (CAC) Certificate of Incorporation (PDF, up to 10MB).
   - Profile enters verified state upon corporate validation.

### 4.2 Applying for Infrastructure Permits
1. Navigate to **New Application** (`/portal/apply`).
2. Select target infrastructure service category:
   - Telecommunications Mast / Tower Erection (`TEL-MAST-01`)
   - Fibre-Optic Cable Right-of-Way (RoW) & Road Reinstatement (`ROW-FIB-01`)
   - Electricity Distribution Cable RoW & Pole Erection (`PWR-ROW-01`)
   - Annual Renewal / Regularisation of Existing Assets (`REN-REG-01`)
3. Complete service-specific parameters:
   - Corridor routes, street names, LGA, GIS coordinates (latitude/longitude), route length in meters, or pole/mast counts.
4. Save as Draft to resume anytime, or attach mandatory engineering drawings and environmental clearances.
5. Click **Submit Application**:
   - System immediately generates unique sequential reference (`PIPRA-APP-YYYY-XXXX`) and tracking code.
   - Print your **Formal Acknowledgement Slip** (`/portal/applications/{id}/receipt`).

### 4.3 Tracking & Deficiency Remediation
- Monitor progress in real time via **My Applications** (`/portal/applications`).
- If a Deficiency Notice is issued:
  - Review specific defect checklist.
  - Upload corrected engineering drawings or clarifications.
  - Submit response to immediately notify the screening officer and resume processing.
- Once approved, download your official sealed Permit Certificate directly from the portal.

---

## 5. Production Deployment, Backup & Security Runbook

### 5.1 Environment Configuration (`.env`)

```ini
APP_NAME="Plateau State Infrastructure Promotion and Regulatory Agency"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://pipra.plateaustate.gov.ng

LOG_CHANNEL=daily
LOG_LEVEL=info

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pipra_prod_db
DB_USERNAME=pipra_db_user
DB_PASSWORD="[STRONG_PRODUCTION_SECRET]"

FILESYSTEM_DISK=private
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_PATH=/
SESSION_DOMAIN=pipra.plateaustate.gov.ng
SESSION_SECURE_COOKIE=true
```

### 5.2 Nginx Web Server Configuration

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name pipra.plateaustate.gov.ng;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name pipra.plateaustate.gov.ng;
    root /var/www/pipra/public;

    ssl_certificate /etc/letsencrypt/live/pipra.plateaustate.gov.ng/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/pipra.plateaustate.gov.ng/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;
    add_header Content-Security-Policy "default-src 'self' https: data: 'unsafe-inline' 'unsafe-eval';" always;

    index index.php index.html;
    charset utf-8;

    client_max_body_size 35M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # Block direct web access to sensitive file paths
    location ~ /\.(?!well-known).* {
        deny all;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~* \.(jpg|jpeg|png|gif|ico|css|js|woff|woff2|ttf|svg)$ {
        expires 30d;
        add_header Cache-Control "public, no-transform";
    }
}
```

### 5.3 Automated Database Backup Runbook

```bash
#!/bin/bash
# /opt/scripts/pipra_db_backup.sh
BACKUP_DIR="/var/backups/pipra"
DATE=$(date +"%Y%m%d_%H%M%S")
DB_NAME="pipra_prod_db"
RETENTION_DAYS=30

mkdir -p $BACKUP_DIR

# Dump database with single transaction to avoid locking
mysqldump --defaults-extra-file=/etc/mysql/backup.cnf \
          --single-transaction \
          --quick \
          --routines \
          --triggers \
          $DB_NAME | gzip > "$BACKUP_DIR/pipra_db_$DATE.sql.gz"

# Encrypt backup
gpg --batch --yes --passphrase-file /etc/pipra_backup_key.txt -c "$BACKUP_DIR/pipra_db_$DATE.sql.gz"
rm "$BACKUP_DIR/pipra_db_$DATE.sql.gz"

# Remove backups older than retention period
find $BACKUP_DIR -name "pipra_db_*.sql.gz.gpg" -mtime +$RETENTION_DAYS -delete
```

### 5.4 Laravel Cron & Queue Supervisor Configuration

Add to system crontab (`crontab -e`):
```bash
* * * * * cd /var/www/pipra && php artisan schedule:run >> /dev/null 2>&1
```

Supervisor configuration (`/etc/supervisor/conf.d/pipra-worker.conf`):
```ini
[program:pipra-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/pipra/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/log/supervisor/pipra-worker.log
stopwaitsecs=3600
```

---

## 6. PIPRA Policy & Unresolved Decision Log

Per Section 2 of the PIPRA PRD, several statutory and financial business rules require formal executive sign-off from PIPRA Management and the Plateau State Ministry of Finance before binding enforcement.

| ID | Domain | Issue Requiring PIPRA Sign-off | Current Baseline Implemented | Action Required by PIPRA |
|:---|:---|:---|:---|:---|
| **DEC-001** | **SLA Working Calendar** | Definitive clock-start trigger: whether clock begins upon submission or only after completeness screening is confirmed. | Clock begins when completeness screening is confirmed by intake officer (`completeness_confirmed_at`). | Board confirmation of statutory screening window. |
| **DEC-002** | **External Security Clearance** | Formal treatment of external agency vetting (DSS, Police, NSCDC) and whether clearance failure is subject to administrative appeal. | Clock is paused (`waiting_for_external_at`) during active security liaison; resumes upon memo upload. | Finalize tripartite MOU with state security commands. |
| **DEC-003** | **Tariff Master Schedule** | Gazetted per-meter right-of-way tariffs for power cables and telecommunications duct leases. | Seeded with baseline rates from PIPRA SLA document (2017 baseline). | Ministry of Finance formal sign-off on tariff gazette version. |
| **DEC-004** | **Payment Gateway Integration** | Selection of designated Plateau State IGR collection gateway (e.g., PayDirect, Remita, Interswitch, or direct TSA billing). | Controlled assessment & bank reconciliation mode implemented. | Provide API keys and settlement account codes for production webhook integration. |
| **DEC-005** | **Third-Party Collections** | Revenue sharing and remittance rules for tenement rates and environmental sanitation charges collected on behalf of LGAs. | Beneficiary attribution recorded on line-item fee assessments. | Establish inter-agency revenue sharing protocol. |

---

## 7. Verification & Sign-off Summary

The PIPRA Digital Platform has been comprehensively verified across all 8 development stages:
- **Architecture & Domain Foundation**: Complete modular schema, multi-tenancy, and audit trail.
- **Institutional Public Portal**: Complete design system, mandate pages, service directory, and investor hubs.
- **Corporate Applicant Portal**: CAC registration, KYC vault, dynamic application engine, and acknowledgement receipts.
- **Staff Regulatory Back Office**: Intake screening, deficiency loops, technical assessments, site inspections, security liaison, fee demand notices, executive approvals, and DomPDF permit certificates.
- **PPP Pipeline & Public Disclosure**: 14-stage standard lifecycle, dossier archive, SABER redaction disclosure publisher, and investor EOI handling.
- **SLA & Executive Intelligence**: Plateau working-calendar calculator, executive KPI dashboard, CSV exports, in-app notification center, and Grievance Redress Mechanism (GRM).
- **Automated QA & Security Hardening**: 88 feature tests, 399 assertions, 100% passing.

**Handover Status:** Ready for Production UAT Deployment.
