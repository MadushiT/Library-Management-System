<?php

namespace App\Actions\Book;

use App\Models\Book;

class DeleteBookAction
{
    public function execute(string $id): void
    {
        Book::findOrFail($id)->delete();
    }
}
