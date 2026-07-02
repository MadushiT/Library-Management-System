<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\BookLoan;
use Carbon\Carbon;

class OverdueBooksTable extends Component
{
    public function render()
    {
        $overdueLoans = BookLoan::with(['user', 'book'])
            ->where('due_date', '<', Carbon::today())
            ->whereNull('returned_at')
            ->orderBy('due_date', 'asc')
            ->take(5)
            ->get();

        return view('livewire.overdue-books-table', [
            'overdueLoans' => $overdueLoans,
        ]);
    }
}
