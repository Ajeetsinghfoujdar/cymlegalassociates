<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showClientLogin(): View
    {
        return view('auth.login', [
            'portalTitle' => 'Client Login',
            'portalSubtitle' => 'Access your cases, daily updates, hearing dates, and authorized documents.',
            'portalType' => 'client',
        ]);
    }

    public function showLawyerLogin(): View
    {
        return view('auth.login', [
            'portalTitle' => 'Lawyer Login',
            'portalSubtitle' => 'Access your advocate profile, assigned cases, daily case updates, and hearings.',
            'portalType' => 'lawyer',
        ]);
    }

    public function showAdminLogin(): View
    {
        return view('auth.login', [
            'portalTitle' => 'Staff & Admin Login',
            'portalSubtitle' => 'Sign in to CYM Legal Associates CRM & Admin Dashboard.',
            'portalType' => 'admin',
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            AuditLogger::logLogin(null, $credentials['email'], 'failed');
            return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
        }

        /** @var User $user */
        $user = Auth::user();
        if (! $user->is_active) {
            Auth::logout();
            return back()->withErrors(['email' => 'Your account is currently inactive. Please contact administration.']);
        }

        $request->session()->regenerate();
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        AuditLogger::logLogin($user->id, $user->email, 'success');

        return redirect()->intended(route($user->primaryDashboardRoute()));
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user) {
            AuditLogger::log('logout', User::class, $user->id, 'User logged out.');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
