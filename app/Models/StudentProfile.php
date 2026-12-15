<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class StudentProfile extends Model
{
    protected $fillable = [
        'user_id',
        'phone',
        'date_of_birth',
        'gender',
        'address',
        'city',
        'state',
        'pincode',
        'department_id',
        'course_id',
        'department',
        'course',
        'enrollment_number',
        'graduation_year',
        'cgpa',
        'active_backlogs',
        'is_placement_eligible',
        'placement_status',
        'eligibility_remarks',
        'bio',
        'linkedin_url',
        'github_url',
        'portfolio_url',
        'profile_picture',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'graduation_year' => 'integer',
            'cgpa' => 'decimal:2',
            'active_backlogs' => 'integer',
            'is_placement_eligible' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function departmentRecord(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function courseRecord(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(
            Skill::class,
            'student_skills',
            'student_profile_id',
            'skill_id'
        )
            ->withPivot('proficiency_level')
            ->withTimestamps();
    }

    public function resume(): HasOne
    {
        return $this->hasOne(Resume::class);
    }

    public function resumeHistories(): HasMany
    {
        return $this->hasMany(ResumeHistory::class)->latest();
    }

    public function educationRecords(): HasMany
    {
        return $this->hasMany(EducationRecord::class)->orderByDesc('passing_year');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class)->latest();
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class)->latest();
    }

    public function driveRegistrations(): HasMany
    {
        return $this->hasMany(DriveRegistration::class)->latest();
    }

    public function completionPercentage(): int
    {
        $fields = [
            $this->phone,
            $this->date_of_birth,
            $this->gender,
            $this->city,
            $this->department,
            $this->course,
            $this->enrollment_number,
            $this->graduation_year,
            $this->cgpa,
            $this->bio,
        ];

        $filled = collect($fields)->filter(fn ($value) => $value !== null && $value !== '')->count();
        $bonus = ($this->skills()->exists() ? 1 : 0) + ($this->resume()->exists() ? 1 : 0);

        return (int) round((($filled + $bonus) / (count($fields) + 2)) * 100);
    }
}
