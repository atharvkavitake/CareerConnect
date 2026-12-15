<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DriveRegistration extends Model
{
    protected $fillable = [
        'placement_drive_id',
        'student_profile_id',
        'status',
    ];

    public function drive(): BelongsTo
    {
        return $this->belongsTo(PlacementDrive::class, 'placement_drive_id');
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }
}
