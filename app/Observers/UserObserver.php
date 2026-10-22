<?php

namespace App\Observers;

use App\Models\User;
use App\Services\EmailNotificationService;

class UserObserver
{
    public function __construct(
        protected EmailNotificationService $emailService
    ) {}

    /**
     * Handle the User "saved" event (covers both created and updated)
     */
    public function saved(User $user): void
    {
        // Clear cache when user role or status changes
        if ($user->isDirty(['role', 'status_active'])) {
            $this->emailService->clearUserCache($user->role);
            
            // Also clear old role cache if role changed
            if ($user->isDirty('role')) {
                $original = $user->getOriginal('role');
                if ($original) {
                    $this->emailService->clearUserCache($original);
                }
            }
        }
    }

    /**
     * Handle the User "deleted" event
     */
    public function deleted(User $user): void
    {
        // Clear cache when user is deleted
        $this->emailService->clearUserCache($user->role);
    }
}
