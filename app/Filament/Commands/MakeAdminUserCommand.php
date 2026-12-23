<?php

namespace App\Filament\Commands;

use App\Models\User;
use Filament\Commands\MakeUserCommand;

class MakeAdminUserCommand extends MakeUserCommand
{
    protected $description = 'Create a Filament user with administrator access';

    protected function createUser(): User
    {
        $user = new User($this->getUserData());
        $user->is_admin = true;
        $user->saveOrFail();

        return $user;
    }
}
