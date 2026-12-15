<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlacementDrive extends Model
{
    protected $fillable = [
        'created_by',
        'title',
        'description',
        'drive_date',
        'end_date',
        'venue',
        'mode',
        'min_cgpa',
        'max_backlogs',
        'eligible_departments',
        'eligible_graduation_years',
        'registration_deadline',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'drive_date' => 'date',
            'end_date' => 'date',
            'registration_deadline' => 'date',
            'min_cgpa' => 'decimal:2',
            'max_backlogs' => 'integer',
            'eligible_departments' => 'array',
            'eligible_graduation_years' => 'array',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(
            Company::class,
            'placement_drive_companies',
            'placement_drive_id',
            'company_id'
        )->withPivot(['job_post_id', 'notes'])->withTimestamps();
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(DriveRegistration::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    public function isEligibleFor(?StudentProfile $profile): array
    {
        $reasons = [];

        if (! $profile) {
            return ['eligible' => false, 'reasons' => ['Complete your student profile first.']];
        }

        if (! $profile->is_placement_eligible) {
            $reasons[] = 'Your placement eligibility is disabled.';
        }

        if ($this->min_cgpa !== null && ($profile->cgpa === null || (float) $profile->cgpa < (float) $this->min_cgpa)) {
            $reasons[] = "Minimum CGPA required: {$this->min_cgpa}";
        }

        if ($this->max_backlogs !== null && (int) $profile->active_backlogs > (int) $this->max_backlogs) {
            $reasons[] = "Maximum active backlogs allowed: {$this->max_backlogs}";
        }

        if (! empty($this->eligible_departments)) {
            $allowed = array_map('strtolower', $this->eligible_departments);
            if (! $profile->department || ! in_array(strtolower($profile->department), $allowed, true)) {
                $reasons[] = 'Eligible departments: ' . implode(', ', $this->eligible_departments);
            }
        }

        if (! empty($this->eligible_graduation_years)) {
            $years = array_map('intval', $this->eligible_graduation_years);
            if (! $profile->graduation_year || ! in_array((int) $profile->graduation_year, $years, true)) {
                $reasons[] = 'Eligible graduation years: ' . implode(', ', $years);
            }
        }

        return [
            'eligible' => count($reasons) === 0,
            'reasons' => $reasons,
        ];
    }
}
