<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Permission;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('database.type') !== 'sqlite' || file_exists(database_path('database.sqlite'))) {
            try {
                $settingsArr = \App\Models\Setting::all()->pluck('value', 'key')->toArray();
                \Illuminate\Support\Facades\View::share('settings', $settingsArr);

                // Define Permissions
                if (Schema::hasTable('permissions')) {
                    $permissions = Permission::all();
                    foreach ($permissions as $permission) {
                        Gate::define($permission->slug, function ($user) use ($permission) {
                            if ($user->role === 'superadmin') return true;
                            
                            return DB::table('permission_role')
                                ->where('permission_id', $permission->id)
                                ->where('role_name', $user->role)
                                ->exists();
                        });
                    }
                }
            } catch (\Exception $e) {
                // Handle case where table might not exist yet
            }
        }
    }
}
