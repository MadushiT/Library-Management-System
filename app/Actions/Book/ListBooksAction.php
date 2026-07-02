<?php

namespace App\Actions\Book;

use App\Models\Book;

class ListBooksAction
{
    public function execute(): \Illuminate\Database\Eloquent\Collection
    {
        return Book::orderBy('title')->get();
    }
}
