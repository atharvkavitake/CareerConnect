<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_post_id')->constrained('job_posts')->cascadeOnDelete();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->foreignId('resume_id')->nullable()->constrained('resumes')->nullOnDelete();
            $table->string('resume_snapshot_path')->nullable();
            $table->string('resume_snapshot_name')->nullable();
            $table->text('cover_letter')->nullable();
            $table->string('status', 40)->default('applied');
            $table->text('status_remarks')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->unique(['job_post_id', 'student_profile_id']);
            $table->index(['status', 'created_at']);
        });

        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->cascadeOnDelete();
            $table->foreignId('scheduled_by')->constrained('users')->cascadeOnDelete();
            $table->string('round_name')->default('Interview Round');
            $table->string('interview_type', 40)->default('online');
            $table->dateTime('scheduled_at');
            $table->unsignedSmallInteger('duration_minutes')->default(45);
            $table->string('meeting_link')->nullable();
            $table->string('location')->nullable();
            $table->text('instructions')->nullable();
            $table->string('status', 30)->default('scheduled');
            $table->string('result', 30)->default('pending');
            $table->timestamps();

            $table->index(['status', 'scheduled_at']);
        });

        Schema::create('interview_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interview_id')->unique()->constrained('interviews')->cascadeOnDelete();
            $table->foreignId('evaluator_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('technical_rating')->nullable();
            $table->unsignedTinyInteger('communication_rating')->nullable();
            $table->unsignedTinyInteger('overall_rating')->nullable();
            $table->string('recommendation', 40)->nullable();
            $table->text('comments');
            $table->timestamps();
        });

        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->unique()->constrained('applications')->cascadeOnDelete();
            $table->foreignId('issued_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->string('job_title');
            $table->decimal('salary_package', 12, 2);
            $table->date('joining_date');
            $table->date('expiry_date')->nullable();
            $table->string('location')->nullable();
            $table->text('terms')->nullable();
            $table->string('status', 30)->default('pending');
            $table->text('student_response_note')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'company_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
        Schema::dropIfExists('interview_feedback');
        Schema::dropIfExists('interviews');
        Schema::dropIfExists('applications');
    }
};
