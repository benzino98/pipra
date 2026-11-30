# Product Requirements Document (PRD)

# PIPRA Digital Platform
## Plateau State Infrastructure Promotion and Regulatory Agency

**Document type:** Product Requirements Document (PRD)  
**Version:** 1.0  
**Date:** 30 November 2026  
**Status:** Draft for stakeholder validation  
**Product owner:** Plateau State Infrastructure Promotion and Regulatory Agency (PIPRA)  
**Proposed implementation:** Laravel + Blade  
**Delivery approach:** Responsive public website, secure investor/applicant portal and staff administration back office

---

## Document control

| Item | Description |
|---|---|
| Purpose | Define the business, functional, experience, technical and operational requirements for the PIPRA digital platform. |
| Primary source document | PIPRA Service Level Agreement (SLA), supplied by the project owner (11 pages). |
| External policy sources | Plateau State PPP Policy and Guidelines (2021); Plateau State PPP Disclosure Framework; SABER/PEBEC materials; Plateau State Executive Council extract dated 17 December 2025. |
| Existing digital presence | [investinplateau.com](https://investinplateau.com/) (to be assessed for content migration, domain continuity and reuse). |
| Approval required from | PIPRA leadership and designated business/process owners; relevant legal, finance, ICT and PPP stakeholders. |

> **Important:** This is a product and software requirements document, not a legal opinion. The SLA contains fee descriptions and legal references that require confirmation by PIPRA and its legal/finance authorities before they are configured as binding public information or used for payment calculations.

## 1. Executive summary

PIPRA requires a credible digital platform that performs two connected but distinct jobs:

1. **Promote Plateau State as an investible infrastructure destination.** Explain the Agency's mandate, investment proposition, sector opportunities, PPP framework, project pipeline, procurement opportunities, investor support and public disclosures.
2. **Digitise the Agency's regulatory and service-delivery processes.** Enable eligible organisations to create accounts, submit right-of-way and infrastructure permit applications, upload KYC and technical documents, receive assessments and decisions, pay approved charges through an authorised payment channel, track applications, receive permits and manage renewals.

The platform should be more than a brochure website. It should provide a controlled, auditable workflow from application intake to assessment, security clearance where applicable, payment, approval, permit issuance and compliance monitoring. It should also support PPP project lifecycle information and public disclosure in line with Plateau State's PPP policy and disclosure framework.

The recommended product is a **single Laravel application with clearly separated public, applicant/investor and staff experiences**. Laravel Blade will render the server-side interface. The application should use a modular monolith architecture for maintainability and controlled delivery, rather than introducing unnecessary microservices for the first release.

### Product vision

> Make PIPRA the trusted digital gateway for infrastructure regulation, project facilitation and transparent private-sector participation in Plateau State.

### Primary outcomes

- Make the Agency's mandate, services, fees, requirements and service standards easy to find.
- Reduce physical visits, incomplete submissions, manual follow-ups and avoidable processing delays.
- Give applicants a reliable, traceable view of their applications and permit status.
- Give PIPRA staff one operational workspace for reviewing, routing, approving and monitoring applications.
- Publish accurate, approved PPP project information and investment opportunities to build investor confidence.
- Create an auditable record of decisions, fees, communications, documents and regulatory actions.

## 2. Background and business context

### 2.1 PIPRA mandate reflected in the supplied SLA

The supplied SLA identifies the Agency's responsibilities under the Plateau State Infrastructure Promotion and Regulatory Agency (PIPRA) Law of 2017, Part III, No. 15. As described in the SLA, these include:

- Issuing permits for right-of-way use to telecommunications operators and electricity generation/distribution companies.
- Disconnecting or dismantling cables and other infrastructure laid or erected without the required permission.
- Authorising qualified officers to inspect infrastructure for compliance; the SLA states inspection should take place between 8:00 a.m. and 4:00 p.m.
- Regulating urban furniture such as telecommunications antennae, masts and towers on land or buildings.
- Implementing rates and fees for permits to erect antennae, masts and towers as prescribed by the Board.
- Requiring clients to disclose information relating to public infrastructure.
- Investigating suspected violations of the Law.
- Directing MDAs, communities and local governments to align with the Law and applicable templates.
- Designing and developing an infrastructure aerial map.
- Liaising with federal and international agencies on infrastructure safety.

The website and portal must present these functions accurately and translate only the services approved by PIPRA into digital workflows.

### 2.2 SLA service commitments and current baseline

The supplied SLA is titled *Service Level Agreement on the Promotion of Transparency and Efficiency in the Business Environment: Plateau State Infrastructure Promotion and Regulatory Agency (PIPRA)*. It describes the Agency's services, beneficiaries, fees, requirements, steps, response timelines and validity.

Its recurring service procedure is:

1. Client applies to PIPRA.
2. Client submits relevant KYC documentation.
3. Application is processed, with the SLA stating a five-working-day processing period.
4. Permit is granted to the client.
5. Compliance monitoring follows.

The SLA describes consent/clearance within five working days where there is full compliance with applicable requirements, and repeatedly references security clearance. The product must therefore make the five-working-day service standard visible while recording when a complete application is received, when it is awaiting an applicant or external agency, and when the clock is paused or resumed under an approved policy.

**Do not promise automatic approval in five days.** The system should communicate that the SLA target applies to complete applications and that security clearance, inspections, missing information or other authorised dependencies may affect the processing timeline. The exact clock rules must be approved by PIPRA.

### 2.3 Services and charges listed in the SLA

The SLA lists (among other items): mast/tower permits; V-SAT permits; rooftop transmission single poles; annual renewals; tenement rates collected on behalf of local governments; pollution, environmental sanitation and fire service charges collected for relevant agencies; right-of-way permits for fibre-optic cables; road reinstatement charges; pipeline reinstatement; duct lease; electricity distribution cable right-of-way; annual cable inspections; power distribution appurtenances; electric pole erection; application/site verification fees; penalties; and regularisation of existing infrastructure.

The document contains entries that require verification before implementation. Examples include differing/overlapping right-of-way fibre rates, inconsistent or malformed monetary figures in some rows, a reference to Cross River State in a Plateau-specific row, and inconsistent descriptions of some renewal/penalty entries. The system must not silently correct these values or hard-code them. PIPRA must approve a current fee schedule, service catalogue, beneficiary/collecting authority and effective date before go-live.

### 2.4 SABER and DLI 3 context

The World Bank/PEBEC SABER programme is a results-based reform programme supporting state-level improvements to the business-enabling environment, including public-private partnerships and investment promotion. PEBEC's SABER overview identifies PPP and investment promotion frameworks among the programme's reform areas.

The Plateau State Executive Council extract dated 17 December 2025 states that SABER DLI 3 focuses on improvement in public-private partnership and that implementation of the Project Facilitation Fund (PFF) Business Plan, Rules, Governance and Operational Manual is critical to the DLI. It records Executive Council approval of implementation of the PFF Business Plan and Operational Manual and directs relevant MDAs to support operationalisation, with PICTDA directed to upload the documents to the State's official website.

For the PIPRA platform, this context means the product should support the Agency's PPP and investment facilitation mandate with:

- A structured and searchable PPP/infrastructure project pipeline.
- Public project profiles with controlled disclosure fields.
- Project lifecycle stage and milestone management for authorised staff.
- Investor enquiry and expression-of-interest (EOI) capture where a project is open for market engagement.
- A document/resource library for approved PPP policies, guidelines, PFF materials, templates and disclosures.
- Clear separation between public information and confidential project, procurement, bid, financial or personal information.

The PFF itself should not be represented as a payment wallet or online fund-management system in this first release unless its approved business plan, rules, governance and operational manual explicitly require that functionality. The website should publish approved PFF information and link to any separately governed operational process.

### 2.5 Existing PIPRA digital presence

At the time of research, [investinplateau.com](https://investinplateau.com/) presents PIPRA as the apex agency coordinating and facilitating private-sector participation in infrastructure development. It describes PPP structuring, investment promotion and facilitation, business reforms/One-Stop Investment Center functions, project research and data intelligence, and sector opportunities including infrastructure, agriculture, minerals and tourism.

The new product should preserve valid content and brand equity while improving information architecture, visual credibility, accessibility, content governance and transaction capability. Before development, PIPRA must confirm whether investinplateau.com remains the preferred domain or whether a government subdomain is required. Avoid launching duplicate official websites with inconsistent project or fee information.

## 3. Product goals, objectives and success measures

### 3.1 Business goals

| Goal | Product contribution |
|---|---|
| Investor confidence | Publish authoritative project, sector, policy, governance and disclosure information. |
| Improved regulatory service | Digitise application intake, review, decision, permit issuance and renewal. |
| Transparency | Publish approved fees, requirements, service standards, PPP project milestones and public documents. |
| Operational efficiency | Reduce manual data entry, paper files, untracked email and walk-in status enquiries. |
| Accountability | Record who performed each action, when, why and under which authority. |
| Better management information | Provide operational reports on volumes, turnaround, bottlenecks, revenue records and compliance. |

### 3.2 Proposed KPIs

Baseline values must be measured during discovery. Targets below are proposed and must be agreed with PIPRA.

| KPI | Definition | Initial target after stabilisation |
|---|---|---|
| Online application adoption | Share of eligible applications submitted through the portal | 70%+ within 12 months |
| Complete-at-first-submission rate | Applications that meet mandatory intake requirements without a deficiency notice | 70%+ within 6 months |
| Application traceability | Applications with complete status and action history | 100% |
| SLA monitoring coverage | Applications with measurable processing timestamps | 100% |
| Applicant status enquiries | Reduction in manual calls/visits for status checks | 40% reduction from baseline |
| Permit retrieval | Approved permits available for secure download by authorised applicants | 100% of digitally issued permits |
| PPP project data completeness | Published project profiles meeting approved disclosure template | 90%+ for projects approved for publication |
| Content freshness | Public project/news/policy content with owner and review date | 100% of active content |
| Availability | Monthly production availability, excluding approved maintenance | 99.5% target |

## 4. Users, personas and access groups

### 4.1 External users

1. **Telecommunications operator:** Applies for mast/tower, V-SAT, fibre-optic right-of-way, duct lease, renewals and related permissions.
2. **Electricity generation/distribution company:** Applies for power cable right-of-way, pole erection, appurtenances, inspection and related permits.
3. **Other infrastructure operator:** May submit applications relating to pipelines or other infrastructure, subject to PIPRA-approved service catalogue.
4. **Investor/private-sector proponent:** Reviews investment opportunities, submits investor enquiries, downloads project information and expresses interest in an open opportunity.
5. **MDA/contracting authority:** Shares project proposals and supporting information with PIPRA through a controlled process (portal access may be enabled in a later phase).
6. **Citizen/public user:** Reads public information, fees, laws, policies, disclosures, notices and contact information; submits a general enquiry or grievance where enabled.

### 4.2 Internal users

1. **System Administrator:** Manages accounts, roles, settings, reference data and technical configuration; cannot approve a permit solely by virtue of technical access.
2. **Content Editor:** Creates and updates website content, news, notices and resource records; publishes only within assigned permissions.
3. **Application Intake Officer:** Checks incoming applications for completeness and records deficiency requests.
4. **Technical Reviewer:** Reviews engineering drawings, route/site information, specifications and technical compliance.
5. **Compliance/Inspection Officer:** Plans inspections, records findings, uploads evidence and recommends corrective action.
6. **Security Clearance Liaison/Officer:** Records clearance request, reference, status and outcome where PIPRA is authorised to do so; the system must not impersonate or automate an external security agency's decision.
7. **Finance/Revenue Officer:** Confirms assessed charges, payment evidence and reconciliation status; does not change approved tariffs without authorisation.
8. **Approving Officer/Director:** Reviews recommendations and makes decisions within delegated authority.
9. **PPP Project Officer:** Maintains internal project pipeline records, stages, milestones, documents and disclosure readiness.
10. **Management/Executive Viewer:** Views dashboards, reports, SLA performance and audit summaries without editing operational records.

### 4.3 Role-based access control

Permissions must be granted by role and, where necessary, by department, application type or record assignment. The system must support least privilege, separation of duties and configurable approval thresholds. No single user should be able to alter a fee, confirm a payment, approve an application and erase the corresponding audit evidence.

## 5. Product scope

### 5.1 In scope — Release 1 (MVP)

**A. Public website**
- Homepage and institutional navigation.
- About PIPRA: mandate, history, leadership, governance, departments/units and contact information.
- PPP and infrastructure development: PPP approach, lifecycle, project pipeline and project profiles.
- Investment promotion: sector pages, investment opportunities, investor support and enquiry form.
- Regulatory services: service catalogue, application requirements, fee schedule, service timelines, downloadable forms/guidelines and online application entry points.
- PPP disclosure and transparency: public project information, milestone updates and approved documents.
- News, announcements, events and media gallery.
- Resource/document library with categories, search, version/date and downloads.
- FAQs, grievance/contact channels, privacy notice, accessibility and terms.
- Search engine optimisation and analytics-ready page structure.

**B. Applicant portal**
- Organisation/user registration and login.
- Email verification and password reset.
- Organisation profile and authorised representative details.
- Start, save draft, submit and track applications.
- Service-specific dynamic forms.
- Secure document upload and validation.
- Application reference number and acknowledgement.
- Deficiency notices and applicant resubmission.
- Status timeline and secure messages/notifications.
- Fee assessment visibility and payment reference/status (payment gateway integration subject to approval).
- Permit/decision letter download where approved.
- Renewal reminders and renewal application initiation.
- Applicant dashboard and application history.

**C. Staff back office**
- Staff authentication and role/permission management.
- Application work queue and assignment.
- Completeness screening and deficiency management.
- Technical review, internal comments and recommendations.
- Security clearance tracking (status and evidence/reference only).
- Inspection scheduling and inspection reports.
- Fee assessment and payment verification/reconciliation.
- Multi-stage decision/approval workflow.
- Permit generation from controlled templates, unique permit number and verification status.
- Renewal and expiry tracking.
- Compliance monitoring and enforcement case records.
- Audit log and operational reports.
- CMS for public pages, news, resource library, fee schedule and service catalogue.
- PPP project pipeline management and controlled publication.

### 5.2 Recommended Release 2

- GIS-enabled infrastructure/asset map and spatial search, subject to availability and quality of geospatial data.
- MDA project proposal submission and internal project appraisal workflow.
- Investor account with saved opportunities and EOI workspace.
- PPP procurement workspace for RFQ/RFP publication, bidder registration and controlled tender document distribution. Bid submission should be a separately approved scope with stronger procurement controls.
- Advanced PPP disclosure workflow, contract milestone updates and downloadable project datasets.
- Integration with approved state payment/revenue platform, identity service, email/SMS gateway and government document management system.
- Mobile/PWA enhancements and offline field inspection capture.
- Public dashboard for aggregated service-performance statistics.

### 5.3 Out of scope unless separately approved

- Replacing PIPRA's statutory decision-making or delegated approval authority.
- Automatically granting permits based solely on payment.
- Making or issuing security clearance decisions on behalf of external agencies.
- Full state-wide GIS/infrastructure inventory creation where source data does not exist.
- Operating the Project Facilitation Fund, disbursing funds, managing investments or processing fund transactions.
- Full e-procurement/bid evaluation platform in MVP.
- Native iOS/Android applications.
- Integrations with external government systems without documented API access and approval.
- Publishing confidential bids, personal data, commercially sensitive financial models or unredacted contracts.

## 6. Information architecture and navigation

The public site should use a clear, task-oriented navigation system. Avoid a large generic mega-menu with overlapping labels.

### Proposed primary navigation

1. **About PIPRA**
   - Overview & Mandate
   - Leadership & Governance
   - Departments / Units
   - Laws, Policies & Guidelines
   - Contact
2. **Projects & PPP**
   - PPP Framework
   - Project Pipeline
   - Featured Projects
   - Project Lifecycle
   - PPP Disclosures
   - Project Facilitation Fund (PFF)
3. **Invest in Plateau**
   - Why Plateau
   - Investment Sectors
   - Investment Opportunities
   - Investor Support / One-Stop Investment Centre
   - Submit an Investor Enquiry
4. **Regulatory Services**
   - Services & Permits
   - Fees & Charges
   - Application Requirements
   - Apply Online
   - Track Application
   - Renew a Permit
   - Compliance & Inspections
5. **Resources**
   - Publications & Reports
   - Laws & Regulations
   - Forms & Templates
   - News & Announcements
   - FAQs

Persistent header actions: **Apply for a Permit**, **Explore Projects**, **Track Application**. On mobile, these actions should remain easy to reach without crowding the navigation.

### Proposed public URL structure

- `/`
- `/about`, `/about/mandate`, `/about/leadership`, `/about/governance`
- `/projects`, `/projects/{slug}`, `/projects/pipeline`, `/projects/disclosures`
- `/invest`, `/invest/sectors/{slug}`, `/invest/opportunities/{slug}`, `/invest/enquiry`
- `/services`, `/services/{slug}`, `/fees`, `/apply`
- `/resources`, `/resources/{slug}`, `/news`, `/news/{slug}`
- `/contact`, `/grievance`, `/privacy`, `/accessibility`

Portal URLs should be clearly separated, e.g. `/portal/login`, `/portal/dashboard`, `/portal/applications` and `/staff/...`. Public-facing route names must not expose internal system identifiers.

## 7. Detailed functional requirements

Priority definitions: **P0 = essential for launch**, **P1 = important**, **P2 = later enhancement**.

### 7.1 Public website and CMS

| ID | Requirement | Priority |
|---|---|---|
| WEB-001 | The homepage shall explain PIPRA's mandate and present clear pathways for investors, infrastructure operators and the public. | P0 |
| WEB-002 | The website shall display the Agency's approved logo, name, official contact details and approved government identity elements. | P0 |
| WEB-003 | The CMS shall allow authorised editors to create, preview, publish, unpublish and schedule pages, news and announcements. | P0 |
| WEB-004 | Content shall support draft, review and publish permissions. | P0 |
| WEB-005 | Each public content item shall support title, slug, summary, body, featured image, category, author/owner, publication date, review date and SEO metadata. | P0 |
| WEB-006 | The resource library shall support PDF and approved office-document downloads, categories, descriptions, publication/effective dates and version labels. | P0 |
| WEB-007 | Public users shall be able to search and filter projects, services, news and resources. | P1 |
| WEB-008 | The site shall display a clear last-updated date for dynamic project, fee and policy information. | P0 |
| WEB-009 | Public pages shall support accessible headings, keyboard navigation, meaningful alt text and readable contrast. | P0 |
| WEB-010 | The CMS shall maintain revision history and identify the user who changed and published content. | P1 |

### 7.2 Service catalogue and fee schedule

| ID | Requirement | Priority |
|---|---|---|
| SVC-001 | Each service shall have a name, description, applicant category, eligibility, requirements, steps, responsible unit, published processing target, validity, fee rules and relevant legal/policy basis. | P0 |
| SVC-002 | Services shall be configurable and not hard-coded into application logic. | P0 |
| SVC-003 | Fee items shall support fixed, per metre, per span, per pole, per mast/site, percentage, annual renewal, tiered and manually assessed fee types where approved. | P0 |
| SVC-004 | Every fee shall have an effective-from date, optional effective-to date, approval status, approving authority and audit history. | P0 |
| SVC-005 | Only authorised finance/admin roles shall propose fee changes; a separate authorised approver shall publish them. | P0 |
| SVC-006 | The public fee schedule shall show the amount/unit, what it applies to, beneficiary/collecting authority and any applicable conditions. | P0 |
| SVC-007 | The application form shall calculate a fee only where the applicable rule and required quantities are unambiguous and approved. | P0 |
| SVC-008 | Where assessment requires technical review or a site measurement, the portal shall display “Assessment pending” rather than inventing a fee. | P0 |
| SVC-009 | Fee schedule changes shall not retroactively alter a submitted application unless an authorised policy decision is recorded. | P1 |

**Fee governance rule:** The SLA is the initial business reference, not a machine-readable authoritative tariff. PIPRA must provide a signed-off fee master spreadsheet or schedule before fee calculation is enabled. The system must preserve historic fee versions for audit and dispute resolution.

### 7.3 Applicant registration and organisation profile

| ID | Requirement | Priority |
|---|---|---|
| APP-001 | An applicant shall register using email and password, verify the email address and accept the privacy notice and portal terms. | P0 |
| APP-002 | The applicant shall create or join an organisation profile with legal name, registration number (where applicable), organisation type, address, contact details and authorised representative. | P0 |
| APP-003 | The system shall support multiple users linked to one organisation, with organisation owner/admin and applicant roles. | P1 |
| APP-004 | The applicant shall be able to update profile details while retaining a record of material changes. | P1 |
| APP-005 | Staff shall be able to flag duplicate or suspicious organisation records for review. | P1 |
| APP-006 | Sensitive KYC documents shall be stored privately and accessible only to authorised users. | P0 |

### 7.4 Online application workflow

| ID | Requirement | Priority |
|---|---|---|
| APP-010 | Applicants shall select a service from the approved service catalogue and see eligibility, requirements, indicative processing time and fee basis before starting. | P0 |
| APP-011 | The system shall present a service-specific form with conditional fields based on service type and applicant answers. | P0 |
| APP-012 | Applicants shall save drafts and resume later. | P0 |
| APP-013 | The system shall validate mandatory fields and file requirements before submission. | P0 |
| APP-014 | On successful submission, the system shall generate a unique human-readable application reference and timestamped acknowledgement. | P0 |
| APP-015 | The application shall retain a snapshot of the service, form schema and fee version used at submission. | P0 |
| APP-016 | Staff shall be able to mark an application complete, incomplete or requiring clarification, with a reason and deadline where applicable. | P0 |
| APP-017 | Applicants shall receive deficiency requests and upload corrected or additional documents against the relevant request. | P0 |
| APP-018 | All application status changes, comments, assignments, approvals and document versions shall be timestamped and attributable to a user. | P0 |
| APP-019 | Applicants shall see a plain-language status timeline, not internal confidential notes. | P0 |
| APP-020 | Applicants shall be able to withdraw an application before a defined workflow point, subject to PIPRA policy; the withdrawal reason shall be recorded. | P1 |
| APP-021 | Staff shall be able to return an application to an earlier stage only with a reason and audit record. | P1 |
| APP-022 | The system shall prevent an application from reaching permit issuance until all mandatory workflow gates are completed. | P0 |

### 7.5 Service-specific data capture

The exact form fields and required documents must be validated with PIPRA's technical and legal teams. The initial form design should allow configuration for the following data groups:

**Organisation/KYC**
- Registered organisation name and registration number.
- Registered and operating addresses.
- Applicant/authorised representative name, designation, email and phone.
- Evidence of authority to act for the organisation.
- Corporate registration/KYC documents as approved by PIPRA.

**Infrastructure/site details**
- Service/permit category.
- Infrastructure type and purpose.
- Proposed site/location, LGA, community/street and coordinates where available.
- Route alignment/wayleave description for linear infrastructure.
- Number of masts, poles, spans, sites or length in metres as relevant.
- Technical specifications, drawings, method statements and reinstatement plan where required.
- Proposed start/end dates and contractor details where applicable.
- Existing permit/reference for renewal or regularisation.

**Documents**
- Corporate/KYC documents.
- Site ownership, consent or right-of-way evidence where applicable.
- Engineering drawings and technical specifications.
- Route/site maps and coordinates.
- Environmental, fire, security or other external clearances where legally required.
- Proof of payment only where the approved payment model requires it.

Each service type must have its own configurable required-document checklist. Do not force every applicant to upload every document.

### 7.6 Staff workflow and approvals

| ID | Requirement | Priority |
|---|---|---|
| WF-001 | Staff shall have role-specific dashboards showing assigned, unassigned, overdue and recently updated cases. | P0 |
| WF-002 | Intake officers shall perform completeness screening and issue structured deficiency notices. | P0 |
| WF-003 | Applications shall be assignable to a department, officer and reviewer. | P0 |
| WF-004 | Technical reviewers shall record findings, attach evidence and recommend approve, reject or request clarification. | P0 |
| WF-005 | The system shall support security-clearance tracking with request date, reference, responsible liaison, status, outcome date and supporting evidence. | P0 |
| WF-006 | The system shall support inspection scheduling, officer assignment, date/time, location, checklist, findings, photos and recommendation. | P0 |
| WF-007 | Finance officers shall record assessed charges and payment confirmation/reconciliation details. | P0 |
| WF-008 | Approvals shall follow configurable approval levels and delegated authority. | P0 |
| WF-009 | The approving officer shall be able to approve, reject or return an application with a reason. | P0 |
| WF-010 | Permit generation shall use approved templates and unique sequential permit numbers. | P0 |
| WF-011 | A permit shall contain a QR code or verification code that resolves to a public verification page showing only non-sensitive permit validity information. | P1 |
| WF-012 | The system shall record permit conditions, validity period, covered sites/assets and renewal date. | P0 |
| WF-013 | Staff shall be able to open a compliance case linked to an application or permit. | P1 |
| WF-014 | Enforcement actions and notices shall be recorded with authorisation, evidence, dates and outcome. | P1 |

### 7.7 SLA and turnaround management

- The platform shall record `submitted_at`, `completeness_confirmed_at`, `processing_started_at`, `waiting_for_applicant_at`, `waiting_for_external_clearance_at`, `inspection_pending_at`, `decision_at` and `permit_issued_at` where applicable.
- The system shall calculate elapsed working time using an approved Plateau State working-day calendar, holidays and business hours.
- The SLA target shall be configurable by service, not hard-coded as a universal five-day rule.
- The dashboard shall distinguish gross elapsed time from PIPRA-controlled processing time and waiting time.
- The system shall flag cases approaching or exceeding the approved service target.
- A staff member must select a reason when placing a case on hold; holds must be visible to supervisors and auditable.
- Reports shall show median and average turnaround, cases within/outside target, time by workflow stage and reasons for delay.

**Acceptance condition:** PIPRA management must approve the clock-start event, clock-stop/hold rules, work calendar and treatment of external security clearance before SLA calculations are used for performance reporting.

### 7.8 Payment and revenue records

The MVP should be payment-provider agnostic. PIPRA must identify the approved state payment gateway, revenue account structure, remittance process and reconciliation authority before integration.

- A fee assessment shall have a unique assessment/reference number, fee line items, quantity, rate, total, due date and status.
- Payment initiation shall redirect to or securely invoke the approved payment provider; do not store card or bank credentials.
- The application shall only be marked paid after verified gateway callback or authorised finance reconciliation.
- Gateway callbacks must be authenticated, idempotent and logged.
- Staff must not be able to mark a payment as successful without a recorded source/reference and permission.
- Refunds, reversals, waivers and adjustments require authorised reason codes and audit history.
- Where a charge is collected on behalf of another agency or local government, the system must identify the beneficiary and reconciliation category. Do not imply that all collected fees belong to PIPRA.
- If payment integration is not ready, launch with a controlled “assessment and payment verification” process and clearly display approved payment instructions; do not create a fake payment gateway or accept uploads as proof without verification.

### 7.9 Permit, renewal and verification

- Approved permits shall be generated as non-editable PDF documents from an approved template.
- Each permit shall have a unique permit number, issue date, expiry date/validity, holder, service type, approved assets/sites/route, conditions and issuing authority.
- The applicant shall be able to download issued permits from their portal.
- The public verification page shall reveal only the minimum information required to confirm authenticity and status (e.g. permit number, holder organisation, permit category, issue/expiry dates and valid/expired/suspended status), subject to PIPRA approval.
- The system shall generate renewal reminders at configurable intervals (e.g. 90, 60 and 30 days before expiry; final values to be agreed).
- Renewal shall reference the prior permit and allow update of site/asset details.
- Expired, suspended, revoked or superseded permits shall not be shown as valid.

### 7.10 PPP and project pipeline management

The PPP module is a project information and workflow capability, not simply a static gallery.

**Project record fields (internal master):**
- Project title, unique internal code and public slug.
- Sector/subsector and location/LGA.
- Sponsoring MDA/contracting authority.
- Project need/problem statement and strategic rationale.
- Description of asset/service and expected public outcomes.
- Indicative/approved project value and currency, with source/date and disclosure permission.
- PPP model/procurement approach where approved for disclosure.
- Project stage, status, stage-entry date and milestone history.
- Procurement notices and deadlines where public.
- Investor/market engagement contact or instructions.
- Project documents, version, classification and disclosure status.
- Project officer, internal notes and next action.

**Project stages:** The system should support configurable stages aligned to the approved Plateau PPP process. The 2021 PPP Policy and Guidelines describe planning/project identification and selection, feasibility, procurement, preferred bidder/contract negotiation and approvals. The exact production workflow must be confirmed against the current approved policy and regulations. A suggested baseline is:

1. Concept / project identification.
2. Screening and prioritisation.
3. Pre-feasibility and value-for-money/affordability assessment.
4. Approval-in-principle.
5. Project inception and steering arrangements.
6. Feasibility / business case development.
7. Procurement preparation.
8. Market notice / RFQ / RFP.
9. Bid evaluation and preferred bidder.
10. Contract negotiation and approvals.
11. Financial close / contract execution.
12. Implementation / construction.
13. Operations and performance monitoring.
14. Handback / close-out.

**Public project disclosure:**
- Public project profile shall display only approved disclosure fields.
- The Plateau State PPP Disclosure Framework includes basic project information (project name, location, sector, sponsoring agency, estimated value/cost breakdown, project need, expected policy outcomes, asset/service description and rationale) and actual project milestones.
- The framework describes disclosure at project inception and updates following project registration/status changes. The system should support due dates and publication approvals based on the final adopted disclosure schedule.
- Confidential information must be classified, redacted and excluded from public output unless approved for disclosure.
- A disclosure reviewer shall approve the public version before publication.
- Maintain an immutable publication history and date/time of each public update.

**Project pipeline public interface:** Search/filter by sector, location, stage and status; sort by most recently updated; show a clear distinction between open investment opportunities, projects in development, projects under procurement and projects already in implementation. Do not label a project “open for investment” unless PIPRA has approved an active market engagement.

### 7.11 Investor engagement

- Investor enquiry form shall capture organisation, contact person, sector, opportunity/project of interest, investment interest, message and consent.
- The system shall generate an enquiry reference and route it to the responsible unit.
- Staff shall classify, assign, respond, record meetings and close enquiries.
- EOI submissions shall be enabled only against projects with an active and approved EOI window.
- EOI must include clear deadline, eligibility, submission instructions and contact point.
- The MVP should not accept confidential bid submissions through a general contact form.

### 7.12 Notifications and communication

- Email notifications for account verification, application submission, deficiency request, resubmission, status update, fee assessment, payment confirmation, decision, permit issuance and renewal reminders.
- SMS may be added through an approved provider; it is not a launch dependency unless budgeted and configured.
- Notification templates shall be editable by authorised administrators with review/publish control.
- Staff shall be able to send a secure portal message linked to an application.
- Notification delivery failures shall be logged and retryable.
- Avoid including KYC documents, confidential technical details or sensitive personal information in email/SMS content; direct users to the secure portal.

### 7.13 Grievance and complaints

The SLA references the Grievance Redress Mechanism (GRM). The website shall provide an accessible grievance channel and publish the approved process. MVP requirements:
- Submit a grievance with category, description, related application/reference (optional), preferred contact and supporting file (optional).
- Generate a grievance reference and acknowledgement.
- Route to authorised GRM officer.
- Track received, assigned, under review, response issued and closed statuses.
- Record resolution, response date and escalation.
- Public reporting shall use aggregated, anonymised statistics only.

The GRM workflow, response standards and appeal/escalation policy must be supplied by PIPRA; do not invent them.

### 7.14 Reporting and dashboards

**Management dashboard**
- Applications received by service, period and status.
- Applications awaiting intake, technical review, clearance, inspection, payment and approval.
- SLA performance and overdue cases.
- Permit issuance, renewals due, expired and suspended permits.
- Fee assessments, verified payments, pending reconciliation and refunds/adjustments.
- Compliance inspections and outstanding actions.
- Investor enquiries and response performance.
- PPP pipeline by sector, stage, status and estimated value where disclosure/management permissions allow.

**Operational reports**
- Application register and full history.
- Turnaround and bottleneck report.
- Deficiency reasons and resubmission frequency.
- Fee/permit register and payment reconciliation.
- Expiry/renewal register.
- Inspection and compliance report.
- PPP project milestone and disclosure compliance report.

Reports shall support date filters and CSV/XLSX/PDF export according to permissions. Sensitive exports must be logged.

## 8. Core workflows

### 8.1 Infrastructure permit application — target workflow

```mermaid
flowchart TD
 A[Applicant visits PIPRA website] --> B[Select service and review requirements/fees]
 B --> C[Register or sign in]
 C --> D[Complete service-specific form and upload documents]
 D --> E[Submit application]
 E --> F[Generate reference and acknowledgement]
 F --> G[Intake completeness screening]
 G -->|Incomplete| H[Deficiency notice to applicant]
 H --> I[Applicant supplies missing information]
 I --> G
 G -->|Complete| J[Assign technical reviewer]
 J --> K[Technical assessment]
 K -->|Clarification required| H
 K -->|Inspection required| L[Schedule and conduct inspection]
 L --> M[Inspection report]
 K -->|Clearance required| N[Record external security clearance status]
 M --> O[Consolidate review recommendation]
 N --> O
 K --> O
 O --> P[Fee assessment and payment verification]
 P --> Q[Approval by delegated authority]
 Q -->|Rejected/returned| R[Notify applicant with reason]
 Q -->|Approved| S[Generate and issue permit]
 S --> T[Applicant downloads permit]
 T --> U[Compliance monitoring and renewal]
```

This workflow is configurable. Some services may not require inspection or external clearance. PIPRA must define the actual mandatory gates for each service.

### 8.2 PPP project publication workflow

```mermaid
flowchart TD
 A[PPP officer creates/updates project record] --> B[Complete project data and upload evidence]
 B --> C[Set information classification]
 C --> D[Prepare public disclosure version]
 D --> E[Disclosure reviewer checks completeness and redactions]
 E -->|Changes required| B
 E -->|Approved| F[Authorised publisher releases project profile]
 F --> G[Public project pipeline/profile]
 G --> H[Project milestone/status change]
 H --> A
```

### 8.3 Fee schedule update workflow

```mermaid
flowchart TD
 A[Authorised officer proposes fee change] --> B[Enter fee, unit, service, beneficiary and effective dates]
 B --> C[Attach legal/Board approval evidence]
 C --> D[Finance/legal review]
 D -->|Return| B
 D -->|Recommend| E[Designated approving authority]
 E -->|Reject| F[Record rejection]
 E -->|Approve| G[Publish new fee version]
 G --> H[Public schedule and new applications use effective version]
```

## 9. UX and visual design direction

### 9.1 Design objective

The visual identity should feel like a serious public infrastructure and investment institution: confident, restrained, editorial, data-led and trustworthy. Avoid the generic AI-generated government website pattern of oversized gradients, floating glass cards, excessive rounded corners, decorative blobs, stock-photo collages, animated counters with no source and repetitive icon grids.

### 9.2 Design references and what to learn from them

These are references for information architecture and presentation patterns, not templates to copy:

1. **Nigeria Sovereign Investment Authority (NSIA) website redesign case study** — useful for organising institutional mandate, investment strategy, funds, projects, governance, financial reports, sustainability, news and procurement into clear destinations. Reference: [CKDIGITAL NSIA case study](https://ckdigital.com/work/nsia).
2. **Infrastructure Concession Regulatory Commission (ICRC)** — useful for a clear PPP identity, project portfolio presentation, resources/document library and a dedicated searchable project directory. Reference: [ICRC website](https://www.icrc.gov.ng/) and [ICRC project directory](https://www.icrc.gov.ng/projects-2/).
3. **UK Infrastructure Pipeline** — useful for presenting a forward-looking pipeline with filters, project stage/status, expected spend and investor-relevant information. Reference: [UK Infrastructure Pipeline](https://www.gov.uk/government/publications/uk-infrastructure-pipeline).
4. **Existing PIPRA website** — preserve the local investment narrative and sector focus, but improve clarity, content depth, navigation and transaction capability. Reference: [investinplateau.com](https://investinplateau.com/).

### 9.3 Proposed visual language

- **Brand anchor:** Use PIPRA's existing official logo and its green/white identity as the primary brand cue. Confirm approved logo artwork and usage rules with the Agency. The 2021 PPP Policy document shows an agency mark combining a Plateau map silhouette, infrastructure imagery and a handshake motif; use the official vector/master artwork rather than redrawing it.
- **Palette:** Deep forest green as primary; a darker near-black green for headers; warm off-white or very light neutral for page backgrounds; charcoal for body text; muted gold/ochre as a restrained secondary accent; neutral greys for borders and metadata. Derive exact tokens from approved brand assets after a brand review.
- **Typography:** Use a highly legible professional sans-serif family such as Inter, Source Sans 3 or IBM Plex Sans. Use strong typographic hierarchy and restrained weights. Avoid decorative display fonts.
- **Layout:** Editorial grid, generous but controlled whitespace, clear section rhythm, strong alignment, wide project photography and structured information panels.
- **Photography:** Use authentic Plateau State infrastructure, project locations, landscapes, construction, public facilities and business activity. Avoid generic skyscraper images that could represent any country. Obtain usage rights and captions/locations.
- **Data presentation:** Use clean tables, project status labels, milestone timelines, maps only where validated data exists, and charts with labelled sources and reporting dates.
- **Motion:** Minimal and purposeful. No autoplay video or excessive parallax. Respect reduced-motion settings.
- **Cards:** Use cards only where they help compare projects or navigate categories. Do not make every paragraph a rounded card.

### 9.4 Homepage composition

Recommended homepage sequence:

1. **Utility bar:** Plateau State Government identity, official contact, accessibility/text-size controls if approved.
2. **Main header:** PIPRA logo, concise navigation, prominent “Apply for a Permit” and “Explore Projects” actions.
3. **Hero:** One strong authentic Plateau infrastructure/investment image; headline focused on enabling infrastructure investment and responsible development; two clear actions (Explore Investment Opportunities / Access Regulatory Services). Avoid rotating carousel.
4. **Institutional proof strip:** Carefully sourced indicators only (e.g. published project pipeline count or sectors) with source/date. If no verified numbers exist, use short mandate statements instead of fabricated metrics.
5. **Priority investment opportunities:** Three to four featured, approved project profiles with sector, location, stage and a clear detail link.
6. **Regulatory services:** Task-based list of common permits and a direct “View all services” route.
7. **How PIPRA facilitates PPPs:** A concise lifecycle diagram or editorial steps, with links to policy and guidelines.
8. **Sector opportunities:** Agriculture, transport, energy, water, tourism/hospitality, ICT/telecommunications, minerals/industry only where PIPRA confirms active sector priorities.
9. **Transparency and resources:** Latest PPP disclosures, policies, fee schedule and reports.
10. **News and announcements:** Latest approved updates.
11. **Investor call to action:** “Discuss an infrastructure opportunity with PIPRA”.
12. **Footer:** Address, official contact, quick links, legal/privacy, social channels and Plateau State Government link.

### 9.5 Responsive and accessible behaviour

- Mobile-first responsive layouts for public pages and applicant portal.
- Desktop staff back office optimised for dense operational work but usable on tablets.
- WCAG 2.2 AA as the target accessibility standard.
- Full keyboard navigation, visible focus, semantic labels, accessible validation messages, sufficient contrast, alt text and captions.
- Do not rely on colour alone to convey application status.
- Tables must have mobile alternatives or horizontal scrolling with clear affordance.
- File upload must work on mobile devices and provide clear file size/type guidance.

## 10. Technical architecture and implementation requirements

### 10.1 Technology stack

| Layer | Proposed technology |
|---|---|
| Backend | Laravel (latest stable version compatible with hosting/runtime; pin version during technical discovery) |
| Frontend rendering | Laravel Blade templates and Blade components |
| CSS/UI | Tailwind CSS with a custom PIPRA design system; avoid a generic template theme |
| JavaScript | Lightweight Alpine.js or vanilla JavaScript for progressive enhancement; use only where needed |
| Database | MySQL 8.x or a supported managed MySQL-compatible service |
| Authentication | Laravel authentication with verified email, password reset, session security and MFA for privileged staff where feasible |
| Authorisation | Laravel Policies/Gates and role/permission model |
| File storage | Private local/object storage for sensitive documents; public storage only for approved publications |
| Queue/cache | Redis where hosting permits; otherwise database queue for initial deployment with a planned upgrade path |
| Search | MySQL full-text search for MVP; dedicated search service only if scale justifies it |
| PDF | Server-side PDF generation from controlled permit and report templates |
| Testing | Pest or PHPUnit, Laravel feature tests, browser-based end-to-end tests |
| Deployment | Linux server, Nginx/Apache, PHP-FPM, HTTPS, automated deployment pipeline and scheduled backups |

**Blade requirement:** The public website, portal and staff back office should be Blade-rendered. Do not convert the project into a React/Vue SPA. Small interactive components may use Alpine.js/vanilla JS. If Livewire is proposed, it must be explicitly approved and should complement—not replace—the Blade architecture.

### 10.2 Architecture pattern

Use a modular monolith with bounded application modules:

- Identity & Access
- CMS & Media
- Service Catalogue & Fee Configuration
- Organisation & Applicant Profiles
- Permit Applications
- Review & Workflow Engine
- Inspections & Compliance
- Payments & Reconciliation
- Permits & Renewals
- PPP Projects & Disclosure
- Investor Enquiries
- Notifications
- Grievance Redress
- Reporting & Audit

Keep business rules in application/domain services, not in Blade views or controllers. Controllers should remain thin. Use Form Requests for validation, Policies for access control, queued jobs for notifications/PDF generation where appropriate, events/listeners for domain events, and database transactions for critical workflow changes.

### 10.3 Suggested database entities

A preliminary data model should include:

- `users`, `roles`, `permissions`, `user_roles`, `organisations`, `organisation_users`
- `content_pages`, `news_posts`, `media_files`, `resource_documents`, `content_revisions`
- `services`, `service_requirements`, `service_form_schemas`, `service_fee_rules`, `fee_versions`, `fee_approvals`
- `applications`, `application_answers`, `application_status_histories`, `application_assignments`, `application_comments`, `application_deficiencies`
- `application_documents`, `document_versions`, `document_types`
- `clearance_records`, `inspections`, `inspection_checklists`, `inspection_findings`
- `fee_assessments`, `fee_assessment_items`, `payments`, `payment_transactions`, `payment_reconciliations`, `refunds_adjustments`
- `permits`, `permit_assets`, `permit_conditions`, `permit_verifications`, `renewal_reminders`
- `compliance_cases`, `enforcement_actions`
- `ppp_projects`, `project_milestones`, `project_documents`, `project_disclosures`, `project_disclosure_versions`, `project_enquiries`, `expressions_of_interest`
- `grievances`, `notifications`, `notification_templates`
- `audit_logs`, `system_settings`, `working_days`, `holidays`

Use foreign keys, appropriate indexes, status enums/reference tables, created/updated timestamps and soft deletion only where legally and operationally appropriate. Financial, approval and audit records should not be silently deleted.

### 10.4 Security and privacy

- Enforce HTTPS across the entire platform.
- Hash passwords using Laravel's supported secure hashing.
- Enable CSRF protection, secure cookies, session rotation and rate limiting.
- Use MFA for privileged staff accounts where feasible; enforce stronger password and session policies for staff.
- Apply least-privilege RBAC and server-side authorisation on every protected action.
- Store KYC, technical drawings, inspection evidence and internal documents in private storage; serve through authorised, time-limited access.
- Validate MIME type and file extension; scan uploaded files for malware where infrastructure supports it; enforce size limits and safe filenames.
- Protect against SQL injection, XSS, IDOR, mass assignment, CSRF, brute force and insecure direct file access.
- Keep secrets outside source control; use environment variables/secret management.
- Encrypt backups and sensitive storage at rest where supported; protect data in transit.
- Maintain append-only audit records for sensitive actions, approvals, payment verification, fee changes and document access where practical.
- Define data retention, archival, deletion and breach-response policies with PIPRA and the relevant data protection officer/legal team.
- Align personal data handling with the Nigeria Data Protection Act 2023 and applicable NDPC guidance; provide a privacy notice and lawful-purpose/consent wording as advised by counsel.
- Do not expose applicant personal data, KYC, security clearance details, internal comments or confidential project documents in public endpoints or search indexes.

### 10.5 Performance, resilience and operations

- Target Core Web Vitals in the “good” range for key public pages on representative mobile devices.
- Optimise and appropriately size images; use modern formats where supported.
- Paginate all large lists and apply database indexes to search/filter fields.
- Use caching for public pages and read-heavy reference data while invalidating cache on approved content/fee updates.
- Implement queue monitoring, scheduled task monitoring, error logging and uptime monitoring.
- Daily database backups and regular encrypted off-site backups; define recovery point objective (RPO) and recovery time objective (RTO) with PIPRA.
- Test restoration, not merely backup creation.
- Separate development, staging and production environments.
- No production credentials or real applicant data in development.
- Maintain documented deployment, rollback and incident-response procedures.

### 10.6 Hosting and domain considerations

Hosting decisions must consider expected document volume, privacy, uptime, government hosting policy, data residency requirements, backups and support arrangements. Shared hosting may be insufficient for a multi-role transactional portal with queues, private document handling and scheduled tasks. Prefer a managed VPS/cloud or approved government hosting environment with SSH, queue/cron support, SSL, backups and monitoring.

Confirm domain ownership and DNS access for `investinplateau.com` and/or the approved Plateau State Government domain. Implement redirects from legacy URLs where content is migrated. Do not launch a second official domain without an agreed communications and governance decision.

## 11. Content strategy and governance

### 11.1 Content owners

| Content | Business owner | Publisher |
|---|---|---|
| Mandate, legal framework, leadership | Office of DG/Legal | Authorised CMS publisher |
| Services, requirements and fees | Regulatory/Infrastructure unit + Finance/Legal | Designated approver/publisher |
| PPP pipeline and project profiles | PPP/project development unit | Disclosure reviewer + publisher |
| Investment sectors and opportunities | Investment promotion unit | Unit head/authorised publisher |
| News and announcements | Communications/management | Communications editor |
| Policies, guidelines and reports | Document owner | Records/content administrator |
| Contact and grievance process | Administration/GRM owner | Authorised publisher |

### 11.2 Content rules

- Every page/document must have an owner and review date.
- Public project records must have disclosure approval and classification.
- Fee schedules must show effective date and authority/source.
- Superseded policies and tariffs should be archived and clearly marked, not silently overwritten.
- News and project updates must be factual and attributable to an authorised source.
- Investment claims, project values, job numbers and expected returns must not be invented or presented as guaranteed outcomes.
- All documents must be checked for metadata, personal data and confidential information before publication.

## 12. Non-functional requirements

| Category | Requirement |
|---|---|
| Availability | 99.5% monthly target for production, subject to approved hosting/SLA. |
| Performance | Key public pages should load quickly on mid-range mobile devices; target LCP under 2.5 seconds at the 75th percentile where measurable. |
| Scalability | Support growth in users, organisations, applications, documents and projects without a redesign. |
| Security | Follow OWASP secure development practices and perform vulnerability testing before launch. |
| Accessibility | WCAG 2.2 AA target. |
| Compatibility | Current and previous major versions of Chrome, Edge, Firefox and Safari; responsive Android/iOS browsers. |
| Maintainability | Modular Laravel codebase, coding standards, automated tests and technical documentation. |
| Auditability | Traceable records for application, payment, fee, approval, permit and disclosure actions. |
| Data integrity | Referential integrity, transactional updates and controlled state transitions. |
| Usability | Plain language, clear forms, actionable validation and visible progress/status. |
| Localisation | English for MVP; architecture should not prevent additional languages later. |
| Backup/recovery | Encrypted scheduled backups and tested restoration procedure. |

## 13. Analytics and measurement

Implement privacy-conscious analytics for:
- Public page visits and traffic sources.
- Most viewed services, fee pages, projects and resources.
- Clicks on Apply, Track Application, Explore Projects and Investor Enquiry.
- Form start, completion, abandonment and validation failure rates.
- Applicant portal login and successful application submissions.
- Staff workflow throughput and SLA performance.

Do not send names, email addresses, application references, KYC details or other personal/sensitive information to general web analytics tools. Internal operational analytics should be permission-controlled and sourced from the application database.

## 14. Acceptance criteria for MVP

The MVP shall not be accepted until the following are demonstrated in a staging environment using test data:

1. A public visitor can find PIPRA's mandate, services, approved fees, requirements, PPP project pipeline, policy documents and contact channels.
2. An authorised content editor can draft, preview and publish a page/news/resource item, with a recorded publisher and timestamp.
3. An applicant can register, verify email, create an organisation profile and submit at least one configured permit application type.
4. The applicant receives a unique reference and can see a status timeline after submission.
5. An intake officer can review completeness and request missing documents; the applicant can respond securely.
6. A technical reviewer can record findings and a recommendation; the system retains the action history.
7. An authorised officer can record inspection and clearance outcomes where required.
8. Finance can assess charges and verify payment using the approved integration or agreed manual process.
9. An approving officer can approve or reject within configured authority; the system prevents bypassing mandatory gates.
10. An approved permit can be generated, downloaded and verified through a controlled public verification page.
11. The system can calculate SLA elapsed working time using approved clock rules and show overdue cases.
12. Staff can create and update a PPP project, prepare a public disclosure record and publish it only after approval.
13. The system prevents confidential/internal fields and documents from appearing on public pages or search results.
14. Role and permission tests confirm that unauthorised users cannot access staff actions or private files.
15. Backup restoration, basic load/performance, security and accessibility checks are documented.
16. PIPRA receives administrator training, user guides, deployment documentation, source code and handover materials as agreed in contract.

## 15. Risks, dependencies and controls

| Risk/dependency | Impact | Mitigation / decision required |
|---|---|---|
| SLA tariff ambiguities and inconsistent entries | Incorrect fee calculations, disputes and reputational risk | Obtain signed-off tariff schedule; configure effective-dated fee master; legal/finance approval before publication. |
| Unclear workflow ownership and approval authority | Applications stall or approvals are challenged | Conduct process workshops; document RACI and delegated authority matrix. |
| Five-day SLA clock not precisely defined | Misleading performance reports | Agree clock start, hold conditions, working calendar and external dependency treatment. |
| External security clearance dependency | Processing time may exceed target | Track request/status separately; do not claim PIPRA controls external agency turnaround. |
| Payment gateway/API unavailable | Online payment cannot be safely completed | Confirm provider, credentials, callback specification and reconciliation process; use controlled interim workflow. |
| PPP project data incomplete or outdated | Loss of investor confidence | Appoint data owners; validate pipeline; require update dates and disclosure approval. |
| Confidential project/procurement data exposure | Legal, commercial and reputational harm | Classification, redaction, role controls, publication workflow and security testing. |
| No reliable GIS/asset data | Map feature misleads users | Defer GIS until data ownership, accuracy and update process are established. |
| Inadequate hosting environment | Downtime, insecure files, failed queues | Infrastructure assessment; choose hosting that supports Laravel operational needs. |
| Low staff adoption | Parallel paper processes continue | Training, change management, process ownership and phased rollout. |
| Domain/content duplication | Public confusion and inconsistent official information | Decide canonical domain and migrate/redirect existing content. |

## 16. Discovery questions and decisions required before build

These questions are project gates, not optional assumptions:

### Legal and governance
1. Confirm the exact current legal title, enabling Law, relevant sections and any amendments/regulations.
2. Confirm PIPRA's current organisational structure, departments, approval levels and delegated authorities.
3. Confirm the current approved PPP policy, guidelines and disclosure framework versions.
4. Confirm which project and contract information must be disclosed, at what stages, and which information is exempt/confidential.

### Regulatory services
5. Provide the final list of services to digitise in MVP.
6. Provide a signed-off tariff schedule, including fee units, beneficiaries, collecting agencies, effective dates and waiver/penalty rules.
7. Confirm the exact KYC and technical documents for each service.
8. Confirm whether applications require security clearance, inspection or third-party approval and at what point.
9. Confirm how the five-working-day SLA is calculated and what pauses the clock.
10. Confirm permit validity, renewal window, suspension/revocation rules and permit template.

### PPP and investment promotion
11. Provide the current validated PPP pipeline, project values, stage, sponsoring MDAs and public disclosure status.
12. Confirm whether investor EOIs are to be collected through the website and how they will be evaluated/routed.
13. Provide approved PFF Business Plan, Rules, Governance and Operational Manual for accurate publication and any required PFF-related workflow.
14. Confirm which sectors and investment opportunities are currently approved for promotion.

### Operations and integrations
15. Identify payment gateway and state revenue reconciliation process.
16. Identify email/SMS providers and sender identities.
17. Confirm official domain, hosting policy, server access, backup and disaster recovery requirements.
18. Confirm data protection officer/legal contact, retention policy and grievance redress workflow.
19. Confirm who will own and maintain website content after launch.
20. Confirm whether applicant organisations may have multiple portal users and delegated representatives.

## 17. Delivery plan and milestones

A practical delivery sequence is recommended. Calendar duration should be confirmed after discovery and content/data readiness assessment.

| Phase | Main activities | Deliverables / exit gate |
|---|---|---|
| 0. Inception & discovery | Stakeholder interviews, SLA walkthrough, legal/fee validation, process mapping, domain/hosting review | Approved process maps, service catalogue, RACI, decision log, scope baseline |
| 1. Product and UX design | Sitemap, user journeys, wireframes, design system, responsive prototypes, usability review | Approved UX/UI designs and content model |
| 2. Foundation | Laravel project, environments, auth/RBAC, CMS foundation, design components, audit framework | Secure application foundation and CI/deployment baseline |
| 3. Public website | Homepage, institutional pages, projects, services, fees, resources, news, contact | Public site content-ready and reviewed |
| 4. Applicant portal | Organisation accounts, application forms, uploads, tracking, notifications | End-to-end applicant submission workflow |
| 5. Staff workflow | Work queues, review, deficiencies, clearance, inspection, fees, approvals, permits | End-to-end staff processing and permit issuance |
| 6. PPP module | Project records, stages, disclosure review, public pipeline, investor enquiry | Approved PPP project publication workflow |
| 7. QA, UAT & security | Functional, regression, accessibility, performance, security, backup/restore tests | Signed UAT and security remediation report |
| 8. Training & go-live | Staff training, content loading, migration, production launch, hypercare | Go-live approval, manuals, handover and support plan |

### Suggested UAT scenarios

- Telecommunications operator submits a mast/tower application.
- Telecommunications operator submits a fibre-optic right-of-way application with route length and reinstatement information.
- Electricity distribution company submits an aerial/underground cable permit.
- Applicant receives a deficiency notice and resubmits documents.
- Technical reviewer requests inspection and records findings.
- Staff records an external security clearance status.
- Finance assesses and verifies a fee.
- Approving officer issues a permit and applicant downloads it.
- Permit reaches renewal window and reminder is generated.
- PPP officer updates a project milestone and publishes approved disclosure.
- Public visitor searches the project pipeline and downloads a published policy.
- Unauthorised user attempts to open another organisation's application/document and is denied.

## 18. Recommended project deliverables

- Approved PRD and requirements traceability matrix.
- Business process maps and service catalogue.
- Role/permission matrix and approval authority matrix.
- Sitemap, user journeys, wireframes and high-fidelity UI designs.
- Design system (tokens, components, typography, spacing, states and responsive rules).
- Laravel source code and database migrations/seeders.
- Public website, applicant portal and staff back office.
- Configured permit workflows and approved service forms.
- PPP project pipeline and disclosure module.
- Test plans, automated tests, UAT scripts and test reports.
- Security, performance and accessibility test reports.
- Deployment, backup, restore and incident runbooks.
- Administrator and end-user manuals.
- Training and handover sessions.
- Content migration plan and redirect map.

## 19. Source references and research notes

### Primary source supplied for this PRD

- **PIPRA Service Level Agreement**, 11 pages, supplied by the project owner. Key material: mandate and legal basis (page 1); SLA objectives, stakeholders, review and grievance redress (page 2); service/fee/beneficiary/requirements/timeline tables (pages 2–11). The SLA repeatedly lists application, KYC submission, processing, permit grant and compliance monitoring, with a five-working-day response target subject to full compliance and security clearance.

### Official and institutional external sources

1. **PEBEC — State Action on Business Enabling Reforms (SABER):** programme background and reform areas, including PPP and investment promotion frameworks.  
   https://www.pebec.gov.ng/saber
2. **Plateau State Executive Council extract, 17 December 2025 — SABER/PFF:** states DLI 3 focuses on PPP improvement and identifies implementation of the PFF Business Plan, Rules, Governance and Operational Manual as critical; records approval and directs relevant MDAs and PICTDA actions.  
   https://plateaustate.gov.ng/saber/wp-content/uploads/PFF-PLSG-EXCO-Extract.pdf
3. **Plateau State PPP Policy and Guidelines (December 2021):** describes the State's rationale for PPPs, institutional framework and PPP lifecycle, including planning, feasibility and procurement.  
   https://www.plateaustate.gov.ng/uploads/Plateau-PPP-Policy-and-Guidelines-2021-Dec-6.pdf
4. **Plateau State PPP Disclosure Framework (Annex L):** sets out disclosure principles, confidentiality, public information and templates for project information and milestones.  
   https://www.plateaustate.gov.ng/uploads/DLI3/Plateau%20State%20PPP%20Disclosure%20Framework%20.pdf
5. **Plateau State PPP Pipeline Projects document:** provides an example of a published pipeline and sector/project listing; all entries should be revalidated before reuse because the document is historical and some fields may be stale or inconsistent.  
   https://www.plateaustate.gov.ng/uploads/DLI3/PLATEAU%20PPP-PROJECTs.pdf
6. **Plateau State PIPRA website:** current institutional narrative, service areas and sector/investment positioning.  
   https://investinplateau.com/
7. **World Bank — Improving the Business Enabling Environment in Nigeria:** SABER's reform rationale and results-based support for state-level reforms.  
   https://www.worldbank.org/en/news/press-release/2022/09/29/improving-the-business-enabling-environment-in-nigeria
8. **ICRC — Projects directory:** reference for a searchable PPP project portfolio and sector/stage-oriented discovery.  
   https://www.icrc.gov.ng/projects-2/
9. **ICRC — Resources/document library:** reference for a structured PPP regulatory framework, knowledge centre, research and standard documents library.  
   https://www.icrc.gov.ng/document-library/
10. **UK Infrastructure Pipeline:** reference for investor-facing infrastructure pipeline data, project stage/status, expected spend and downloadable data.  
    https://www.gov.uk/government/publications/uk-infrastructure-pipeline
11. **CKDIGITAL — NSIA website redesign case study:** design/information architecture reference for presenting an institutional investment mandate, projects, governance, reports and procurement information.  
    https://ckdigital.com/work/nsia

### Interpretation notes

- The supplied SLA governs the proposed regulatory-service analysis. Its fee entries have not been treated as verified current tariffs.
- The Plateau PPP Policy and Disclosure Framework are the primary sources for the PPP lifecycle and disclosure requirements in this PRD.
- The 17 December 2025 Executive Council extract is used specifically for the local SABER DLI 3/PFF context. It does not by itself define every website feature or establish that the website should operate the PFF.
- Existing website content is treated as a current-state reference, not automatically as approved final copy.
- Design references inform visual and information-architecture direction; the PIPRA design must be original and grounded in the Agency's own brand and Plateau-specific imagery.

---

# Appendix A — Antigravity implementation prompt

Use the following prompt in Antigravity after placing this PRD in the project workspace as `PIPRA_PRD.md`.

```text
You are acting as a senior Laravel software architect, product engineer, UI/UX designer and technical lead. Build the PIPRA Digital Platform strictly from the requirements in PIPRA_PRD.md.

PROJECT
Build a professional digital platform for the Plateau State Infrastructure Promotion and Regulatory Agency (PIPRA), Nigeria. It must combine:
1. A polished public institutional/investment website.
2. An applicant portal for infrastructure permit applications and tracking.
3. A secure staff back office for regulatory processing, inspections, fee assessment, approvals, permits, renewals, compliance and PPP project disclosure.

MANDATORY STACK AND ARCHITECTURE
- Backend: Laravel (choose a current stable version compatible with the available PHP environment and document the choice).
- Database: MySQL.
- Frontend: Laravel Blade templates and reusable Blade components.
- Styling: Tailwind CSS with an original PIPRA design system.
- Interactivity: Alpine.js or lightweight vanilla JavaScript only where needed.
- Do not build a React/Vue SPA. Do not replace Blade with a client-side application.
- Use a modular monolith. Keep controllers thin and put business rules in services/actions/domain classes.
- Use Form Requests, Laravel Policies/Gates, database transactions, queues where available, events/listeners and automated tests.
- Use migrations, factories and seeders. Do not manually edit production database state.

FIRST: INSPECT AND PLAN
1. Inspect the existing repository before changing anything. Identify framework/runtime versions, installed packages, current architecture, routes, database state and existing assets.
2. Do not overwrite or delete existing working code without explaining why and obtaining confirmation if destructive.
3. Read PIPRA_PRD.md completely. Create a requirements traceability checklist mapping each P0 requirement to routes, screens, models, policies and tests.
4. Identify assumptions and unresolved business decisions. Do not invent approved tariffs, legal rules, fee values, security clearance requirements, approval authorities, payment credentials or real PPP project facts.
5. Create an implementation plan with milestones and a proposed folder/module structure. Then implement in small, verifiable phases.

DESIGN DIRECTION — IMPORTANT
The design must look like a high-quality public infrastructure/investment institution, not a generic AI-generated landing page.
- Use PIPRA's official logo and green/white brand cues. If the logo asset is missing, create a clearly marked temporary placeholder and request the official vector asset; do not invent a new official logo.
- Use a restrained palette: deep forest green, darker green/near-black, warm off-white, charcoal, neutral greys and a restrained muted-gold accent. Define design tokens centrally.
- Use a professional sans-serif font such as Inter, Source Sans 3 or IBM Plex Sans.
- Use editorial layouts, disciplined grid, strong typography, authentic Plateau infrastructure photography, clear data tables and restrained motion.
- Avoid gradient-heavy backgrounds, glassmorphism, blobs, excessive pill buttons, repetitive rounded cards, giant empty hero sections, auto-rotating carousels, generic skyline stock photos and decorative metrics without verified sources.
- Use design inspiration from the NSIA institutional investment presentation, ICRC PPP project directory and UK Infrastructure Pipeline, but do not copy their layouts or branding.
- Homepage must prioritise PIPRA's mandate, investor opportunities, project pipeline, regulatory services, transparency/resources and clear task actions.
- Make the site excellent on mobile, tablet and desktop. Target WCAG 2.2 AA.

PUBLIC WEBSITE
Implement the sitemap in the PRD: About PIPRA; Projects & PPP; Invest in Plateau; Regulatory Services; Resources; Contact and Grievance. Use a task-oriented navigation with persistent actions for Apply for a Permit, Explore Projects and Track Application. Build CMS-backed pages, news, announcements, resource library, services, fee schedule and PPP project profiles. Include search/filtering where specified. Include SEO metadata, sitemap and accessible semantic markup.

APPLICANT PORTAL
Implement registration, email verification, login, password reset, organisation profile, applicant dashboard, draft applications, service-specific dynamic forms, secure file uploads, submission acknowledgement/reference, deficiency requests, resubmission, status timeline, secure messages, fee assessment/payment status, permit downloads and renewal reminders. Enforce organisation-level data isolation: an applicant must never access another organisation's applications or files.

STAFF BACK OFFICE
Implement secure staff login, RBAC, dashboards and work queues. Include intake completeness checks, assignment, technical review, internal notes, deficiency requests, security clearance tracking, inspection scheduling/reports, fee assessment, payment verification, delegated approval, permit generation, renewals, compliance records, PPP project management, disclosure review, CMS management and audit logs. Separate technical system administration from statutory approval authority.

WORKFLOW RULES
- Implement configurable service workflows; not every permit type necessarily requires every stage.
- A permit cannot be issued unless all configured mandatory gates are complete.
- Five working days is an SLA reference from the supplied SLA, not an unconditional guarantee. Make service targets and clock rules configurable. Do not calculate SLA until working calendar and clock-start/hold rules are configured.
- Track external security clearance as a dependency; do not claim the platform issues security clearance.
- Fee schedule must be effective-dated and approval-controlled. Do not hard-code the figures from the supplied SLA because some entries are inconsistent and need PIPRA validation. Seed fee items as disabled/unapproved placeholders if necessary.
- Do not simulate a payment gateway. Create a provider abstraction and a clearly labelled sandbox/manual verification mode until PIPRA supplies the approved provider and credentials. Verify payment server-side and make callbacks idempotent.
- PPP project records must support internal/public fields and a publication approval/redaction workflow. Never expose internal notes, confidential documents, bidder information or personal data publicly.
- PFF content may be published as approved resources, but do not implement fund disbursement or financial management unless separately authorised.

SECURITY
- Use Laravel's secure authentication, CSRF protection, password hashing, rate limiting and session security.
- Apply server-side authorisation to every protected route/action and private file.
- Store KYC, technical drawings and internal records on private storage; use authorised temporary downloads.
- Validate uploads by MIME type, extension, size and safe filename. Add malware scanning integration hook if available.
- Prevent IDOR, mass assignment, XSS, SQL injection and privilege escalation.
- Keep secrets in environment configuration, never commit credentials.
- Log fee changes, payment verification, approvals, permit issuance, disclosure publication, role changes and sensitive record access.
- Add privacy notice placeholders pending legal review; do not claim compliance certification.

DATA MODEL
Create well-normalised entities based on Appendix 10.3 of the PRD: users/roles/permissions, organisations, CMS content, services, requirements, form schemas, fee rules/versions/approvals, applications/answers/status histories/assignments/deficiencies/documents, clearance records, inspections, fee assessments/payments/reconciliations, permits/conditions/renewals, compliance cases, PPP projects/milestones/documents/disclosures, investor enquiries/EOIs, grievances, notifications, working days/holidays and audit logs. Use foreign keys and indexes. Preserve historical fee and document versions. Do not hard-delete financial, approval or audit records.

DASHBOARDS AND REPORTS
Build role-appropriate dashboards for application volume/status, queues, SLA ageing, pending clearance/inspection/payment/approval, permits and renewals, fee reconciliation, compliance actions, investor enquiries and PPP pipeline. Apply filters and permission-controlled exports. Never expose sensitive data to public analytics.

QUALITY AND TESTING
- Write automated tests for authentication, role permissions, organisation isolation, form validation, file access, workflow transitions, fee versioning, payment callback idempotency, approval gates, permit generation and PPP disclosure privacy.
- Add feature tests for every P0 requirement.
- Test desktop/mobile layouts and keyboard accessibility.
- Include seed data that is clearly fictional and labelled DEMO. Never present demo projects or fee figures as actual PIPRA facts.
- Add error handling, validation states, empty states, loading states, success/failure feedback and audit logs.
- Run migrations, tests, lint/build and fix errors before claiming completion.

DELIVERY PROCESS
Work in these stages and report the outcome of each before moving on:
Stage 1: Repository audit, PRD traceability, architecture and implementation plan.
Stage 2: Design system, sitemap, page templates and public website.
Stage 3: Authentication, organisation accounts, RBAC and applicant portal.
Stage 4: Service catalogue, configurable forms, application workflow and document management.
Stage 5: Staff review, inspections, clearance tracking, fee assessment, approval and permits.
Stage 6: PPP pipeline, project disclosure and investor enquiries.
Stage 7: Reports, notifications, security hardening, accessibility, automated tests and deployment documentation.

At the end of each stage:
- List completed requirements by PRD ID.
- List outstanding requirements and blockers.
- Show files/modules created or changed.
- Report test/build results.
- Do not claim a feature is complete unless it works end-to-end.

FINAL DELIVERABLES
Provide working Laravel source code, database migrations and seeders, `.env.example`, installation instructions, deployment guide, test suite, user/administrator documentation, requirements traceability matrix, and a list of all unresolved decisions requiring PIPRA approval.

Begin with Stage 1. Do not start by generating a generic homepage. The product must be designed and implemented as a coherent government service platform grounded in the PRD.
```

---

**End of PRD**
