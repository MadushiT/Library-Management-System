<?php

namespace App\Actions\Book;

use App\Models\Book;

class UpdateBookAction
{
    public function execute(string $id, array $data): Book
    {
        $book = Book::findOrFail($id);
        $book->update($data);

        return $book;
    }
}
