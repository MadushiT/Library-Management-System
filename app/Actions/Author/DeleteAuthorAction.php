<?php

namespace App\Actions\Author;

use App\Models\Author;

class DeleteAuthorAction
{
    public function execute(string $id): void
    {
        Author::findOrFail($id)->delete();
    }
}
