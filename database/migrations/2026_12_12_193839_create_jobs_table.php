
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_posts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('posted_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('title');
            $table->string('employment_type');
            $table->string('work_mode')->nullable();
            $table->string('location')->nullable();

            $table->text('description');
            $table->text('requirements')->nullable();
            $table->text('responsibilities')->nullable();
            $table->string('experience_level')->nullable();

            $table->decimal('salary_min', 12, 2)->nullable();
            $table->decimal('salary_max', 12, 2)->nullable();
            $table->decimal('stipend', 12, 2)->nullable();

            $table->unsignedInteger('openings')->default(1);
            $table->date('application_deadline')->nullable();

            $table->string('status')->default('draft');
            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            $table->index(['company_id', 'status']);
            $table->index(['employment_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_posts');
    }
};
