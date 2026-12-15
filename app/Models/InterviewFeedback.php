<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterviewFeedback extends Model
{
    protected $table = 'interview_feedback';

    protected $fillable = [
        'interview_id',
        'evaluator_id',
        'technical_rating',
        'communication_rating',
        'overall_rating',
        'recommendation',
        'comments',
    ];

    protected function casts(): array
    {
        return [
            'technical_rating' => 'integer',
            'communication_rating' => 'integer',
            'overall_rating' => 'integer',
        ];
    }

    public function interview(): BelongsTo
    {
        return $this->belongsTo(Interview::class);
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }
}
