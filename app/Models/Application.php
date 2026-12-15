<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Application extends Model
{
    public const STATUSES = [
        'applied' => 'Applied',
        'under_review' => 'Under Review',
        'shortlisted' => 'Shortlisted',
        'rejected' => 'Rejected',
        'interview_scheduled' => 'Interview Scheduled',
        'selected' => 'Selected',
        'offered' => 'Offered',
        'withdrawn' => 'Withdrawn',
    ];

    protected $fillable = [
        'job_post_id',
        'student_profile_id',
        'resume_id',
        'resume_snapshot_path',
        'resume_snapshot_name',
        'cover_letter',
        'status',
        'status_remarks',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class, 'job_post_id');
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class)->orderByDesc('scheduled_at');
    }

    public function offer(): HasOne
    {
        return $this->hasOne(Offer::class);
    }

    public function canBeWithdrawn(): bool
    {
        return in_array($this->status, ['applied', 'under_review', 'shortlisted'], true);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucwords(str_replace('_', ' ', $this->status));
    }
}
