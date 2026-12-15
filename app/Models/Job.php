<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Job extends Model
{
    protected $table = 'job_posts';

    protected $fillable = [
        'company_id',
        'job_category_id',
        'posted_by',
        'title',
        'employment_type',
        'work_mode',
        'location',
        'description',
        'requirements',
        'responsibilities',
        'experience_level',
        'salary_min',
        'salary_max',
        'stipend',
        'duration',
        'openings',
        'application_deadline',
        'status',
        'moderation_status',
        'moderation_remarks',
        'moderated_by',
        'moderated_at',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'application_deadline' => 'date',
            'published_at' => 'datetime',
            'moderated_at' => 'datetime',
            'salary_min' => 'decimal:2',
            'salary_max' => 'decimal:2',
            'stipend' => 'decimal:2',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(JobCategory::class, 'job_category_id');
    }

    public function recruiter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }

    public function eligibility(): HasOne
    {
        return $this->hasOne(EligibilityCriteria::class, 'job_post_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'job_post_id');
    }

    public function savedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saved_jobs', 'job_post_id', 'user_id')
            ->withTimestamps();
    }

    public function scopeVisibleToStudents(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where('moderation_status', 'approved')
            ->whereHas('company', function (Builder $companyQuery) {
                $companyQuery->where('verification_status', 'approved')
                    ->where('is_suspended', false);
            });
    }

    public function isEligibleFor(?StudentProfile $profile): array
    {
        $criteria = $this->eligibility;
        $reasons = [];

        if (! $profile) {
            return ['eligible' => false, 'reasons' => ['Complete your student profile first.']];
        }

        if (! $profile->is_placement_eligible) {
            $reasons[] = 'Your placement eligibility is currently marked ineligible by the Placement Office.';
        }

        if ($criteria) {
            if ($criteria->min_cgpa !== null && ($profile->cgpa === null || (float) $profile->cgpa < (float) $criteria->min_cgpa)) {
                $reasons[] = "Minimum CGPA required: {$criteria->min_cgpa}";
            }

            if ($criteria->max_backlogs !== null && (int) $profile->active_backlogs > (int) $criteria->max_backlogs) {
                $reasons[] = "Maximum active backlogs allowed: {$criteria->max_backlogs}";
            }

            if (! empty($criteria->eligible_departments) && $profile->department) {
                $allowedDepts = array_map('strtolower', $criteria->eligible_departments);
                if (! in_array(strtolower($profile->department), $allowedDepts, true)) {
                    $reasons[] = 'Eligible departments: ' . implode(', ', $criteria->eligible_departments);
                }
            } elseif (! empty($criteria->eligible_departments) && ! $profile->department) {
                $reasons[] = 'Department information is required.';
            }

            if (! empty($criteria->eligible_graduation_years)) {
                $years = array_map('intval', $criteria->eligible_graduation_years);
                if (! $profile->graduation_year || ! in_array((int) $profile->graduation_year, $years, true)) {
                    $reasons[] = 'Eligible graduation years: ' . implode(', ', $years);
                }
            }
        }

        return [
            'eligible' => count($reasons) === 0,
            'reasons' => $reasons,
        ];
    }

    public function isExpired(): bool
    {
        return $this->application_deadline !== null && $this->application_deadline->lt(now()->startOfDay());
    }
}
