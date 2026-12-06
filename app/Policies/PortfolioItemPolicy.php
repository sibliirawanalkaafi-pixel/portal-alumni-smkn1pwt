<?php

namespace App\Policies;

use App\Models\PortfolioItem;
use App\Models\User;

class PortfolioItemPolicy
{
    public function view(User $user, PortfolioItem $portfolioItem): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $profile = $portfolioItem->studentProfile;

        if ($user->isTeacher()) {
            return $user->teachesMajor($profile->major_id);
        }

        return $user->isStudent() && $profile->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isStudent() && $user->studentProfile !== null;
    }

    public function update(User $user, PortfolioItem $portfolioItem): bool
    {
        if (! $user->isStudent()) {
            return false;
        }

        if ($portfolioItem->is_locked) {
            return false;
        }

        return $portfolioItem->studentProfile->user_id === $user->id;
    }

    public function toggleVisibility(User $user, PortfolioItem $portfolioItem): bool
    {
        return $user->isStudent()
            && $portfolioItem->studentProfile->user_id === $user->id;
    }

    public function delete(User $user, PortfolioItem $portfolioItem): bool
    {
        if (! $user->isStudent() || $portfolioItem->is_locked) {
            return false;
        }

        return $portfolioItem->studentProfile->user_id === $user->id;
    }

    public function review(User $user, PortfolioItem $portfolioItem): bool
    {
        if (! $user->isTeacher()) {
            return false;
        }

        return $user->teachesMajor($portfolioItem->studentProfile->major_id);
    }
}
