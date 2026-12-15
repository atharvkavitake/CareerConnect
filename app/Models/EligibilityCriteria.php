<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EligibilityCriteria extends Model
{
    protected $table = 'eligibility_criteria';

    protected $fillable = [
        'job_post_id',
        'min_cgpa',
        'max_backlogs',
        'eligible_departments',
        'eligible_courses',
        'eligible_graduation_years',
        'required_skills',
        'additional_notes',
    ];

    protected function casts(): array
    {
        return [
            'min_cgpa' => 'decimal:2',
            'max_backlogs' => 'integer',
            'eligible_departments' => 'array',
            'eligible_courses' => 'array',
            'eligible_graduation_years' => 'array',
            'required_skills' => 'array',
        ];
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class, 'job_post_id');
    }
}
