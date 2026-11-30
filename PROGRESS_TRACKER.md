# PIPRA Digital Platform — Progress Tracker & Delivery Register

> **Platform:** Plateau State Infrastructure Promotion and Regulatory Agency (PIPRA)  
> **Repository:** `C:\pipra`  
> **Last Updated:** 30 November 2026  
> **Status:** Stage 5 Complete — Ready for Stage 6  

---

## Stage Checklist & Status

### [x] Stage 1: Technical Architecture & Domain Modeling
- [x] Initialize Laravel modular monolith project structure (Laravel 12.14.1 on PHP 8.4)
- [x] Configure database connection (`.env`, MySQL setup on `pipra_db`)
- [x] Implement database migrations for core schema:
  - [x] Users, Roles, Permissions (RBAC)
  - [x] Organisations & Organisation Users (multi-tenancy)
  - [x] Services, Form Schemas, Requirements, Fee Rules & Versions
  - [x] Applications, Status Histories, Comments, Deficiencies & Documents
  - [x] Inspections, Findings & Security Clearances
  - [x] Fee Assessments, Payments & Reconciliation
  - [x] Permits, Conditions, Verification Tokens & Renewals
  - [x] PPP Projects, Milestones, Documents & Disclosures
  - [x] Grievance Redress (GRM) & Audit Logs
- [x] Create base seeders (Roles, Permissions, Sectors, Plateau LGAs, Baseline Services, PPP Projects, Sample Org)
- [x] Verify test runner and base feature tests (`StageOneArchitectureTest` passing with 25 assertions)

### [x] Stage 2: Design System & Public Institutional Website
- [x] Configure Tailwind CSS with PIPRA custom palette (Forest Green, White, Charcoal, Muted Gold)
- [x] Build reusable Blade components (Navbar, Footer, Hero, StatStrip, Card, Button, Form inputs, Badge, Table)
- [x] Implement Public Navigation & Pages:
  - [x] Homepage (`/`) with mandate overview, featured projects, service entry points, and proof points
  - [x] About PIPRA (`/about`, `/about/mandate`, `/about/leadership`, `/about/governance`)
  - [x] Regulatory Services & Fees (`/services`, `/services/{slug}`, `/fees`)
  - [x] Resources & Policy Library (`/resources`, `/resources/{slug}`)
  - [x] News & Press Releases (`/news`, `/news/{slug}`)
  - [x] Contact & Grievance Submission (`/contact`, `/grievance`)
- [x] Implement Search & Filter for resources and services
- [x] **Tests: `StageTwoPublicWebsiteTest` — 10 passed, 62 assertions ✅**

### [x] Stage 3: Auth, Organisation Profiles & Applicant Portal Core
- [x] Authentication suite (Registration, Login, Logout, Rate Limiting)
- [x] Organisation Profiles & KYC:
  - [x] Corporate registration details (CAC/RC number, registered address, TIN, org type)
  - [x] KYC document upload (private disk storage, MIME validation)
  - [x] KYC status accessor (pending → under_review → approved)
  - [x] Org-scoped 403 enforcement (non-members cannot access other org profiles)
- [x] Applicant Portal Dashboard (`/portal/dashboard`):
  - [x] Stats strip: total applications, active, permits, deficiencies
  - [x] Recent applications list
  - [x] Active permits sidebar
  - [x] Quick links and org profile shortcut
- [x] Staff middleware (`staff`) + route group (`/staff/*`)
- [x] Portal sidebar layout with live org name, role-aware routing
- [x] **Tests: `StageThreeAuthPortalTest` — 20 passed, 60 assertions ✅**

### [x] Stage 4: Dynamic Service Catalogue & Application Engine
- [x] Service selection screen (`/portal/apply`) with indicative SLAs, fees, and requirements
- [x] Service-specific dynamic application forms with multi-step wizard:
  - [x] Telecommunications Mast / Tower Erection (`TEL-MAST-01`)
  - [x] Fibre-Optic Cable Right-of-Way (RoW) & Road Reinstatement (`ROW-FIB-01`)
  - [x] Electricity Distribution Cable RoW & Pole Erection (`PWR-ROW-01`)
  - [x] Annual Renewal / Regularisation of Existing Assets (`REN-REG-01`)
