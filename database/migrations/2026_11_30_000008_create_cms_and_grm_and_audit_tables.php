<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('institutional'); // institutional, investment, regulatory, legal
            $table->text('summary')->nullable();
            $table->longText('content');
            $table->string('featured_image')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('status')->default('published'); // draft, review, published, archived
            $table->timestamp('published_at')->nullable();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('review_date')->nullable();
            $table->timestamps();
        });

        Schema::create('news_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('Press Release'); // Press Release, Announcement, Project Milestone, Event
            $table->text('excerpt')->nullable();
            $table->longText('body');
            $table->string('featured_image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('status')->default('published');
            $table->timestamp('published_at')->nullable();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('resource_documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category'); // laws_acts, ppp_policies, pff_framework, guidelines, forms_templates, reports
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('file_extension', 10)->default('pdf');
            $table->string('version')->default('1.0');
            $table->date('effective_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('download_count')->default(0);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('grievances', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique(); // PIPRA-GRM-2026-0001
            $table->string('complainant_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('organisation_name')->nullable();
            $table->string('related_application_ref')->nullable();
            $table->string('category'); // service_delay, fee_dispute, officer_conduct, right_of_way_encroachment, general
            $table->text('description');
            $table->string('evidence_file_path')->nullable();
            $table->string('status')->default('submitted'); // submitted, under_review, investigation, responded, resolved, escalated
            $table->foreignId('assigned_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('resolution_notes')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('user_email')->nullable();
            $table->string('role')->nullable();
            $table->string('action'); // created, updated, status_changed, approved, rejected, fee_assessed, payment_verified, permit_issued, document_uploaded
            $table->string('auditable_type');
            $table->unsignedBigInteger('auditable_id');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('working_days_and_holidays', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->boolean('is_holiday')->default(false);
            $table->string('holiday_name')->nullable();
            $table->boolean('is_weekend')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('working_days_and_holidays');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('grievances');
        Schema::dropIfExists('resource_documents');
        Schema::dropIfExists('news_posts');
        Schema::dropIfExists('content_pages');
    }
};
