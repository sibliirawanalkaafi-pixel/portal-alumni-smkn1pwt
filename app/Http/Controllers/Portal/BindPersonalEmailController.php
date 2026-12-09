<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\StudentProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BindPersonalEmailController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if (! $user->needsPersonalEmailBinding()) {
            return redirect()->route('portal.dashboard');
        }

        return view('portal.bind-email', [
            'user' => $user,
            'profile' => $user->studentProfile,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'personal_email' => [
                'required',
                'string',
                'email:rfc',
                'max:191',
                Rule::unique('users', 'email')->ignore($user->id),
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $domain = strtolower((string) str($value)->after('@'));
                    if (str_ends_with($domain, '.sch.id')) {
                        $fail('Gunakan email pribadi aktif (misalnya Gmail/Yahoo/Outlook), bukan email domain sekolah (.sch.id).');
                    }
                },
            ],
        ]);

        $user->update([
            'email' => strtolower(trim($validated['personal_email'])),
            'email_verified_at' => now(),
        ]);

        /** @var StudentProfile $profile */
        $profile = $user->studentProfile()->firstOrFail();
        $profile->update([
            'personal_email_bound_at' => now(),
        ]);

        AuditLog::record($user->id, 'student.personal_email_bound', StudentProfile::class, $profile->id, [
            'email' => $user->email,
        ]);

        return redirect()->route('portal.dashboard')
            ->with('status', 'Email pribadi berhasil ditautkan. Anda kini dapat login dengan email tersebut kapan saja.');
    }
}
