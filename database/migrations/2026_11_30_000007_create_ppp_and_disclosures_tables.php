<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppp_projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_code')->unique(); // PL-PPP-2026-001
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('sector'); // Agriculture, Transport, Energy, Water, Tourism, ICT, Minerals, Health
            $table->string('subsector')->nullable();
            $table->string('lga')->nullable();
            $table->text('location_description')->nullable();
            $table->string('sponsoring_mda'); // e.g. Ministry of Transport, Plateau State Water Board
            
            // Internal Master Data
            $table->longText('description');
            $table->longText('public_rationale')->nullable();
            $table->text('asset_description')->nullable();
            $table->text('expected_outcomes')->nullable();
            $table->unsignedTinyInteger('current_stage')->default(1); // 1 to 14 lifecycle stages
            $table->string('stage_name')->default('Concept / Project Identification');
            $table->string('status')->default('in_development'); // in_development, procurement, awarded, under_construction, operational, closed
            $table->decimal('estimated_capital_value', 16, 2)->nullable();
            $table->string('currency')->default('NGN');
            $table->string('ppp_model')->nullable(); // BOT, BOOT, Concession, Lease, JV, Management Contract
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_open_for_investment')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('ppp_project_milestones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ppp_project_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->unsignedTinyInteger('stage_number')->default(1);
            $table->date('target_date')->nullable();
            $table->date('actual_date')->nullable();
            $table->string('status')->default('pending'); // pending, in_progress, achieved, delayed
            $table->text('remarks')->nullable();
            $table->boolean('is_public')->default(true);
            $table->timestamps();
        });

        Schema::create('ppp_project_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ppp_project_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('document_category'); // feasibility_study, rfq, rfp, concession_agreement, environmental_impact, disclosure_sheet
            $table->string('file_path');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('mime_type')->nullable();
            $table->string('classification')->default('public'); // public, internal, confidential
            $table->boolean('disclosure_approved')->default(false);
            $table->foreignId('approved_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ppp_disclosures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ppp_project_id')->constrained()->cascadeOnDelete();
            $table->integer('version')->default(1);
            $table->json('disclosure_data'); // Structured fields as per Plateau State PPP Disclosure Framework
            $table->string('status')->default('draft'); // draft, review_pending, approved, published
            $table->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->text('redaction_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('investor_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique(); // PIPRA-INV-ENQ-2026-0001
            $table->foreignId('ppp_project_id')->nullable()->constrained('ppp_projects')->nullOnDelete();
            $table->string('organisation_name');
            $table->string('contact_person');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('country')->default('Nigeria');
            $table->string('sector_of_interest')->nullable();
            $table->string('enquiry_type')->default('general'); // general, ppp_pipeline, eoi, incentives, one_stop_center
            $table->text('message');
            $table->string('status')->default('new'); // new, assigned, replied, closed
            $table->foreignId('assigned_to_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('internal_notes')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investor_enquiries');
        Schema::dropIfExists('ppp_disclosures');
        Schema::dropIfExists('ppp_project_documents');
        Schema::dropIfExists('ppp_project_milestones');
        Schema::dropIfExists('ppp_projects');
    }
};
