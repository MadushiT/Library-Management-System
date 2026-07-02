<?php

namespace App\Actions\User;

use App\Models\User;

class ListUsersAction
{
    public function execute(): \Illuminate\Database\Eloquent\Collection
    {
        return User::orderBy('name')->get();
    }
}
