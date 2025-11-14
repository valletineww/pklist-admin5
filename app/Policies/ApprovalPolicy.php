<?php

namespace App\Policies;

use App\Models\Approval;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ApprovalPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin-prodi', 'pl', 'dosen']);
    }

    public function view(User $user, Approval $approval): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin-prodi']) || 
               $approval->approver_user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin-prodi']);
    }

    public function update(User $user, Approval $approval): bool
    {
        // Hanya super-admin, admin-prodi, atau approver yang bersangkutan bisa update
        return $user->hasAnyRole(['super-admin', 'admin-prodi']) || 
               $approval->approver_user_id === $user->id;
    }

    public function delete(User $user, Approval $approval): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin-prodi']);
    }

    public function approve(User $user, Approval $approval): bool
    {
        // Hanya approver yang bersangkutan bisa approve
        return $approval->approver_user_id === $user->id && 
               $user->hasAnyRole(['pl', 'dosen']);
    }
}