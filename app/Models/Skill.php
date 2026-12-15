<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
    ];

    public function studentProfiles(): BelongsToMany
    {
        return $this->belongsToMany(
            StudentProfile::class,
            'student_skills',
            'skill_id',
            'student_profile_id'
        )
        ->withPivot('proficiency_level')
        ->withTimestamps();
    }
}
