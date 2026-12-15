<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Interview extends Model
{
    public const TYPES = [
        'online' => 'Online / Video Call',
        'in_person' => 'In-Person / Campus',
        'phone' => 'Phone Screening',
        'technical' => 'Technical Assessment',
        'hr' => 'HR Interview',
    ];

    protected $fillable = [
        'application_id',
        'scheduled_by',
        'round_name',
        'interview_type',
        'scheduled_at',
        'duration_minutes',
        'meeting_link',
        'location',
        'instructions',
        'status',
        'result',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'duration_minutes' => 'integer',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function scheduler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scheduled_by');
    }

    public function feedback(): HasOne
    {
        return $this->hasOne(InterviewFeedback::class);
    }
}
