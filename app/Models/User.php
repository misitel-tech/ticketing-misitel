<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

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
}
