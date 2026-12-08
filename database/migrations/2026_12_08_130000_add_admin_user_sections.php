<?php

use App\Models\User;
use App\Support\AdminAccess;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * What each admin user sees is ticked per user (System → Admin users → Edit): one permission
 * "section.<key>" per admin section, given to the user directly. Existing admin users (not the
 * Super Admin) get every section, so nobody loses access. Adds an "admin" role next to "staff"
 * (the role is a label; it gives no access by itself).
 */
return new class extends Migration
{
    public function up(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        AdminAccess::ensurePermissions();
        Role::findOrCreate('admin', 'web');
        $all = array_map([AdminAccess::class, 'permission'], array_keys(AdminAccess::SECTIONS));
        foreach (User::query()->with('roles', 'permissions')->get() as $user) {
            if ($user->roles->isNotEmpty() && ! $user->isSuperAdmin() && $user->permissions->isEmpty()) {
                $user->givePermissionTo($all);
            }
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Role::query()->where('name', 'admin')->where('guard_name', 'web')->whereDoesntHave('users')->delete();
        foreach (array_keys(AdminAccess::SECTIONS) as $key) {
            Permission::query()->where('name', AdminAccess::permission($key))->where('guard_name', 'web')->delete();
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
