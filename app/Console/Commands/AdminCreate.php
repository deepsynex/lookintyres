<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

/**
 * Create (or reset) a Super Admin with a password YOU choose. No default credentials exist in
 * the code, seeders or docs. Interactive by default; --email/--name/--password for automation
 * (prefer the prompt so the password doesn't end up in shell history).
 */
#[Signature('admin:create {--email= : Admin email} {--name= : Display name} {--password= : Password (avoid: ends up in shell history)} {--staff : Create a Staff user instead of a Super Admin}')]
#[Description('Create or reset a Klever admin user (Super Admin by default) with your own password')]
class AdminCreate extends Command
{
    public function handle(): int
    {
        $email = $this->option('email') ?: text('Email', required: true, validate: fn ($v) => filter_var($v, FILTER_VALIDATE_EMAIL) ? null : 'Enter a valid email.');
        $existing = User::withTrashed()->where('email', $email)->first();
        $name = $this->option('name') ?: ($existing?->name ?? text('Name', required: true));
        $plain = $this->option('password') ?: password('Password (min. 10, upper/lower case, number, symbol)', required: true);

        $v = Validator::make(['email' => $email, 'password' => $plain], [
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', Password::min(10)->letters()->mixedCase()->numbers()->symbols()],
        ]);
        if ($v->fails()) {
            foreach ($v->errors()->all() as $e) {
                $this->error($e);
            }

            return self::FAILURE;
        }
        if ($email === User::SYSTEM_EMAIL) {
            $this->error('That address is reserved for the System user.');

            return self::FAILURE;
        }

        $role = $this->option('staff') ? 'staff' : 'super_admin';
        Role::findOrCreate($role, 'web');

        $user = $existing ?? new User(['email' => $email]);
        if ($user->trashed()) {
            $user->restore();
        }
        $user->fill(['name' => $name, 'password' => $plain, 'is_active' => true])->save();
        $user->syncRoles([$role]);

        $this->info(($existing ? 'Updated' : 'Created')." {$role} {$email}. Log in at ".url('/login'));

        return self::SUCCESS;
    }
}
