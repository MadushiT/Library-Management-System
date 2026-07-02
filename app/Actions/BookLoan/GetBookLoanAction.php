<?php

namespace App\Actions\BookLoan;

use App\Models\BookLoan;

class GetBookLoanAction
{
    public function execute(string $id): BookLoan
    {
        return BookLoan::findOrFail($id);
    }
}
