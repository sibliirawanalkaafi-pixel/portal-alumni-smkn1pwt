<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LifecycleStatus;
use App\Enums\ProfileVisibility;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Major;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with(['studentProfile.major', 'assignedMajors'])
            ->latest('id');

        if ($roleValue = $request->string('role')->trim()->value()) {
            $role = UserRole::tryFrom($roleValue);
            if ($role) {
                $query->where('role', $role->value);
            }
        }

        if ($search = $request->string('q')->trim()->value()) {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        return view('admin.users.index', [
            'users' => $query->paginate(20)->withQueryString(),
            'majors' => Major::orderBy('name')->get(),
            'roles' => UserRole::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $base = $request->validate([
            'role' => ['required', Rule::in([UserRole::Student->value, UserRole::Teacher->value])],
        ]);

        $role = UserRole::from($base['role']);

        if ($role === UserRole::Student) {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:120'],
                'nisn' => ['required', 'digits:10', 'unique:users,nisn'],
                'email' => ['nullable', 'email', 'max:150', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8'],
                'major_id' => ['required', 'integer', 'exists:majors,id'],
                'cohort_year' => ['required', 'integer', 'min:2000', 'max:2100'],
                'current_grade' => ['required', Rule::in(['XI', 'XII', 'ALUMNI'])],
                'birth_date' => ['nullable', 'date'],
            ]);

            $major = Major::findOrFail($validated['major_id']);

            $user = DB::transaction(function () use ($validated, $major): User {
                $user = User::create([
                    'name' => $validated['name'],
                    'nisn' => $validated['nisn'],
                    'email' => $validated['email'] ?? null,
                    'password' => Hash::make($validated['password']),
                    'role' => UserRole::Student,
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]);

                $isAlumni = $validated['current_grade'] === 'ALUMNI';

                StudentProfile::create([
                    'user_id' => $user->id,
                    'major_id' => $major->id,
                    'cohort_year' => (int) $validated['cohort_year'],
                    'current_grade' => $validated['current_grade'],
                    'lifecycle_status' => $isAlumni ? LifecycleStatus::Graduated : LifecycleStatus::Active,
                    'public_slug' => StudentProfile::generateUniqueSlug($user->name, $major->slug, (int) $validated['cohort_year']),
                    'visibility' => ProfileVisibility::Private,
                    'consent_by_guardian' => false,
                    'seo_indexable' => false,
                    'birth_date' => $validated['birth_date'] ?? null,
                    'personal_email_bound_at' => ! empty($validated['email']) ? now() : null,
                ]);

                return $user;
            });

            AuditLog::record($request->user()->id, 'admin.user_created', User::class, $user->id, [
                'role' => UserRole::Student->value,
                'major_id' => $major->id,
            ]);

            return redirect()->route('admin.users.index')
                ->with('status', "Akun siswa '{$user->name}' beserta profilnya berhasil dibuat.");
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'major_ids' => ['required', 'array', 'min:1'],
            'major_ids.*' => ['integer', 'exists:majors,id'],
        ]);

        $user = DB::transaction(function () use ($validated): User {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => UserRole::Teacher,
                'email_verified_at' => now(),
                'is_active' => true,
            ]);

            $user->assignedMajors()->sync($validated['major_ids']);

            return $user;
        });

        AuditLog::record($request->user()->id, 'admin.user_created', User::class, $user->id, [
            'role' => UserRole::Teacher->value,
            'major_ids' => $validated['major_ids'],
        ]);

        return redirect()->route('admin.users.index')
            ->with('status', "Akun guru '{$user->name}' berhasil dibuat.");
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors([
                'user' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.',
            ]);
        }

        $user->is_active = ! $user->is_active;
        $user->save();

        AuditLog::record($request->user()->id, 'admin.user_toggled_active', User::class, $user->id, [
            'is_active' => $user->is_active,
        ]);

        $label = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.users.index')
            ->with('status', "Akun '{$user->name}' berhasil {$label}.");
    }
}
