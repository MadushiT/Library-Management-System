<?php

namespace App\Livewire;

use App\Models\BookLoan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Component;

class Dashboard extends Component
{
    public string $sortBy = 'weekly';
    public array $data = [];

    protected array $queryString = [
        'sortBy' => ['except' => 'weekly'],
    ];

    public function render()
    {
        $user = auth()->user();
        if ($user && $user->hasRole('user')) {
            $activeLoans = BookLoan::with('book')
                ->where('user_id', $user->id)
                ->whereNull('returned_at')
                ->orderBy('due_date', 'asc')
                ->get();

            $overdueCount = BookLoan::where('user_id', $user->id)
                ->whereNull('returned_at')
                ->where('due_date', '<', Carbon::today())
                ->count();

            $totalCount = BookLoan::where('user_id', $user->id)->count();

            return view('livewire.dashboard', [
                'isUser' => true,
                'activeLoans' => $activeLoans,
                'activeCount' => $activeLoans->count(),
                'overdueCount' => $overdueCount,
                'totalCount' => $totalCount,
            ]);
        }

        $this->normalizeSortBy();

        $periods = $this->periods();
        $rangeStart = $periods->first()['start'];
        $rangeEnd = $periods->last()['end'];

        $this->data = $periods->map(fn (array $period) => [
            'period' => $period['label'],
            'visitors' => User::whereBetween('created_at', [$period['start'], $period['end']])->count(),
            'borrowers' => BookLoan::whereBetween('borrowed_at', [$period['start'], $period['end']])->count(),
        ])->values()->all();

        return view('livewire.dashboard', [
            'borrowedCount' => BookLoan::whereNull('returned_at')
                ->whereBetween('borrowed_at', [$rangeStart, $rangeEnd])
                ->count(),
            'overdueCount' => BookLoan::whereNull('returned_at')
                ->where('due_date', '<', Carbon::today())
                ->whereBetween('due_date', [$rangeStart, $rangeEnd])
                ->count(),
            'visitorsCount' => User::whereBetween('created_at', [$rangeStart, $rangeEnd])->count(),
            'newMembersCount' => User::whereBetween('created_at', [$rangeStart, $rangeEnd])->count(),
            'periodLabel' => $this->periodLabel(),
        ]);
    }

    protected function normalizeSortBy(): void
    {
        if (! in_array($this->sortBy, ['daily', 'weekly', 'monthly', 'yearly'], true)) {
            $this->sortBy = 'weekly';
        }
    }

    protected function periods(): Collection
    {
        return match ($this->sortBy) {
            'daily' => collect(range(6, 0))->map(function (int $daysAgo) {
                $date = Carbon::today()->subDays($daysAgo);

                return [
                    'label' => $date->format('d M'),
                    'start' => $date->copy()->startOfDay(),
                    'end' => $date->copy()->endOfDay(),
                ];
            }),
            'monthly' => collect(range(5, 0))->map(function (int $monthsAgo) {
                $date = Carbon::today()->subMonths($monthsAgo);

                return [
                    'label' => $date->format('M Y'),
                    'start' => $date->copy()->startOfMonth(),
                    'end' => $date->copy()->endOfMonth(),
                ];
            }),
            'yearly' => collect(range(4, 0))->map(function (int $yearsAgo) {
                $date = Carbon::today()->subYears($yearsAgo);

                return [
                    'label' => $date->format('Y'),
                    'start' => $date->copy()->startOfYear(),
                    'end' => $date->copy()->endOfYear(),
                ];
            }),
            default => collect(range(6, 0))->map(function (int $weeksAgo) {
                $date = Carbon::today()->subWeeks($weeksAgo);

                return [
                    'label' => $date->copy()->startOfWeek()->format('d M'),
                    'start' => $date->copy()->startOfWeek(),
                    'end' => $date->copy()->endOfWeek(),
                ];
            }),
        };
    }

    protected function periodLabel(): string
    {
        return match ($this->sortBy) {
            'daily' => 'last 7 days',
            'monthly' => 'last 6 months',
            'yearly' => 'last 5 years',
            default => 'last 7 weeks',
        };
    }
}
