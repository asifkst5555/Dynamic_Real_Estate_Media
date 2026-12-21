<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use App\Services\DemoAccountProvisioner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Throwable;

class AuthOtpController extends Controller
{
    public function showLogin(DemoAccountProvisioner $demoAccountProvisioner): View
    {
        $demoAccountProvisioner->ensure();

        return view('login');
    }

    public function login(Request $request, DemoAccountProvisioner $demoAccountProvisioner): RedirectResponse
    {
        $demoAccountProvisioner->ensure();

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $email = Str::lower(trim($validated['email']));
        $remember = (bool) ($validated['remember'] ?? false);

        try {
            if (Auth::attempt(['email' => $email, 'password' => $validated['password']], $remember)) {
                $request->session()->regenerate();
                $user = Auth::user();

                if ($user === null) {
                    return back()
                        ->withErrors(['email' => 'Invalid email or password.'])
                        ->withInput($request->only('email'));
                }

                if ($this->hasBlockedPortalAccess($user)) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return back()
                        ->withErrors(['email' => 'Your client portal account has been blocked. Please contact support.'])
                        ->withInput($request->only('email'));
                }

                return redirect()->route($demoAccountProvisioner->targetRouteForRole($user->role));
            }

            if (User::query()->doesntExist()) {
                $demoAccountProvisioner->ensure();

                if (User::query()->doesntExist()) {
                    return redirect()
                        ->route('signup')
                        ->with('status', 'No user account exists yet. Create your first account to continue.');
                }
            }
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withErrors(['email' => 'Login is temporarily unavailable. Please try again in a moment.'])
                ->withInput($request->only('email'));
        }

        return back()
            ->withErrors(['email' => 'Invalid email or password.'])
            ->withInput($request->only('email'));
    }

    public function demoLogin(Request $request, DemoAccountProvisioner $demoAccountProvisioner): RedirectResponse
    {
        if (!config('demo.enabled')) {
            abort(403, 'Demo mode is disabled.');
        }

        $allowedRoles = collect((array) config('demo.accounts', []))
            ->pluck('role')
            ->filter()
            ->map(static fn ($role): string => strtolower(trim((string) $role)))
            ->values()
            ->all();

        $validated = $request->validate([
            'role' => ['required', 'string', 'in:' . implode(',', $allowedRoles)],
        ]);

        $role = strtolower(trim((string) $validated['role']));
        $user = $demoAccountProvisioner->ensureRoleAccount($role);

        if (!$user instanceof User) {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Selected demo role is not available right now.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        if ($this->hasBlockedPortalAccess($user)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Your client portal account has been blocked. Please contact support.']);
        }

        return redirect()->route($demoAccountProvisioner->targetRouteForRole($user->role));
    }

    public function showRegister(): View
    {
        return view('register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30', 'unique:users,phone'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)->mixedCase()->letters()->numbers()->symbols()->uncompromised(),
            ],
        ]);

        $phone = null;
        if (!empty($validated['phone'])) {
            $phone = $this->normalizePhone($validated['phone']);
            if ($phone === null) {
                return back()->withErrors(['phone' => 'Please enter a valid phone number.'])->withInput();
            }
        }

        $email = Str::lower(trim((string) $validated['email']));
        $name = trim((string) $validated['name']);

        DB::transaction(function () use ($validated, $phone, $email, $name): void {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'role' => 'client',
                'password' => $validated['password'],
            ]);

            Client::create([
                'user_id' => $user->id,
                'created_by' => null,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'company' => blank($validated['company'] ?? null) ? null : trim((string) $validated['company']),
                'address' => blank($validated['address'] ?? null) ? null : trim((string) $validated['address']),
                'status' => 'pending',
                'notes' => 'Client self-registered from the portal on ' . now()->format('Y-m-d H:i:s'),
            ]);
        });

        return redirect()
            ->route('login')
            ->with('status', 'Client account created successfully. You can sign in now, and admin can review your registration from the dashboard.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function hasBlockedPortalAccess(User $user): bool
    {
        $client = $this->resolvePortalClient($user);

        return $client !== null && strtolower(trim((string) $client->status)) === 'blocked';
    }

    private function resolvePortalClient(User $user): ?Client
    {
        return Client::query()
            ->where(function ($query) use ($user): void {
                $query->where('user_id', $user->id)
                    ->orWhere('email', $user->email);

                if (!blank($user->phone)) {
                    $query->orWhere('phone', $user->phone);
                }
            })
            ->latest('id')
            ->first();
    }

    private function normalizePhone(string $phone): ?string
    {
        $candidate = preg_replace('/[^\d+]/', '', $phone) ?? '';
        if ($candidate === '') {
            return null;
        }

        if (!str_starts_with($candidate, '+')) {
            $candidate = '+' . ltrim($candidate, '+');
        }

        $digits = preg_replace('/\D/', '', $candidate) ?? '';
        if (strlen($digits) < 8 || strlen($digits) > 15) {
            return null;
        }

        return '+' . $digits;
    }
}
