<?php

namespace App\Policies;

use App\Models\Exam;
use App\Models\User;

class ExamPolicy
{
    public function view(User $user, Exam $exam): bool
    {
        return $user->id === $exam->user_id;
    }

    public function update(User $user, Exam $exam): bool
    {
        return $user->id === $exam->user_id;
    }

    public function export(User $user, Exam $exam): bool
    {
        return $user->id === $exam->user_id;
    }

    public function generate(User $user, Exam $exam): bool
    {
        return $user->id === $exam->user_id;
    }
}
