<?php

namespace App\Policies;

use App\Models\AssetCodeRequest;
use App\Models\User;

class AssetCodeRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'it';
    }

    public function view(User $user, AssetCodeRequest $request): bool
    {
        // IT can view their own requests, GA can view all
        if ($user->role === 'ga') {
            return true;
        }
        return $user->id === $request->requested_by_id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'it';
    }

    public function update(User $user, AssetCodeRequest $request): bool
    {
        // IT can update their pending requests only
        return $user->role === 'it' && $user->id === $request->requested_by_id && $request->status === 'pending';
    }

    public function delete(User $user, AssetCodeRequest $request): bool
    {
        // IT can delete their pending requests only
        return $user->role === 'it' && $user->id === $request->requested_by_id && $request->status === 'pending';
    }

    public function approvePending(User $user): bool
    {
        return $user->role === 'ga';
    }

    public function generateCode(User $user, AssetCodeRequest $request): bool
    {
        return $user->role === 'ga' && $request->status === 'pending' && is_null($request->code_ga);
    }

    public function cancel(User $user, AssetCodeRequest $request): bool
    {
        // IT can cancel their pending requests, GA can cancel anything except completed
        if ($user->role === 'it') {
            return $user->id === $request->requested_by_id && $request->status !== 'completed';
        }
        
        return $user->role === 'ga' && $request->status !== 'completed';
    }
}
