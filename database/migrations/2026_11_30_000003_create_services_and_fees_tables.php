<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('service_categories')->cascadeOnDelete();
            $table->string('code')->unique(); // e.g. TEL-MAST-01, ROW-FIB-01
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->string('applicant_category')->default('all'); // telecoms, power, general
            $table->integer('target_sla_days')->default(5); // default 5 working days from PRD
            $table->integer('validity_months')->default(12);
            $table->string('legal_basis')->nullable();
            $table->string('responsible_unit')->default('Infrastructure & Right-of-Way');
            $table->json('required_gates')->nullable(); // ['screening', 'technical_review', 'inspection', 'security_clearance', 'payment', 'approval']
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('service_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('code');
            $table->string('document_type');
            $table->boolean('is_mandatory')->default(true);
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('service_form_schemas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->integer('version')->default(1);
            $table->json('schema_data'); // form field definitions, steps, validation rules
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('fee_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('version_code'); // e.g. FV-2026-01
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->string('status')->default('draft'); // draft, proposed, approved, archived
            $table->string('approving_authority')->nullable();
            $table->foreignId('proposed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_evidence_reference')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('fee_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fee_version_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('code');
            $table->string('fee_type')->default('fixed'); // fixed, per_metre, per_pole, per_mast, annual_renewal, manual_assessment, percentage
            $table->decimal('base_amount', 14, 2)->default(0.00);
            $table->string('unit_label')->nullable(); // per metre, per mast, per pole, per annum
            $table->string('collecting_agency')->default('PIPRA'); // PIPRA, Local Government, Ministry of Environment, Fire Service
            $table->text('conditions')->nullable();
            $table->boolean('is_mandatory')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_items');
        Schema::dropIfExists('fee_versions');
        Schema::dropIfExists('service_form_schemas');
        Schema::dropIfExists('service_requirements');
        Schema::dropIfExists('services');
        Schema::dropIfExists('service_categories');
    }
};
