<?php

namespace App\Services;

use App\Repositories\BookLoanRepository;

class BookLoanService
{
    protected $bookLoanRepository;

    public function __construct(BookLoanRepository $bookLoanRepository)
    {
        $this->bookLoanRepository = $bookLoanRepository;
    }

    public function getAllBookLoans()
    {
        return $this->bookLoanRepository->all();
    }

    public function getBookLoanById($id)
    {
        return $this->bookLoanRepository->find($id);
    }

    public function createBookLoan(array $data)
    {
        return $this->bookLoanRepository->create($data);
    }

    public function updateBookLoan(array $data, $id)
    {
        return $this->bookLoanRepository->update($data, $id);
    }

    public function deleteBookLoan($id)
    {
        return $this->bookLoanRepository->delete($id);
    }
}
