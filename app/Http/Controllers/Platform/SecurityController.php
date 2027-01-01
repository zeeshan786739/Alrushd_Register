<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Services\Platform\PlatformActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

/**
 * The platform owner's own password. School admins change theirs under /admin/account/security,
 * which platform admins can't open (they are sent back to /superadmin), so they get this page.
 */
class SecurityController extends Controller
{
    public function edit(): View
    {
        return view('platform.security.edit');
    }

    public function update(Request $request): RedirectResponse
    {
        $admin = $request->user('admin');

        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Rules\Password::defaults(), 'different:current_password'],
        ], [
            'password.different' => 'Choose a new password that is different from the current one.',
        ]);

        if (! Hash::check((string) $request->input('current_password'), (string) $admin->password)) {
            return back()->withErrors(['current_password' => 'Your current password is not correct.']);
        }

        // "Remember me" cookies made with the old password stop working; this session stays signed in.
        $admin->forceFill([
            'password' => Hash::make((string) $request->input('password')),
            'remember_token' => Str::random(60),
        ])->save();
        $request->session()->regenerate();

        PlatformActivityLogger::log('security.password_changed', 'Platform owner changed their password');

        return redirect()->route('platform.security.edit')->with('success', 'Your password has been changed.');
    }
}
