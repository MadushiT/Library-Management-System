<?php

namespace App\Actions\BookLoan;

use App\Models\BookLoan;

class CreateBookLoanAction
{
    public function execute(array $data): BookLoan
    {
        return BookLoan::create($data);
    }
}
