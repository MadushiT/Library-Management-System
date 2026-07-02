<?php

namespace App\Livewire;

use App\Models\BookLoan;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class BorrowingBooks extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatus = 'all';

    protected $queryString = [
        'search' => ['except' => ''],
        'filterStatus' => ['except' => 'all'],
    ];

    public function mount(): void
    {
        abort_unless(auth()->user()?->hasRole('user'), 403);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function setFilterStatus(string $status): void
    {
        $this->filterStatus = $status;
        $this->resetPage();
    }

    public function render()
    {
        $userId = auth()->id();

        $loansQuery = BookLoan::with('book')
            ->where('user_id', $userId);

        if ($this->search) {
            $loansQuery->whereHas('book', function ($query) {
                $query->where('title', 'like', "%{$this->search}%")
                    ->orWhere('auther_name', 'like', "%{$this->search}%");
            });
        }

        if ($this->filterStatus === 'active') {
            $loansQuery->whereNull('returned_at');
        } elseif ($this->filterStatus === 'overdue') {
            $loansQuery->whereNull('returned_at')->where('due_date', '<', Carbon::today());
        } elseif ($this->filterStatus === 'returned') {
            $loansQuery->whereNotNull('returned_at');
        }

        $loans = $loansQuery
            ->orderByRaw('returned_at is null desc')
            ->orderBy('due_date')
            ->paginate(10);

        $totalBorrowedCount = BookLoan::where('user_id', $userId)->count();
        $activeLoansCount = BookLoan::where('user_id', $userId)->whereNull('returned_at')->count();
        $overdueLoansCount = BookLoan::where('user_id', $userId)
            ->whereNull('returned_at')
            ->where('due_date', '<', Carbon::today())
            ->count();
        $returnedLoansCount = BookLoan::where('user_id', $userId)->whereNotNull('returned_at')->count();

        return view('livewire.borrowing-books', compact(
            'loans',
            'totalBorrowedCount',
            'activeLoansCount',
            'overdueLoansCount',
            'returnedLoansCount'
        ));
    }
}
