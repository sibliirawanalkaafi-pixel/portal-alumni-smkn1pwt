<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PasswordResetRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function storePasswordResetRequest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string', 'max:150'],
            'requester_name' => ['required', 'string', 'max:120'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $identifier = trim($validated['identifier']);
        $matchedUser = preg_match('/^\d{10}$/', $identifier) === 1
            ? User::where('nisn', $identifier)->first()
            : User::where('email', $identifier)->first();

        PasswordResetRequest::create([
            'user_id' => $matchedUser?->id,
            'identifier' => $identifier,
            'requester_name' => trim($validated['requester_name']),
            'reason' => $validated['reason'] ? trim($validated['reason']) : null,
            'status' => 'pending',
        ]);

        return back()->with('status', 'Permintaan reset kata sandi telah dikirim ke Tata Usaha. Silakan hubungi TU atau wali kelas untuk mendapatkan kata sandi sementara.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'identifier' => ['required', 'string', 'max:191'],
            'password' => ['required', 'string'],
        ]);

        $identifier = trim($credentials['identifier']);
        $throttleKey = Str::lower($identifier).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'identifier' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        $isNisn = preg_match('/^\d{10}$/', $identifier) === 1;
        $user = $isNisn
            ? User::where('nisn', $identifier)->first()
            : User::where('email', $identifier)->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'identifier' => 'NISN/Email atau kata sandi tidak sesuai.',
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'identifier' => 'Akun Anda berstatus non-aktif. Hubungi Tata Usaha sekolah.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        AuditLog::record($user->id, 'auth.login', User::class, $user->id, [
            'via' => $isNisn ? 'nisn' : 'email',
        ]);

        if ($user->needsPersonalEmailBinding()) {
            return redirect()->route('portal.bind-email.show');
        }

        return match ($user->role) {
            UserRole::Admin => redirect()->intended(route('admin.dashboard')),
            UserRole::Teacher => redirect()->intended(route('teacher.dashboard')),
            UserRole::Student => redirect()->intended(route('portal.dashboard')),
        };
    }

    public function logout(Request $request): RedirectResponse
    {
        $userId = Auth::id();
        if ($userId) {
            AuditLog::record($userId, 'auth.logout', User::class, $userId);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
