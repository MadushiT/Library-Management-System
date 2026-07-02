<?php

namespace App\Actions\Author;

use App\Models\Author;

class CreateAuthorAction
{
    public function execute(array $data): Author
    {
        return Author::create($data);
    }
}
