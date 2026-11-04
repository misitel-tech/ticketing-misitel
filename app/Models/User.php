<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Available user roles in the system
     */
    public const ROLES = ['user', 'it', 'procurement', 'ga', 'hr', 'accounting'];

    protected $fillable = [
        'nik',
        'name',
        'email',
        'department',
        'division',
        'branch_id',
        'role',
        'password',
        'status_active',
        'must_change_password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status_active' => 'boolean',
            'must_change_password' => 'boolean',
        ];
    }

    // Relationships
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function ticketLogs(): HasMany
    {
        return $this->hasMany(TicketLog::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class, 'uploaded_by');
    }

    public function assetCodeRequests(): HasMany
    {
        return $this->hasMany(AssetCodeRequest::class, 'requested_by_id');
    }

    public function assetCodeRequestsAsRecipient(): HasMany
    {
        return $this->hasMany(AssetCodeRequest::class, 'recipient_id');
    }

    public function assetCodeRequestsApproved(): HasMany
    {
        return $this->hasMany(AssetCodeRequest::class, 'approved_by_id');
    }

    public function assetBastsAsRecipient(): HasMany
    {
        return $this->hasMany(AssetBast::class, 'recipient_id');
    }

    public function assetBastsIssuedBy(): HasMany
    {
        return $this->hasMany(AssetBast::class, 'issued_by_id');
    }

    // Role helpers
    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function isIt(): bool
    {
        return $this->role === 'it';
    }

    public function isProcurement(): bool
    {
        return $this->role === 'procurement';
    }

    public function isGa(): bool
    {
        return $this->role === 'ga';
    }

    public function isHr(): bool
    {
        return $this->role === 'hr';
    }

    public function isAccounting(): bool
    {
        return $this->role === 'accounting';
    }

    /**
     * Check if user has one of the specified roles
     */
    public function hasRole(string|array $roles): bool
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles);
        }
        
        return $this->role === $roles;
    }
}
