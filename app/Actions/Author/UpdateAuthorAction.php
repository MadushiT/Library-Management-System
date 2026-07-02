<?php

namespace App\Actions\Author;

use App\Models\Author;

class UpdateAuthorAction
{
    public function execute(string $id, array $data): Author
    {
        $author = Author::findOrFail($id);
        $author->update($data);

        return $author;
    }
}
