<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PasswordResetRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminPasswordResetController extends Controller
{
    public function index(): View
    {
        $requests = PasswordResetRequest::with(['user', 'resolver'])
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(20);

        return view('admin.password-resets.index', [
            'requests' => $requests,
            'pendingCount' => PasswordResetRequest::where('status', 'pending')->count(),
        ]);
    }

    public function resolve(Request $request, PasswordResetRequest $resetRequest): RedirectResponse
    {
        $validated = $request->validate([
            'new_password' => ['nullable', 'string', 'min:8', 'max:64'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $targetUser = $resetRequest->user;
        if (! $targetUser) {
            $identifier = trim($resetRequest->identifier);
            $targetUser = User::where('nisn', $identifier)
                ->orWhere('email', $identifier)
                ->first();
        }

        if (! $targetUser) {
            return back()->withErrors([
                'identifier' => "Akun dengan NISN/Email \"{$resetRequest->identifier}\" tidak ditemukan di database.",
            ]);
        }

        $plainPassword = ! empty($validated['new_password'])
            ? $validated['new_password']
            : 'Smkn1#'.Str::upper(Str::random(4)).rand(10, 99);

        $targetUser->update([
            'password' => Hash::make($plainPassword),
        ]);

        $resetRequest->update([
            'user_id' => $targetUser->id,
            'status' => 'resolved',
            'resolved_by' => $request->user()->id,
            'resolved_at' => now(),
            'admin_note' => $validated['admin_note'] ?: 'Kata sandi direset oleh Tata Usaha.',
        ]);

        AuditLog::record($request->user()->id, 'password_reset.resolved', User::class, $targetUser->id, [
            'request_id' => $resetRequest->id,
            'target_identifier' => $targetUser->nisn ?? $targetUser->email,
        ]);

        return back()
            ->with('status', "Kata sandi untuk {$targetUser->name} berhasil direset.")
            ->with('temp_password_info', [
                'name' => $targetUser->name,
                'identifier' => $targetUser->nisn ?: $targetUser->email,
                'password' => $plainPassword,
            ]);
    }

    public function reject(Request $request, PasswordResetRequest $resetRequest): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $resetRequest->update([
            'status' => 'rejected',
            'resolved_by' => $request->user()->id,
            'resolved_at' => now(),
            'admin_note' => $validated['admin_note'] ?: 'Permintaan ditolak oleh Tata Usaha.',
        ]);

        AuditLog::record($request->user()->id, 'password_reset.rejected', PasswordResetRequest::class, $resetRequest->id, [
            'identifier' => $resetRequest->identifier,
        ]);

        return back()->with('status', 'Permintaan reset kata sandi ditandai ditolak.');
    }
}
