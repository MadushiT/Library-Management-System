<?php

namespace App\Actions\Book;

use App\Models\Book;

class GetBookAction
{
    public function execute(string $id): Book
    {
        return Book::findOrFail($id);
    }
}
