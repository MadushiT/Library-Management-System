<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\BookLoan;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class MemberManager extends Component
{
    use AuthorizesRequests, WithPagination;

    // Search & filter
    public string $search = '';
    public string $sortBy = 'name';
    public string $filterStatus = 'all'; // all, active, overdue

    // View member modal
    public bool $showViewModal = false;
    public ?string $viewingMemberId = null;

    protected $queryString = ['search'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function setSortBy(string $column): void
    {
        $this->sortBy = $column;
        $this->resetPage();
    }

    public function setFilterStatus(string $status): void
    {
        $this->filterStatus = $status;
        $this->resetPage();
    }

    public function viewMember(string $id): void
    {
        $this->authorize('view users');

        $this->viewingMemberId = $id;
        $this->showViewModal = true;
    }

    public function closeViewModal(): void
    {
        $this->showViewModal = false;
        $this->viewingMemberId = null;
    }

    public function getViewingMemberProperty()
    {
        if (!$this->viewingMemberId) return null;

        return User::with(['roles', 'bookLoans' => function ($q) {
            $q->with('book')->latest('borrowed_at');
        }])->find($this->viewingMemberId);
    }

    public function render()
    {
        $membersQuery = User::query()
            ->with('roles')
            ->withCount([
                'bookLoans',
                'bookLoans as active_loans_count' => function ($q) {
                    $q->whereNull('returned_at');
                },
                'bookLoans as overdue_loans_count' => function ($q) {
                    $q->whereNull('returned_at')->where('due_date', '<', now());
                },
            ])
            ->when($this->search, fn($q) => $q
                ->where('name', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%")
            );

        // Filter
        if ($this->filterStatus === 'active') {
            $membersQuery->whereHas('bookLoans', fn($q) => $q->whereNull('returned_at'));
        } elseif ($this->filterStatus === 'overdue') {
            $membersQuery->whereHas('bookLoans', fn($q) => $q->whereNull('returned_at')->where('due_date', '<', now()));
        }

        // Sort
        $membersQuery->orderBy($this->sortBy);

        $members = $membersQuery->paginate(10);

        $totalMembers = User::count();
        $activeLoans = BookLoan::whereNull('returned_at')->count();
        $overdueLoans = BookLoan::whereNull('returned_at')->where('due_date', '<', now())->count();

        return view('livewire.member-manager', compact(
            'members',
            'totalMembers',
            'activeLoans',
            'overdueLoans',
        ));
    }
}
