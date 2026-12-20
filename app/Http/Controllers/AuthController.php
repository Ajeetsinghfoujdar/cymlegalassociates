<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ConsentRecord;
use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\CommunicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showSignIn(Request $request): View
    {
        $portal = $request->query('portal', 'client');
        if (! in_array($portal, ['client', 'lawyer', 'admin'], true)) {
            $portal = 'client';
        }

        $meta = [
            'client' => ['title' => 'Client Login', 'subtitle' => 'Access your cases, daily updates, hearing dates, and authorized documents.'],
            'lawyer' => ['title' => 'Lawyer Login', 'subtitle' => 'Access your advocate profile, assigned cases, daily case updates, and hearings.'],
            'admin' => ['title' => 'Staff & Admin Login', 'subtitle' => 'Sign in to CYM Legal Associates CRM & Admin Dashboard.'],
        ][$portal];

        return view('auth.login', [
            'portalTitle' => $meta['title'],
            'portalSubtitle' => $meta['subtitle'],
            'portalType' => $portal,
        ]);
    }

    public function showSignUp(Request $request): View
    {
        $activeTab = $request->query('tab') === 'advocate' || $request->query('as') === 'advocate' || old('bar_council_enrollment_number') !== null
            ? 'advocate'
            : 'client';

        return view('auth.client-register', [
            'activeTab' => $activeTab,
            'professionalTitles' => AdvocateRegistrationController::PROFESSIONAL_TITLES,
            'practiceAreas' => config('cyd.advocate_practice_areas'),
            'collaborationTypes' => config('cyd.advocate_collaboration_types'),
        ]);
    }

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

    public function showClientRegister(Request $request): View
    {
        return $this->showSignUp($request);
    }

    public function registerClient(Request $request, CommunicationService $comms): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'whatsapp_number' => ['required', 'string', 'max:35'],
            'country' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'privacy_consent' => ['accepted'],
        ], [
            'privacy_consent.accepted' => 'Please accept the Terms & Conditions and Privacy Policy to sign up.',
        ]);

        [$user, $client] = DB::transaction(function () use ($request, $validated) {
            $user = User::create([
                'name' => trim($validated['full_name']),
                'email' => strtolower(trim($validated['email'])),
                'whatsapp_number' => trim($validated['whatsapp_number']),
                'preferred_language' => 'en',
                'password' => Hash::make($validated['password']),
                'is_active' => false,
                'email_verified_at' => now(),
            ]);

            $clientRoleId = Role::where('slug', 'client')->value('id');
            if ($clientRoleId) {
                $user->roles()->syncWithoutDetaching([$clientRoleId]);
            }

            $client = Client::updateOrCreate(
                ['email' => $user->email],
                [
                    'user_id' => $user->id,
                    'client_code' => 'CYM-CL-' . date('Y') . '-' . str_pad((string) (Client::max('id') + 1), 4, '0', STR_PAD_LEFT),
                    'full_name' => $user->name,
                    'date_of_birth' => $validated['date_of_birth'],
                    'whatsapp_number' => $user->whatsapp_number,
                    'country' => trim($validated['country']),
                    'state' => trim($validated['state']),
                    'city' => trim($validated['city']),
                    'category' => 'General',
                    'preferred_language' => 'en',
                    'privacy_consent' => true,
                    'whatsapp_consent' => true,
                    'approval_status' => 'pending',
                ]
            );

            ConsentRecord::create([
                'client_id' => $client->id,
                'email' => $client->email,
                'whatsapp_number' => $client->whatsapp_number,
                'consent_type' => 'privacy_policy',
                'granted' => true,
                'source' => 'client_signup',
                'ip_address' => $request->ip(),
                'granted_at' => now(),
            ]);

            return [$user, $client];
        });

        $renderedClient = $comms->renderTemplate('client_signup_pending', [
            'full_name' => $user->name,
            'client_code' => $client->client_code,
        ]);

        $comms->sendEmail(
            $user->email,
            $renderedClient['subject'],
            $renderedClient['email_body'],
            $user->name,
            'client_signup_pending',
            "client-signup-pending-{$client->id}",
            $client
        );

        $adminEmail = SiteSetting::firmEmail();
        $waDigits = preg_replace('/[^0-9]/', '', (string) $client->whatsapp_number);
        $adminBody = "A new client registration has been submitted on CYM Legal Associates and requires admin verification.\n\n"
            . "Client Code: {$client->client_code}\n"
            . "Full Name: {$client->full_name}\n"
            . "Date of Birth: " . ($client->date_of_birth?->format('d M Y') ?? 'Not provided') . "\n"
            . "Email: {$client->email}\n"
            . "WhatsApp / Mobile: {$client->whatsapp_number}\n"
            . "Location: {$client->city}, {$client->state} ({$client->country})\n"
            . ($waDigits ? "Client WhatsApp: https://wa.me/{$waDigits}\n" : '')
            . "Review Queue URL: " . route('admin.clients.index', ['scope' => 'pending']);

        $comms->sendEmail(
            $adminEmail,
            "New Client Sign-Up Pending Approval ({$client->client_code}) - {$client->full_name}",
            $adminBody,
            'CYM Legal Associates Admin',
            'admin_client_signup_alert',
            "client-signup-admin-{$client->id}",
            $client
        );

        AuditLogger::log('client_registered_pending', Client::class, $client->id, "Client self-registered (pending approval): {$client->client_code}");

        return redirect()->route('signin')
            ->with('status', "Registration submitted ({$client->client_code}). Your Client Portal account requires admin approval before you can sign in.");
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
            $approvalStatus = $user->client?->approval_status;
            Auth::logout();

            if ($approvalStatus === 'pending') {
                return back()->withErrors([
                    'email' => 'Your Client Portal registration is pending admin approval. You will be able to sign in once approved by CYM Legal Associates.',
                ])->onlyInput('email');
            }

            if ($approvalStatus === 'rejected') {
                return back()->withErrors([
                    'email' => 'Your Client Portal registration was declined. Please contact CYM Legal Associates for assistance.',
                ])->onlyInput('email');
            }

            return back()->withErrors(['email' => 'Your account is currently inactive. Please contact administration.'])->onlyInput('email');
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
