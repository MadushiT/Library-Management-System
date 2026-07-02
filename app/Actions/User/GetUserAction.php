<?php

namespace App\Actions\User;

use App\Models\User;

class GetUserAction
{
    public function execute(string $id): User
    {
        return User::findOrFail($id);
    }
}
