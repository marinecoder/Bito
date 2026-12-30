<?php

namespace App\Http\Controllers\User;

use App\Actions\Jetstream\DeleteUser;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Actions\GenerateNewRecoveryCodes;

class SecurityController extends Controller
{
    /**
     * Enable two-factor authentication for the current user.
     */
    public function enableTwoFactor(Request $request, EnableTwoFactorAuthentication $enable)
    {
        $user = $request->user();

        if (is_null($user->two_factor_secret)) {
            $enable($user);
        }

        return redirect()->back()->with(
            'success',
            'Two-factor authentication has been enabled. Scan the QR code with your authenticator app and keep your recovery codes safe.'
        );
    }

    /**
     * Disable two-factor authentication for the current user.
     */
    public function disableTwoFactor(Request $request, DisableTwoFactorAuthentication $disable)
    {
        $disable($request->user());

        return redirect()->back()->with('success', 'Two-factor authentication has been disabled.');
    }

    /**
     * Generate a fresh set of recovery codes.
     */
    public function regenerateRecoveryCodes(Request $request, GenerateNewRecoveryCodes $generate)
    {
        $user = $request->user();

        if (is_null($user->two_factor_secret)) {
            return redirect()->back()->with('message', 'Enable two-factor authentication first.');
        }

        $generate($user);

        return redirect()->back()->with('success', 'Recovery codes regenerated. Store the new codes in a safe place.');
    }

    /**
     * Permanently delete the current user's account after password confirmation.
     */
    public function deleteAccount(Request $request, DeleteUser $deleteUser)
    {
        $request->validate([
            'password' => 'required|string',
            'confirm_delete' => 'accepted',
        ]);

        $user = $request->user();

        if (!Hash::check($request->password, $user->password)) {
            return redirect()->back()->with('message', 'The password you entered is incorrect.');
        }

        Auth::logout();
        $deleteUser->delete($user);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Your account has been deleted.');
    }
}
