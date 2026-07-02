<?php

namespace App\Actions\User;

use App\Models\User;

class DeleteUserAction
{
    public function execute(string $id): void
    {
        User::findOrFail($id)->delete();
    }
}
