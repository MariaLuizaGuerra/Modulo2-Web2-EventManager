<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    private function owns(User $user, Submission $submission): bool
    {
        return $user->isAdmin() || $user->id === $submission->user_id;
    }

    public function view(User $user, Submission $submission): bool
    {
        return $this->owns($user, $submission);
    }

    public function update(User $user, Submission $submission): bool
    {
        return $this->owns($user, $submission);
    }

    public function delete(User $user, Submission $submission): bool
    {
        return $this->owns($user, $submission);
    }

    public function restore(User $user, Submission $submission): bool
    {
        return $this->owns($user, $submission);
    }
}
