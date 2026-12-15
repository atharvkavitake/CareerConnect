<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EducationRecord extends Model
{
    protected $fillable = [
        'student_profile_id',
        'institution_name',
        'degree',
        'department',
        'passing_year',
        'score_type',
        'score_value',
        'is_current',
    ];

    protected function casts(): array
    {
        return [
            'passing_year' => 'integer',
            'score_value' => 'decimal:2',
            'is_current' => 'boolean',
        ];
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }
}