- [x] Draft saving, resume & edit capability (`status = 'draft'`)
- [x] Secure private document upload pipeline (`ApplicationDocument`) with MIME validation & size restrictions
- [x] Submission processing:
  - [x] Atomic sequential reference generation (`PIPRA-APP-YYYY-XXXX`)
  - [x] Random secure tracking code (`tracking_code`)
  - [x] Dynamic statutory fee calculation from approved fee versions & items
  - [x] Complete status history audit trail (`ApplicationStatusHistory` + `AuditLog`)
  - [x] Formal printable acknowledgement slip / receipt view (`/portal/applications/{application}/receipt`)
- [x] Applications directory with status/service filtering & search (`/portal/applications`)
- [x] Application tracking detail page with lifecycle stage progress & documents vault
- [x] Interactive Deficiency Notice response engine
- [x] **Tests: `StageFourApplicationEngineTest` — 13 passed, 50 assertions ✅**

### [x] Stage 5: Staff Back Office & Regulatory Workflow Engine
- [x] Staff authentication, department attribution and role-based views (`/staff/dashboard`)
- [x] Application intake queue & completeness screening (`/staff/applications`):
  - [x] Officer assignment and department routing
  - [x] Completeness confirmation gate
  - [x] Structured Deficiency Notice issuance with SLA clock pause mechanics
- [x] Assignment & Technical Review:
  - [x] Route to engineering/technical reviewers
  - [x] Technical review checklist, comments, and statutory recommendations
- [x] Site Inspection Management:
  - [x] Scheduling, officer assignment, and field report capture (actual GPS coordinates, findings summary, recommendation)
- [x] Security Clearance Tracking:
  - [x] External security liaison dossier dispatch (DSS, Nigeria Police, NSCDC)
  - [x] Security clearance outcome tracking with SLA pause/resume
- [x] Fee Assessment & Payment Verification:
  - [x] Automated line-item Demand Notice calculation based on approved gazetted tariffs
  - [x] Payment receipt logging and Finance Officer bank reconciliation gate
- [x] Multi-Tier Delegated Approval Gate:
  - [x] Executive approval / rejection by Director / DG with decision minutes
- [x] Permit Generation & Public Verification:
  - [x] DomPDF server-side PDF generation with anti-tamper watermark & sequential numbering (`PLSG/PIPRA/PERM/YYYY/XXXX`)
  - [x] Public verification endpoint (`/verify-permit?code=...`)
  - [x] Permit suspension and reinstatement enforcement workflow
- [x] **Tests: `StageFiveRegulatoryWorkflowTest` — 16 passed, 71 assertions ✅**

### [ ] Stage 6: PPP Project Pipeline & Public Disclosure Module
- [ ] Internal PPP Project Management:
  - [ ] 14-stage lifecycle tracking (Concept to Handback)
  - [ ] Milestone progress, contracting authority, estimated capital value
- [ ] PPP Disclosure Review Workflow:
  - [ ] Redaction and publication approval gate (separating confidential vs. public data)
  - [ ] Immutable publication history
- [ ] Public PPP Directory (`/projects`, `/projects/pipeline`):
  - [ ] Filtering by sector, LGA, lifecycle stage, and investment readiness
  - [ ] Public disclosure project profile view (`/projects/{slug}`)
- [ ] Investor Expression of Interest (EOI) & Investor Enquiry form

### [ ] Stage 7: SLA Engine, Reporting, Notifications & Grievance Redress
- [ ] SLA working-calendar calculator (Plateau working hours, public holidays, clock pauses)
- [ ] Executive and operational dashboards:
  - [ ] Turnaround times, bottlenecks, overdue case alerts
  - [ ] Revenue assessment vs. verified payment reconciliation
  - [ ] Permit expiry & renewal forecasting
- [ ] Notification dispatch engine (email, portal inbox, deficiency alerts)
- [ ] Grievance Redress Mechanism (GRM):
  - [ ] Ticket submission, case assignment, response logging, resolution status

### [ ] Stage 8: QA, Security Hardening, Automated Testing & Handover
- [ ] Automated feature test suite covering all P0 requirements
- [ ] Role and tenant isolation verification (prevent IDOR, unauthorized file access)
- [ ] Security audit: CSRF, XSS, SQLi protection, file upload validation
- [ ] WCAG 2.2 AA accessibility audit
- [ ] Demo and sample dataset seeding
- [ ] Documentation pack: Admin manual, User manual, Deployment & Backup runbooks, and Decision Log
