<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Contracts\Auth\Authenticatable;

class JobListing extends Model
{
    /** @use HasFactory<\Database\Factories\JobListingFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'location',
        'experience_level',
        'salary',
        'category',
    ];

    public static array $experienceLevels = [
        'entry_level',
        'mid_level',
        'senior_level',
    ];
    public static array $category = [
        'IT',
        'Finance',
        'Marketing',
        'Sales',
        'Engineering',
        'HR',
    ];


    public function employer(): BelongsTo
    {
        return $this->belongsTo(Employer::class);
    }


    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class, 'job_listing_id');
    }

    public function hasUserApplied(Authenticatable|User|int $user): bool
    {
        $userId = is_int($user)
            ? $user
            : (method_exists($user, 'getAuthIdentifier') ? (int) $user->getAuthIdentifier() : (int) $user->id);

        return $this->jobApplications()
            ->where('user_id', $userId)
            ->exists();
    }


}