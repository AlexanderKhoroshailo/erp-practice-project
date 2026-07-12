<?php

namespace App\Providers;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        if (! $this->areRequiredTablesAvailable()) {
            return;
        }

        try {
            $permissions = Permission::select('id', 'name')->with('roles')->get();

            foreach ($permissions as $permission) {
                Gate::define($permission->name, function (User $user) use ($permission) {
                    return $permission->roles->intersect($user->roles)->isNotEmpty() || $user->isAdmin();
                });
            }
        } catch (\Exception $e) {
            \Log::warning('Error loading permissions in AuthServiceProvider: '.$e->getMessage());
        }
    }

    /**
     * Checks if the required tables are available
     */
    private function areRequiredTablesAvailable(): bool
    {
        try {
            return Schema::hasTable('permissions') &&
                Schema::hasTable('roles') &&
                Schema::hasTable('role_permissions');
        } catch (\Exception $e) {
            return false;
        }
    }
}
