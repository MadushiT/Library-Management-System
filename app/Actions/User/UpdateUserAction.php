<?php

namespace App\Actions\User;

use App\Models\User;

class UpdateUserAction
{
    public function execute(string $id, array $data): User
    {
        $user = User::findOrFail($id);
        $user->update($data);

        return $user;
    }
}
