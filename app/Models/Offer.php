<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Offer extends Model
{
    protected $fillable = [
        'application_id',
        'issued_by',
        'company_id',
        'student_profile_id',
        'job_title',
        'salary_package',
        'joining_date',
        'expiry_date',
        'location',
        'terms',
        'status',
        'student_response_note',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'salary_package' => 'decimal:2',
            'joining_date' => 'date',
            'expiry_date' => 'date',
            'responded_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function isExpired(): bool
    {
        return $this->expiry_date !== null && $this->expiry_date->lt(now()->startOfDay());
    }
}
