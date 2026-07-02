<?php

namespace App\Actions\BookLoan;

use App\Models\BookLoan;

class DeleteBookLoanAction
{
    public function execute(string $id): void
    {
        BookLoan::findOrFail($id)->delete();
    }
}
