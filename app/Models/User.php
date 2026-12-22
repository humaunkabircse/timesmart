<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'status',
        'dob',
        'profession',
        'address',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'dob' => 'date',
        ];
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is student
     */
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    /**
     * Check if user is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot('status', 'enrolled_at', 'completed_at', 'purchased_items')
            ->withTimestamps();
    }

    /**
     * Get all batches the user is enrolled in
     */
    public function batches(): BelongsToMany
    {
        return $this->belongsToMany(Batch::class, 'enrollments')
            ->withPivot('admission_status', 'payment_status', 'status', 'enrolled_at')
            ->withTimestamps();
    }

    /**
     * Get active batches (where admission_status is active)
     */
    public function activeBatches(): BelongsToMany
    {
        return $this->batches()->wherePivot('admission_status', 'active');
    }

    /**
     * Default batch for session context when the student has active admissions.
     * Matches batch-switcher ordering (newest batch first).
     */
    public function defaultActiveBatch(): ?Batch
    {
        return $this->activeBatches()
            ->orderByDesc((new Batch)->getTable().'.created_at')
            ->first();
    }

    /**
     * Get enrollments for a specific batch
     */
    public function enrollmentsForBatch(int $batchId): HasMany
    {
        return $this->enrollments()->where('batch_id', $batchId);
    }

    /**
     * Check if user has active admission in a batch
     */
    public function hasActiveAdmissionInBatch(int $batchId): bool
    {
        return $this->enrollments()
            ->where('batch_id', $batchId)
            ->where('admission_status', 'active')
            ->exists();
    }
}
