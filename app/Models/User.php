<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'branch_id',
        'is_active',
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
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isKasir(): bool
    {
        return $this->role === 'kasir';
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Effective branch ID for the current session (supports rolling cashiers).
     */
    public function effectiveBranchId(): ?int
    {
        if ($this->isKasir()) {
            $sessionBranchId = session('active_branch_id');
            if ($sessionBranchId) {
                return (int) $sessionBranchId;
            }
        }

        return $this->branch_id ? (int) $this->branch_id : null;
    }

    /**
     * Effective branch model for the current session.
     */
    public function effectiveBranch(): ?Branch
    {
        $branchId = $this->effectiveBranchId();
        if (! $branchId) {
            return null;
        }

        return $branchId === (int) $this->branch_id
            ? $this->branch
            : Branch::find($branchId);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'created_by');
    }

    public function importLogs(): HasMany
    {
        return $this->hasMany(ImportLog::class, 'created_by');
    }
}
