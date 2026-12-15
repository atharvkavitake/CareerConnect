<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->foreignId('department_id')->nullable()->after('pincode')->constrained('departments')->nullOnDelete();
            $table->foreignId('course_id')->nullable()->after('department_id')->constrained('courses')->nullOnDelete();
            $table->string('course')->nullable()->after('department');
            $table->string('profile_picture')->nullable()->after('portfolio_url');
            $table->unsignedSmallInteger('active_backlogs')->default(0)->after('cgpa');
            $table->boolean('is_placement_eligible')->default(true)->after('active_backlogs');
            $table->string('placement_status', 30)->default('unplaced')->after('is_placement_eligible');
            $table->text('eligibility_remarks')->nullable()->after('placement_status');

            $table->index(['graduation_year', 'placement_status']);
        });

        Schema::create('education_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->string('institution_name');
            $table->string('degree');
            $table->string('department')->nullable();
            $table->unsignedSmallInteger('passing_year');
            $table->string('score_type', 20)->default('CGPA');
            $table->decimal('score_value', 5, 2);
            $table->boolean('is_current')->default(false);
            $table->timestamps();
        });

        Schema::create('resume_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resume_histories');
        Schema::dropIfExists('education_records');

        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropIndex(['graduation_year', 'placement_status']);
            $table->dropConstrainedForeignId('course_id');
            $table->dropConstrainedForeignId('department_id');
            $table->dropColumn([
                'course',
                'profile_picture',
                'active_backlogs',
                'is_placement_eligible',
                'placement_status',
                'eligibility_remarks',
            ]);
        });
    }
};
