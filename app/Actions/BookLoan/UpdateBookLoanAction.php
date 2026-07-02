<?php

namespace App\Actions\BookLoan;

use App\Models\BookLoan;

class UpdateBookLoanAction
{
    public function execute(string $id, array $data): BookLoan
    {
        $loan = BookLoan::findOrFail($id);
        $loan->update($data);

        return $loan;
    }
}
