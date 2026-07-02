<?php

namespace App\Repositories;

use App\Models\BookLoan;

class BookLoanRepository extends BaseRepository
{
    public function __construct(BookLoan $model)
    {
        parent::__construct($model);
    }
}
