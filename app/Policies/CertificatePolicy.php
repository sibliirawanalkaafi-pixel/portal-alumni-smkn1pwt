<?php

namespace App\Policies;

use App\Models\Certificate;
use App\Models\User;

class CertificatePolicy
{
    public function viewDocument(User $user, Certificate $certificate): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $profile = $certificate->studentProfile;

        if ($user->isTeacher()) {
            return $user->teachesMajor($profile->major_id);
        }

        return $user->isStudent() && $profile->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isStudent() && $user->studentProfile !== null;
    }

    public function update(User $user, Certificate $certificate): bool
    {
        if (! $user->isStudent() || $certificate->is_locked) {
            return false;
        }

        return $certificate->studentProfile->user_id === $user->id;
    }

    public function toggleDisplay(User $user, Certificate $certificate): bool
    {
        return $user->isStudent()
            && $certificate->studentProfile->user_id === $user->id;
    }

    public function delete(User $user, Certificate $certificate): bool
    {
        if (! $user->isStudent() || $certificate->is_locked) {
            return false;
        }

        return $certificate->studentProfile->user_id === $user->id;
    }

    public function verify(User $user, Certificate $certificate): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isTeacher()) {
            return $user->teachesMajor($certificate->studentProfile->major_id);
        }

        return false;
    }
}
