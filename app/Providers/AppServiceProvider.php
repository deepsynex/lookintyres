<?php

namespace App\Providers;

use App\Feed\FeedRepository;
use App\Feed\SnapshotStore;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SnapshotStore::class);
        $this->app->singleton(FeedRepository::class);
    }

    public function boot(): void
    {
        /*
         * Standard columns on every business table (PLAN §4.1):
         * is_active, created_by/updated_by/deleted_by, timestamps, soft deletes.
         */
        Blueprint::macro('auditColumns', function () {
            /** @var Blueprint $this */
            $this->boolean('is_active')->default(true)->index();
            $this->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $this->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $this->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $this->timestamps();
            $this->softDeletes();
        });

        // Strong password policy (no 2FA in Phase 1, §11).
        Password::defaults(fn () => app()->isProduction()
            ? Password::min(10)->letters()->mixedCase()->numbers()->symbols()->uncompromised()
            : Password::min(8));

        // Super Admin bypasses every permission check.
        Gate::before(fn ($user) => method_exists($user, 'hasRole') && $user->hasRole('super_admin') ? true : null);
    }
}
