<?php

namespace App\Actions\Author;

use App\Models\Author;

class ListAuthorsAction
{
    public function execute(): \Illuminate\Database\Eloquent\Collection
    {
        return Author::orderBy('author_name')->get();
    }
}
