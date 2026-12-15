<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('placement_drives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('drive_date');
            $table->date('end_date')->nullable();
            $table->string('venue')->nullable();
            $table->string('mode', 30)->default('onsite');
            $table->decimal('min_cgpa', 4, 2)->nullable();
            $table->unsignedSmallInteger('max_backlogs')->nullable();
            $table->json('eligible_departments')->nullable();
            $table->json('eligible_graduation_years')->nullable();
            $table->date('registration_deadline')->nullable();
            $table->string('status', 30)->default('upcoming');
            $table->timestamps();

            $table->index(['status', 'drive_date']);
        });

        Schema::create('placement_drive_companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_drive_id')->constrained('placement_drives')->cascadeOnDelete();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('job_post_id')->nullable()->constrained('job_posts')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['placement_drive_id', 'company_id']);
        });

        Schema::create('drive_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_drive_id')->constrained('placement_drives')->cascadeOnDelete();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->string('status', 30)->default('registered');
            $table->timestamps();

            $table->unique(['placement_drive_id', 'student_profile_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drive_registrations');
        Schema::dropIfExists('placement_drive_companies');
        Schema::dropIfExists('placement_drives');
    }
};
