<?php

namespace App\Livewire;

use App\Models\BookLoan;
use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;
use Flux;

class CollectBook extends Component
{
    use AuthorizesRequests, WithPagination;

    // =========================================================================
    // SECTOR: PROPERTIES & STATE MANAGEMENT
    // =========================================================================

    // Search and filter parameters
    public string $search = '';
    public string $filterStatus = 'active'; // Options: active, overdue, returned, all
    public string $sortBy = 'due_date'; // Options: due_date, borrowed_at, returned_at

    // Modal state for return confirmation
    public bool $showConfirmModal = false;
    public ?string $selectedLoanId = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'filterStatus' => ['except' => 'active'],
        'sortBy' => ['except' => 'due_date'],
    ];

    // =========================================================================
    // SECTOR: LIFECYCLE HANDLERS
    // =========================================================================

    /**
     * Reset pagination when search query updates.
     */
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Reset pagination when filter updates.
     */
    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    /**
     * Reset pagination when sorting updates.
     */
    public function updatingSortBy(): void
    {
        $this->resetPage();
    }

    // =========================================================================
    // SECTOR: ACTIONS & FILTERS
    // =========================================================================

    /**
     * Update the sort column.
     */
    public function setSortBy(string $column): void
    {
        $this->sortBy = $column;
        $this->resetPage();
    }

    /**
     * Update the status filter.
     */
    public function setFilterStatus(string $status): void
    {
        $this->filterStatus = $status;
        $this->resetPage();
    }

    /**
     * Show confirmation modal for book return collection.
     */
    public function confirmReturn(string $loanId): void
    {
        $this->authorize('edit book loans');

        $this->selectedLoanId = $loanId;
        $this->showConfirmModal = true;
    }

    /**
     * Cancel book return process and close modal.
     */
    public function cancelReturn(): void
    {
        $this->selectedLoanId = null;
        $this->showConfirmModal = false;
    }

    /**
     * Confirm return, update database loan record, increment inventory stock, and show toast alert.
     */
    public function processReturn(): void
    {
        $this->authorize('edit book loans');

        if (!$this->selectedLoanId) {
            return;
        }

        $loan = BookLoan::with(['book', 'user'])->find($this->selectedLoanId);

        if ($loan && !$loan->returned_at) {
            // Update returned_at time
            $loan->update([
                'returned_at' => Carbon::now(),
            ]);

            // Increment the book quantity in library inventory
            if ($loan->book) {
                $loan->book->increment('quantity');
            }

            // Fire success toast message via Flux UI Component helper
            Flux::toast(
                variant: 'success',
                heading: __('Return Confirmed'),
                text: __('":title" returned by :member has been checked back in.', [
                    'title' => $loan->book->title ?? 'Unknown Book',
                    'member' => $loan->user->name ?? 'Unknown Member',
                ])
            );
        }

        $this->cancelReturn();
    }

    // =========================================================================
    // SECTOR: RENDER LOGIC
    // =========================================================================

    /**
     * Selected loan computed property for modal rendering.
     */
    public function getSelectedLoanProperty()
    {
        if (!$this->selectedLoanId) {
            return null;
        }
        return BookLoan::with(['book', 'user'])->find($this->selectedLoanId);
    }

    public function render()
    {
        // Query base book loans eager loading relationships
        $loansQuery = BookLoan::with(['book', 'user']);

        // Search query filter (matches book title, author, member name or member email)
        if ($this->search) {
            $loansQuery->where(function ($query) {
                $query->whereHas('user', function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                      ->orWhere('email', 'like', "%{$this->search}%");
                })->orWhereHas('book', function ($q) {
                    $q->where('title', 'like', "%{$this->search}%")
                      ->orWhere('auther_name', 'like', "%{$this->search}%");
                });
            });
        }

        // Apply selected loan status filter
        if ($this->filterStatus === 'active') {
            $loansQuery->whereNull('returned_at');
        } elseif ($this->filterStatus === 'overdue') {
            $loansQuery->whereNull('returned_at')->where('due_date', '<', Carbon::today());
        } elseif ($this->filterStatus === 'returned') {
            $loansQuery->whereNotNull('returned_at');
        }

        // Apply sorting criteria
        if ($this->sortBy === 'due_date') {
            $loansQuery->orderBy('due_date', 'asc');
        } elseif ($this->sortBy === 'borrowed_at') {
            $loansQuery->orderBy('borrowed_at', 'desc');
        } elseif ($this->sortBy === 'returned_at') {
            $loansQuery->orderBy('returned_at', 'desc');
        }

        // Fetch paginated results
        $loans = $loansQuery->paginate(10);

        // Fetch statistic metrics for Dashboard widgets
        $activeLoansCount = BookLoan::whereNull('returned_at')->count();
        $overdueLoansCount = BookLoan::whereNull('returned_at')->where('due_date', '<', Carbon::today())->count();
        $totalCollectedToday = BookLoan::whereNotNull('returned_at')->whereDate('returned_at', Carbon::today())->count();

        return view('livewire.collect-book', compact(
            'loans',
            'activeLoansCount',
            'overdueLoansCount',
            'totalCollectedToday'
        ));
    }
}
