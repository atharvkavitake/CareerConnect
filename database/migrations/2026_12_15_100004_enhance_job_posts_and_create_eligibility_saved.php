<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_posts', function (Blueprint $table) {
            $table->foreignId('job_category_id')->nullable()->after('company_id')->constrained('job_categories')->nullOnDelete();
            $table->string('duration', 100)->nullable()->after('stipend');
            $table->string('moderation_status', 30)->default('approved')->after('status');
            $table->text('moderation_remarks')->nullable()->after('moderation_status');
            $table->foreignId('moderated_by')->nullable()->after('moderation_remarks')->constrained('users')->nullOnDelete();
            $table->timestamp('moderated_at')->nullable()->after('moderated_by');

            $table->index(['status', 'moderation_status']);
        });

        Schema::create('eligibility_criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_post_id')->unique()->constrained('job_posts')->cascadeOnDelete();
            $table->decimal('min_cgpa', 4, 2)->nullable();
            $table->unsignedSmallInteger('max_backlogs')->nullable();
            $table->json('eligible_departments')->nullable();
            $table->json('eligible_courses')->nullable();
            $table->json('eligible_graduation_years')->nullable();
            $table->json('required_skills')->nullable();
            $table->text('additional_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('saved_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('job_post_id')->constrained('job_posts')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'job_post_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saved_jobs');
        Schema::dropIfExists('eligibility_criteria');

        Schema::table('job_posts', function (Blueprint $table) {
            $table->dropIndex(['status', 'moderation_status']);
            $table->dropConstrainedForeignId('moderated_by');
            $table->dropConstrainedForeignId('job_category_id');
            $table->dropColumn([
                'duration',
                'moderation_status',
                'moderation_remarks',
                'moderated_at',
            ]);
        });
    }
};
