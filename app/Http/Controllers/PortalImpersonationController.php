<?php

namespace App\Http\Controllers;

use App\Models\CompanyUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

/**
 * Admin "Login as" (PLAN §8.4): the admin sees the portal exactly as the customer does.
 * The banner reads "Viewing as …"; each use is recorded in the activity log (by CompanyActions).
 */
class PortalImpersonationController extends Controller
{
    public function start(Request $request, CompanyUser $user): RedirectResponse
    {
        abort_unless(Auth::guard('web')->check() && (string) Auth::guard('web')->id() === (string) $request->query('admin'), 403);
        abort_unless($user->is_active && $user->company?->is_active, 403, 'This user or company is inactive.');
        // single use
        abort_unless(Cache::add('impersonate:'.sha1((string) $request->query('signature')), 1, 120), 403, 'This link was already used.');

        Auth::guard('company')->login($user);
        $request->session()->put('impersonated_by', (int) $request->query('admin'));
        $request->session()->put('impersonated_return', url('/admin/companies/'.$user->company_id));

        return redirect('/dashboard');
    }

    public function stop(Request $request): RedirectResponse
    {
        $return = $request->session()->pull('impersonated_return', url('/admin'));
        $request->session()->forget('impersonated_by');
        Auth::guard('company')->logout();

        return redirect($return);
    }
}
