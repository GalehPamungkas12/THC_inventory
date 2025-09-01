<?php

namespace App\Policies;

use App\Models\Fault;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class FaultPolicy
{
    use HandlesAuthorization;

    /**
     * Admin & Superadmin bypass semua aturan
     */
    public function before(User $user, $ability)
    {
        if (in_array($user->role, ['admin', 'superadmin'])) {
            return true;
        }
    }

    /**
     * User lain hanya bisa melihat daftar fault
     */
    public function viewAny(User $user)
    {
        return false;
    }

    /**
     * User lain hanya bisa melihat detail fault
     */
    public function view(User $user, Fault $fault)
    {
        return false;
    }

    /**
     * Hanya admin & superadmin (sudah di-handle by before)
     */
    public function create(User $user)
    {
        return false;
    }

    public function update(User $user, Fault $fault)
    {
        return false;
    }

    public function delete(User $user, Fault $fault)
    {
        return false;
    }

    public function restore(User $user, Fault $fault)
    {
        return false;
    }

    public function forceDelete(User $user, Fault $fault)
    {
        return false;
    }
}
