<?php

namespace App\Policies;

use App\Models\Buyer\Activity;
use App\Models\Buyer\Assignment;
use App\Models\Buyer\Lead;
use App\Models\Buyer\Submission;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class BuyerPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) $user->is_admin;
    }

    public function view(User $user, Model $record): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Model $record): bool
    {
        return $this->viewAny($user) && ! $record instanceof Activity && ! $record instanceof Assignment && ! $record instanceof Submission && ! ($record instanceof Lead && $record->member()->exists());
    }

    public function delete(User $user, Model $record): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
