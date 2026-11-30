<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\ServiceRequirement;
use App\Models\ServiceFormSchema;
use App\Models\FeeVersion;
use App\Models\FeeItem;
use App\Models\User;

class ServiceCatalogueSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();

        // 1. Service Categories
        $catTelecom = ServiceCategory::firstOrCreate(['slug' => 'telecommunications'], [
            'name' => 'Telecommunications Infrastructure',
            'description' => 'Masts, towers, antennae, fiber-optic ducts, and right-of-way permissions.',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $catPower = ServiceCategory::firstOrCreate(['slug' => 'power-and-energy'], [
            'name' => 'Power & Electricity Transmission',
            'description' => 'Aerial and underground electricity distribution cables, poles, and substations.',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $catUrban = ServiceCategory::firstOrCreate(['slug' => 'urban-infrastructure'], [
            'name' => 'Urban Infrastructure & Regularisation',
            'description' => 'Pipelines, street furniture, duct leasing, annual renewals, and asset regularisation.',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // 2. Service 1: Fibre-Optic Right-of-Way (RoW)
        $svcRow = Service::firstOrCreate(['code' => 'ROW-FIB-01'], [
            'category_id' => $catTelecom->id,
            'name' => 'Right-of-Way (RoW) Permit for Fibre-Optic Cable Laying',
            'slug' => 'fibre-optic-right-of-way',
            'summary' => 'Statutory authorization to excavate, lay, and operate fiber-optic telecommunications cables across state road corridors and wayleaves.',
            'description' => 'Issued pursuant to the Plateau State Infrastructure Promotion and Regulatory Agency Law 2017. Covers route survey, technical wayleave verification, road reinstatement commitment, and alignment clearance.',
            'applicant_category' => 'telecoms',
            'target_sla_days' => 5,
            'validity_months' => 12,
            'legal_basis' => 'PIPRA Law 2017, Part III, Section 15(1)(a)',
            'responsible_unit' => 'Right-of-Way & Linear Infrastructure Unit',
            'required_gates' => ['screening', 'technical_review', 'inspection', 'payment', 'approval'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        // Requirements for RoW
        $reqsRow = [
            ['name' => 'Corporate Registration (CAC) & NCC License', 'code' => 'CAC_NCC', 'document_type' => 'kyc', 'is_mandatory' => true],
            ['name' => 'Route Alignment Drawing & GIS Coordinates', 'code' => 'ROUTE_MAP', 'document_type' => 'engineering_drawing', 'is_mandatory' => true],
            ['name' => 'Road Reinstatement & Method Statement', 'code' => 'METHOD_STATEMENT', 'document_type' => 'method_statement', 'is_mandatory' => true],
            ['name' => 'Environmental Sanitation / EIA Clearance', 'code' => 'ENV_CLEARANCE', 'document_type' => 'environmental_clearance', 'is_mandatory' => false],
        ];
        foreach ($reqsRow as $idx => $r) {
            ServiceRequirement::firstOrCreate(
                ['service_id' => $svcRow->id, 'code' => $r['code']],
                array_merge($r, ['sort_order' => $idx + 1])
            );
        }

        // Schema for RoW Form
        ServiceFormSchema::firstOrCreate(
            ['service_id' => $svcRow->id, 'version' => 1],
            [
                'schema_data' => [
                    'steps' => [
                        [
                            'id' => 'project_info',
                            'title' => 'Route & Infrastructure Scope',
                            'fields' => [
                                ['name' => 'corridor_description', 'label' => 'Route Corridor / Wayleave Description', 'type' => 'textarea', 'required' => true],
                                ['name' => 'route_length_meters', 'label' => 'Total Linear Distance (Metres)', 'type' => 'number', 'required' => true],
                                ['name' => 'depth_meters', 'label' => 'Trench Depth (Metres)', 'type' => 'number', 'required' => true, 'default' => 1.2],
                                ['name' => 'installation_type', 'label' => 'Installation Method', 'type' => 'select', 'required' => true, 'options' => ['Open Trench Excavation', 'Horizontal Directional Drilling (HDD)', 'Micro-trenching', 'Existing Duct Lease']],
                                ['name' => 'contractor_name', 'label' => 'Executing Civil Contractor Name', 'type' => 'text', 'required' => true],
                                ['name' => 'proposed_start_date', 'label' => 'Proposed Work Commencement Date', 'type' => 'date', 'required' => true],
                                ['name' => 'proposed_completion_date', 'label' => 'Estimated Completion Date', 'type' => 'date', 'required' => true],
                            ]
                        ],
                        [
                            'id' => 'reinstatement_plan',
                            'title' => 'Reinstatement & Community Safety',
                            'fields' => [
                                ['name' => 'road_type', 'label' => 'Carriageway / Road Surface Type', 'type' => 'select', 'required' => true, 'options' => ['Asphalt / Paved Road', 'Surface Dressed Road', 'Earth / Gravel Road', 'Pedestrian Walkway / Verge']],
                                ['name' => 'reinstatement_commitment', 'label' => 'Reinstatement Guarantee Commitment', 'type' => 'checkbox', 'required' => true, 'text' => 'Applicant guarantees to restore all road pavements, curbs, and verges to their original condition within 48 hours of backfilling.'],
                            ]
                        ]
                    ]
                ],
                'is_active' => true,
                'created_by' => $admin?->id,
            ]
        );

        // Fee Version for RoW
        $fvRow = FeeVersion::firstOrCreate(
            ['service_id' => $svcRow->id, 'version_code' => 'FV-ROW-2026-01'],
            [
                'effective_from' => '2026-01-01',
                'status' => 'approved',
                'approving_authority' => 'PIPRA Governing Board',
                'proposed_by' => $admin?->id,
                'approved_by' => $admin?->id,
                'approved_at' => now(),
                'approval_evidence_reference' => 'SLA Schedule 2026 / Executive Council Gazetted Tariffs',
                'notes' => 'Gazetted standard RoW rates for linear fiber telecommunications.',
            ]
        );

        FeeItem::firstOrCreate(['fee_version_id' => $fvRow->id, 'code' => 'ROW_ADMIN_APP'], [
            'name' => 'Application & Administrative Processing Fee',
            'fee_type' => 'fixed',
            'base_amount' => 50000.00,
            'unit_label' => 'Per Application',
            'collecting_agency' => 'PIPRA',
            'is_mandatory' => true,
        ]);

        FeeItem::firstOrCreate(['fee_version_id' => $fvRow->id, 'code' => 'ROW_FIB_PER_MTR'], [
            'name' => 'Right-of-Way Wayleave Charge (Linear)',
            'fee_type' => 'per_metre',
            'base_amount' => 145.00,
            'unit_label' => 'Per Linear Metre',
            'collecting_agency' => 'PIPRA',
            'is_mandatory' => true,
        ]);

        FeeItem::firstOrCreate(['fee_version_id' => $fvRow->id, 'code' => 'ROW_REINSTATEMENT_DEP'], [
            'name' => 'Road Reinstatement & Damage Guarantee Fee',
            'fee_type' => 'per_metre',
            'base_amount' => 50.00,
            'unit_label' => 'Per Linear Metre',
            'collecting_agency' => 'PIPRA / Ministry of Works',
            'is_mandatory' => true,
        ]);

        // 3. Service 2: Telecommunications Mast / Tower Permit
        $svcMast = Service::firstOrCreate(['code' => 'TEL-MAST-01'], [
            'category_id' => $catTelecom->id,
            'name' => 'Infrastructure Permit for Telecommunications Mast / Tower Erection',
            'slug' => 'telecom-mast-tower-permit',
            'summary' => 'Statutory permit to construct, erect, or deploy greenfield towers, rooftop masts, and small cell transmission nodes.',
            'description' => 'Mandatory clearance verifying structural integrity, aviation height conformity, environmental safety setback distances, and local tenancy compliances across Plateau State.',
            'applicant_category' => 'telecoms',
            'target_sla_days' => 5,
            'validity_months' => 12,
            'legal_basis' => 'PIPRA Law 2017, Part III, Section 15(1)(d)',
            'responsible_unit' => 'Urban Furniture & Telecommunications Directorate',
            'required_gates' => ['screening', 'technical_review', 'inspection', 'security_clearance', 'payment', 'approval'],
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $reqsMast = [
            ['name' => 'Corporate Registration & NCC Frequency Authorization', 'code' => 'CAC_NCC_FREQ', 'document_type' => 'kyc', 'is_mandatory' => true],
            ['name' => 'Site Plan, Structural Drawings & Soil Investigation Report', 'code' => 'STRUCTURAL_DRAWINGS', 'document_type' => 'engineering_drawing', 'is_mandatory' => true],
            ['name' => 'Land Title Document / Landlord Lease Agreement', 'code' => 'LAND_TITLE', 'document_type' => 'land_title', 'is_mandatory' => true],
            ['name' => 'NCAA Height Clearance / Aviation Safety Certificate', 'code' => 'NCAA_CLEARANCE', 'document_type' => 'aviation_clearance', 'is_mandatory' => true],
            ['name' => 'Fire Service & Environmental Sanitation Certification', 'code' => 'FIRE_ENV_CLEARANCE', 'document_type' => 'clearance', 'is_mandatory' => true],
        ];
        foreach ($reqsMast as $idx => $r) {
            ServiceRequirement::firstOrCreate(
                ['service_id' => $svcMast->id, 'code' => $r['code']],
                array_merge($r, ['sort_order' => $idx + 1])
            );
        }

        // Schema for Mast Form
        ServiceFormSchema::firstOrCreate(
            ['service_id' => $svcMast->id, 'version' => 1],
            [
                'schema_data' => [
                    'steps' => [
                        [
                            'id' => 'site_specifications',
                            'title' => 'Mast / Tower Site Specifications',
                            'fields' => [
                                ['name' => 'site_id', 'label' => 'Operator Site Identification Code', 'type' => 'text', 'required' => true],
                                ['name' => 'mast_type', 'label' => 'Structure Classification', 'type' => 'select', 'required' => true, 'options' => ['Greenfield Lattice Tower', 'Monopole Mast', 'Rooftop Antenna Mount', 'Guyed Mast', 'Micro-Cell / Lamp Post Node']],
                                ['name' => 'height_meters', 'label' => 'Tower Height from Ground Level (Metres)', 'type' => 'number', 'required' => true],
                                ['name' => 'setback_distance_meters', 'label' => 'Setback from Nearest Inhabited Building (Metres)', 'type' => 'number', 'required' => true],
                                ['name' => 'power_source', 'label' => 'Auxiliary Power System', 'type' => 'select', 'required' => true, 'options' => ['Solar / Battery Hybrid', 'National Grid + Diesel Generator Backup', 'Pure Solar Array', 'Gas Generator']],
                                ['name' => 'colocation_capacity', 'label' => 'Number of Shared Tenant Antennas Supported', 'type' => 'number', 'required' => false, 'default' => 3],
                            ]
                        ]
                    ]
                ],
                'is_active' => true,
                'created_by' => $admin?->id,
            ]
        );

        // Fee Version for Mast
        $fvMast = FeeVersion::firstOrCreate(
            ['service_id' => $svcMast->id, 'version_code' => 'FV-MAST-2026-01'],
            [
                'effective_from' => '2026-01-01',
                'status' => 'approved',
                'approving_authority' => 'PIPRA Governing Board',
                'proposed_by' => $admin?->id,
                'approved_by' => $admin?->id,
                'approved_at' => now(),
                'approval_evidence_reference' => 'SLA Schedule 2026 Table 1',
                'notes' => 'Standard tariffs for mast/tower erection and site verification.',
            ]
        );

        FeeItem::firstOrCreate(['fee_version_id' => $fvMast->id, 'code' => 'MAST_SITE_VERIF'], [
            'name' => 'Site Inspection & Engineering Verification Fee',
            'fee_type' => 'fixed',
            'base_amount' => 100000.00,
            'unit_label' => 'Per Site',
            'collecting_agency' => 'PIPRA',
            'is_mandatory' => true,
        ]);

        FeeItem::firstOrCreate(['fee_version_id' => $fvMast->id, 'code' => 'MAST_PERMIT_PER_SITE'], [
            'name' => 'Infrastructure Tower Erection Grant Fee',
            'fee_type' => 'per_mast',
            'base_amount' => 500000.00,
            'unit_label' => 'Per Tower / Mast',
            'collecting_agency' => 'PIPRA',
            'is_mandatory' => true,
        ]);

        FeeItem::firstOrCreate(['fee_version_id' => $fvMast->id, 'code' => 'MAST_TENEMENT_LGA'], [
            'name' => 'Local Government Tenement & Urban Charge (Collected for LGA)',
            'fee_type' => 'fixed',
            'base_amount' => 50000.00,
            'unit_label' => 'Per Site / Per Annum',
            'collecting_agency' => 'Local Government Authority',
            'is_mandatory' => true,
        ]);

        // 4. Service 3: Electricity Distribution Cable & Pole Installation
        $svcPower = Service::firstOrCreate(['code' => 'PWR-ROW-01'], [
            'category_id' => $catPower->id,
            'name' => 'Right-of-Way Permit for Electricity Distribution Cable & Pole Installation',
            'slug' => 'electricity-distribution-right-of-way',
            'summary' => 'Regulatory clearance for laying overhead or underground electric distribution lines, transformer appurtenances, and pole planting.',
            'description' => 'Mandatory permit for generation and distribution utility companies (DisCos, mini-grid operators, independent power producers) within Plateau State.',
            'applicant_category' => 'power',
            'target_sla_days' => 5,
            'validity_months' => 12,
            'legal_basis' => 'PIPRA Law 2017, Part III, Section 15(1)(a)',
            'responsible_unit' => 'Power & Utilities Regulation Unit',
            'required_gates' => ['screening', 'technical_review', 'inspection', 'payment', 'approval'],
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $fvPower = FeeVersion::firstOrCreate(
            ['service_id' => $svcPower->id, 'version_code' => 'FV-PWR-2026-01'],
            [
                'effective_from' => '2026-01-01',
                'status' => 'approved',
                'approving_authority' => 'PIPRA Governing Board',
                'proposed_by' => $admin?->id,
                'approved_by' => $admin?->id,
                'approved_at' => now(),
                'notes' => 'Electricity RoW tariffs.',
            ]
        );

        FeeItem::firstOrCreate(['fee_version_id' => $fvPower->id, 'code' => 'PWR_ADMIN_FEE'], [
            'name' => 'Administrative & Engineering Assessment',
            'fee_type' => 'fixed',
            'base_amount' => 50000.00,
            'unit_label' => 'Per Application',
            'collecting_agency' => 'PIPRA',
            'is_mandatory' => true,
        ]);

        FeeItem::firstOrCreate(['fee_version_id' => $fvPower->id, 'code' => 'PWR_PER_POLE'], [
            'name' => 'Electric Concrete / Wooden Pole Erection Charge',
            'fee_type' => 'per_pole',
            'base_amount' => 5000.00,
            'unit_label' => 'Per Pole',
            'collecting_agency' => 'PIPRA',
            'is_mandatory' => true,
        ]);

        // 5. Service 4: Annual Renewal & Regularisation
        $svcRenewal = Service::firstOrCreate(['code' => 'REN-REG-01'], [
            'category_id' => $catUrban->id,
            'name' => 'Annual Renewal & Infrastructure Audit Certification',
            'slug' => 'annual-renewal-infrastructure-audit',
            'summary' => 'Annual recertification and regularisation of existing telecom masts, fiber networks, and power distribution appurtenances.',
            'description' => 'Confirms ongoing structural safety, maintenance standards, and payment of statutory renewal fees.',
            'applicant_category' => 'all',
            'target_sla_days' => 5,
            'validity_months' => 12,
            'legal_basis' => 'PIPRA Law 2017, Part III, Section 15(1)(e)',
            'responsible_unit' => 'Compliance & Field Monitoring Directorate',
            'required_gates' => ['screening', 'technical_review', 'inspection', 'payment', 'approval'],
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $fvRenewal = FeeVersion::firstOrCreate(
            ['service_id' => $svcRenewal->id, 'version_code' => 'FV-REN-2026-01'],
            [
                'effective_from' => '2026-01-01',
                'status' => 'approved',
                'approving_authority' => 'PIPRA Governing Board',
                'proposed_by' => $admin?->id,
                'approved_by' => $admin?->id,
                'approved_at' => now(),
                'notes' => 'Annual infrastructure audit tariffs.',
            ]
        );

        FeeItem::firstOrCreate(['fee_version_id' => $fvRenewal->id, 'code' => 'REN_AUDIT_MAST'], [
            'name' => 'Annual Mast / Tower Recertification Audit Fee',
            'fee_type' => 'annual_renewal',
            'base_amount' => 150000.00,
            'unit_label' => 'Per Mast / Per Annum',
            'collecting_agency' => 'PIPRA',
            'is_mandatory' => true,
        ]);
    }
}
