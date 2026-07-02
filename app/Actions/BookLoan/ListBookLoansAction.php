<?php

namespace App\Actions\BookLoan;

use App\Models\BookLoan;

class ListBookLoansAction
{
    public function execute(): \Illuminate\Database\Eloquent\Collection
    {
        return BookLoan::orderBy('borrowed_at')->get();
    }
}
