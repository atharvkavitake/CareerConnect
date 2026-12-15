<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    protected $fillable = [
        'created_by',
        'placement_drive_id',
        'title',
        'message',
        'audience',
        'target_departments',
        'is_pinned',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'target_departments' => 'array',
            'is_pinned' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function drive(): BelongsTo
    {
        return $this->belongsTo(PlacementDrive::class, 'placement_drive_id');
    }
}
