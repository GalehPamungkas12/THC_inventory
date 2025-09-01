<?php

namespace App\Providers;

use App\Models\Fault;
use App\Policies\FaultPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Map model -> policy.
     *
     * Tambahkan mapping lain di sini kalau nanti kamu buat policy baru
     * untuk model lain (Item, Category, dll).
     */
    protected $policies = [
        Fault::class => FaultPolicy::class,
        // \App\Models\Item::class => \App\Policies\ItemPolicy::class,
        // \App\Models\Category::class => \App\Policies\CategoryPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        /**
         * Super Gate:
         * - Jika user role = admin / superadmin, bypass semua gate/policy (return true).
         * - Selain itu return null agar Laravel lanjut cek policy/ability spesifik.
         */
        Gate::before(function ($user, string $ability) {
            if (!$user) {
                return null;
            }

            $role = strtolower($user->role ?? '');
            return in_array($role, ['admin', 'superadmin']) ? true : null;
        });
    }
}
