<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Company extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'website',
        'industry',
        'company_size',
        'description',
        'address',
        'city',
        'state',
        'country',
        'pincode',
        'logo_path',
        'verification_status',
        'verification_remarks',
        'is_suspended',
    ];

    protected function casts(): array
    {
        return [
            'is_suspended' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(Job::class);
    }

    public function applications(): HasManyThrough
    {
        return $this->hasManyThrough(
            Application::class,
            Job::class,
            'company_id',
            'job_post_id'
        );
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }

    public function placementDrives(): BelongsToMany
    {
        return $this->belongsToMany(
            PlacementDrive::class,
            'placement_drive_companies',
            'company_id',
            'placement_drive_id'
        )->withPivot(['job_post_id', 'notes'])->withTimestamps();
    }

    public function isVerifiedAndActive(): bool
    {
        return $this->verification_status === 'approved' && ! $this->is_suspended;
    }
}
