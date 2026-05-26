<?php

namespace App\Policies;

use App\Models\Certificate;
use App\Models\User;

class CertificatePolicy
{
    public function create(User $user): bool
    {
        return true;
    }

    public function view(User $user, Certificate $certificate): bool
    {
        return $certificate->user_id === $user->id;
    }

    public function update(User $user, Certificate $certificate): bool
    {
        return $certificate->user_id === $user->id;
    }

    public function delete(User $user, Certificate $certificate): bool
    {
        return $certificate->user_id === $user->id;
    }
}
