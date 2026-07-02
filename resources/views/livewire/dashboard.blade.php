@if(isset($isUser) && $isUser)
    {{-- Member Dashboard --}}
    <div class="p-6 space-y-8" style="background: linear-gradient(135deg, #f6f8fd 0%, #fdfcfd 100%); min-height: calc(100vh - 4rem);">
        {{-- Welcoming Header --}}
        <div class="relative overflow-hidden rounded-3xl p-8 text-white shadow-2xl"
            style="background: linear-gradient(135deg, #0a0653 0%, #3c187c 40%, #2e0317 100%);">
            <div class="absolute top-0 right-0 -mt-12 -me-12 w-64 h-64 rounded-full bg-indigo-500/10 blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 -mb-12 -ms-12 w-64 h-64 rounded-full bg-purple-500/10 blur-3xl pointer-events-none"></div>
            <div class="relative">
                <p class="text-xs font-bold uppercase tracking-widest text-purple-200">My Library Hub</p>
                <h1 class="mt-2 text-3xl md:text-4xl font-extrabold tracking-tight drop-shadow">Welcome back, {{ auth()->user()->name }}!</h1>
                <p class="mt-2 text-purple-100 max-w-md text-sm leading-relaxed">
                    View your borrowed books, check upcoming return deadlines, and track your reading progress.
                </p>
            </div>
        </div>

        {{-- Personal Stats Cards Grid --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            {{-- Currently Borrowed --}}
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-zinc-200/60 flex items-center justify-between">
                <div>
                    <p class="text-sm font-bold text-zinc-500 uppercase tracking-wider">Currently Borrowed</p>
                    <p class="mt-2 text-4xl font-black text-zinc-950">{{ $activeCount }}</p>
                    <p class="mt-1 text-xs text-zinc-400 font-medium">Active loans in your possession</p>
                </div>
                <div class="rounded-2xl bg-indigo-50 p-4 border border-indigo-100 text-indigo-600">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
            </div>

            {{-- Overdue --}}
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-zinc-200/60 flex items-center justify-between">
                <div>
                    <p class="text-sm font-bold text-zinc-500 uppercase tracking-wider">Overdue Items</p>
                    <p class="mt-2 text-4xl font-black {{ $overdueCount > 0 ? 'text-red-600' : 'text-zinc-950' }}">{{ $overdueCount }}</p>
                    <p class="mt-1 text-xs text-zinc-400 font-medium">Require immediate return</p>
                </div>
                <div class="rounded-2xl p-4 border {{ $overdueCount > 0 ? 'bg-red-50 border-red-100 text-red-500' : 'bg-zinc-50 border-zinc-150 text-zinc-500' }}">
                    <svg class="w-7 h-7 {{ $overdueCount > 0 ? 'animate-bounce' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>

            {{-- History --}}
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-zinc-200/60 flex items-center justify-between">
                <div>
                    <p class="text-sm font-bold text-zinc-500 uppercase tracking-wider">Total History</p>
                    <p class="mt-2 text-4xl font-black text-zinc-950">{{ $totalCount }}</p>
                    <p class="mt-1 text-xs text-zinc-400 font-medium">Books borrowed so far</p>
                </div>
                <div class="rounded-2xl bg-emerald-50 p-4 border border-emerald-100 text-emerald-600">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Active Loans Section --}}
        <div class="space-y-4">
            <h2 class="text-xl font-black text-zinc-900 tracking-tight flex items-center gap-2">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                My Active Loans
            </h2>

            @if($activeLoans->isEmpty())
                <div class="rounded-3xl border border-zinc-200/80 bg-white py-16 px-6 text-center shadow-sm max-w-xl mx-auto flex flex-col items-center">
                    <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-zinc-50 border border-zinc-100 text-zinc-400">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-zinc-800">No Active Books</h3>
                    <p class="mt-2 text-sm text-zinc-500 max-w-xs leading-relaxed">You don't have any books checked out right now. Browse our library catalog to discover something interesting!</p>
                    <a href="{{ route('category') }}" wire:navigate
                       class="mt-6 inline-flex items-center gap-2 rounded-xl bg-black px-6 py-3 text-sm font-black text-white shadow-lg transition hover:bg-zinc-800">
                        Browse Books
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            @else
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($activeLoans as $loan)
                        @php
                            $daysLeft = \Carbon\Carbon::today()->diffInDays($loan->due_date, false);
                            $totalDuration = 14;
                            $borrowedDays = $loan->borrowed_at->diffInDays(\Carbon\Carbon::today());
                            $progress = max(0, min(100, (($totalDuration - $borrowedDays) / $totalDuration) * 100));
                        @endphp
                        <article class="flex flex-col rounded-2xl border border-zinc-200/80 bg-white p-5 shadow-sm transition hover:border-purple-200 hover:shadow-lg">
                            <div class="flex gap-4">
                                {{-- Book Image / Cover --}}
                                <div class="h-32 w-24 flex-shrink-0 overflow-hidden rounded-xl border border-zinc-200 shadow-sm bg-zinc-100">
                                    @if($loan->book?->book_img)
                                        <img src="{{ asset($loan->book->book_img) }}" class="h-full w-full object-cover transition-transform duration-300 hover:scale-105" alt="{{ $loan->book->title }} cover" loading="lazy" />
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-xs font-black text-indigo-700 bg-indigo-50">BOOK</div>
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="mb-2">
                                        @if($daysLeft < 0)
                                            <span class="inline-flex rounded-full bg-red-50 px-2.5 py-1 text-[10px] font-black uppercase tracking-wide text-red-700 ring-1 ring-red-200 animate-pulse">
                                                Overdue
                                            </span>
                                        @elseif($daysLeft <= 3)
                                            <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-black uppercase tracking-wide text-amber-700 ring-1 ring-amber-200">
                                                Due Soon
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-1 text-[10px] font-black uppercase tracking-wide text-indigo-700 ring-1 ring-indigo-200">
                                                Borrowed
                                            </span>
                                        @endif
                                    </div>
                                    <h3 class="line-clamp-2 text-base font-black text-zinc-900" title="{{ $loan->book->title ?? 'Unknown Book' }}">{{ $loan->book->title ?? 'Unknown Book' }}</h3>
                                    <p class="mt-1 truncate text-xs font-semibold text-zinc-500">by {{ $loan->book->auther_name ?? 'Unknown Author' }}</p>
                                </div>
                            </div>

                            {{-- Borrow details --}}
                            <div class="mt-6 space-y-3 pt-4 border-t border-zinc-100 text-xs">
                                <div class="flex justify-between text-zinc-500 font-medium">
                                    <span>Borrowed Date:</span>
                                    <span class="text-zinc-800 font-bold">{{ $loan->borrowed_at->format('M d, Y') }}</span>
                                </div>
                                <div class="flex justify-between text-zinc-500 font-medium">
                                    <span>Due Date:</span>
                                    <span class="font-bold {{ $daysLeft < 0 ? 'text-red-600' : 'text-zinc-800' }}">{{ $loan->due_date->format('M d, Y') }}</span>
                                </div>

                                {{-- Remaining time indicator & Progress --}}
                                <div class="space-y-1.5 pt-2">
                                    <div class="flex justify-between font-bold">
                                        @if($daysLeft < 0)
                                            <span class="text-red-600">Overdue by {{ abs($daysLeft) }} {{ Str::plural('day', abs($daysLeft)) }}</span>
                                            <span class="text-red-600">0%</span>
                                        @else
                                            <span class="text-zinc-600">{{ $daysLeft }} {{ Str::plural('day', $daysLeft) }} remaining</span>
                                            <span class="text-zinc-600">{{ round($progress) }}%</span>
                                        @endif
                                    </div>
                                    <div class="w-full bg-zinc-100 h-2 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full transition-all duration-500" 
                                             style="width: {{ $progress }}%; background: {{ $daysLeft < 0 ? '#ef4444' : ($daysLeft <= 3 ? '#f59e0b' : 'linear-gradient(90deg, #6366f1, #8b5cf6)') }};">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@else
<div class="p-6 space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Dashboard</h1>
        </div>

        <flux:dropdown>
            <flux:button icon:trailing="chevron-down">Sort by {{ ucfirst($sortBy) }}</flux:button>

            <flux:menu>
                <flux:menu.radio.group wire:model.live="sortBy">
                    <flux:menu.radio value="weekly">Weekly</flux:menu.radio>
                    <flux:menu.radio value="daily">Daily</flux:menu.radio>
                    <flux:menu.radio value="monthly">Monthly</flux:menu.radio>
                    <flux:menu.radio value="yearly">Yearly</flux:menu.radio>
                </flux:menu.radio.group>
            </flux:menu>
        </flux:dropdown>
    </div>

    <!-- Stats Cards Row -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Borrowed Card -->
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-900">Borrowed</p>
                    <p class="mt-2 text-4xl font-bold text-slate-900">{{ $borrowedCount }}</p>
                </div>
                <div class="rounded-full bg-orange-100 p-3">
                    <svg class="w-6 h-6 text-orange-500" fill="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                    </svg>
                </div>
            </div>
            <p class="mt-4 text-xs text-slate-500">Books checked out in the {{ $periodLabel }}</p>
        </div>

        <!-- Overdue Card -->
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Overdue</p>
                    <p class="mt-2 text-4xl font-bold text-slate-900">{{ $overdueCount }}</p>
                </div>
                <div class="rounded-full bg-orange-100 p-3">
                    <svg class="w-6 h-6 text-orange-500" fill="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                    </svg>
                </div>
            </div>
            <p class="mt-4 text-xs text-slate-500">Items overdue in the {{ $periodLabel }}</p>
        </div>

        <!-- Visitors Card -->
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Visitors</p>
                    <p class="mt-2 text-4xl font-bold text-slate-900">{{ $visitorsCount }}</p>
                </div>
                <div class="rounded-full bg-orange-100 p-3">
                    <svg class="w-6 h-6 text-orange-500" fill="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                    </svg>
                </div>
            </div>
            <p class="mt-4 text-xs text-slate-500">Member records in the {{ $periodLabel }}</p>
        </div>

        <!-- New Members Card -->
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">New members</p>
                    <p class="mt-2 text-4xl font-bold text-slate-900">{{ $newMembersCount }}</p>
                </div>
                <div class="rounded-full bg-orange-100 p-3">
                    <svg class="w-6 h-6 text-orange-500" fill="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                    </svg>
                </div>
            </div>
            <p class="mt-4 text-xs text-slate-500">Members joined in the {{ $periodLabel }}</p>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="rounded-2xl bg-slate-900 p-6 shadow-sm">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <h2 class="text-lg font-semibold text-white">Activity Overview</h2>
                <p class="mt-1 text-sm text-slate-400">Visitors and borrowers for the {{ $periodLabel }}.</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-orange-500"></span>
                    <span class="text-xs text-slate-300">Visitors</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-white"></span>
                    <span class="text-xs text-slate-300">Borrowers</span>
                </div>
            </div>
        </div>

        @php
            $chartData = collect($data);
            $maxChartValue = max(1, $chartData->flatMap(fn ($item) => [
                $item['visitors'] ?? 0,
                $item['borrowers'] ?? 0,
            ])->max() ?? 1);
            $chartCount = max(1, $chartData->count());
            $chartLeft = 46;
            $chartTop = 28;
            $chartWidth = 680;
            $chartHeight = 220;
            $chartBottom = $chartTop + $chartHeight;
            $groupWidth = $chartWidth / $chartCount;
            $barWidth = min(22, max(12, ($groupWidth - 18) / 2));
        @endphp

        <div class="rounded-xl border border-white/10 bg-slate-950/40 p-4">
            <svg class="block h-[340px] w-full" viewBox="0 0 760 340" role="img" aria-label="Activity overview bar chart">
                <line x1="{{ $chartLeft }}" y1="{{ $chartBottom }}" x2="{{ $chartLeft + $chartWidth }}" y2="{{ $chartBottom }}"
                    stroke="rgba(255,255,255,0.28)" stroke-width="1" />
                <line x1="{{ $chartLeft }}" y1="{{ $chartTop }}" x2="{{ $chartLeft }}" y2="{{ $chartBottom }}"
                    stroke="rgba(255,255,255,0.18)" stroke-width="1" />

                @for($i = 0; $i <= 4; $i++)
                    @php
                        $gridY = $chartTop + (($chartHeight / 4) * $i);
                        $gridValue = round($maxChartValue - (($maxChartValue / 4) * $i));
                    @endphp
                    <line x1="{{ $chartLeft }}" y1="{{ $gridY }}" x2="{{ $chartLeft + $chartWidth }}" y2="{{ $gridY }}"
                        stroke="rgba(255,255,255,0.08)" stroke-width="1" />
                    <text x="10" y="{{ $gridY + 4 }}" fill="rgb(148, 163, 184)" font-size="11" font-weight="600">
                        {{ $gridValue }}
                    </text>
                @endfor

                @foreach($chartData as $index => $item)
                    @php
                        $visitors = $item['visitors'] ?? 0;
                        $borrowers = $item['borrowers'] ?? 0;
                        $groupX = $chartLeft + ($index * $groupWidth);
                        $visitorsHeight = max(4, ($visitors / $maxChartValue) * $chartHeight);
                        $borrowersHeight = max(4, ($borrowers / $maxChartValue) * $chartHeight);
                        $visitorsX = $groupX + (($groupWidth - ($barWidth * 2) - 6) / 2);
                        $borrowersX = $visitorsX + $barWidth + 6;
                        $visitorsY = $chartBottom - $visitorsHeight;
                        $borrowersY = $chartBottom - $borrowersHeight;
                        $labelX = $groupX + ($groupWidth / 2);
                    @endphp

                    <rect x="{{ $visitorsX }}" y="{{ $visitorsY }}" width="{{ $barWidth }}" height="{{ $visitorsHeight }}"
                        rx="4" fill="#f97316">
                        <title>{{ $item['period'] }} visitors: {{ $visitors }}</title>
                    </rect>
                    <rect x="{{ $borrowersX }}" y="{{ $borrowersY }}" width="{{ $barWidth }}" height="{{ $borrowersHeight }}"
                        rx="4" fill="#ffffff">
                        <title>{{ $item['period'] }} borrowers: {{ $borrowers }}</title>
                    </rect>

                    <text x="{{ $visitorsX + ($barWidth / 2) }}" y="{{ max(16, $visitorsY - 7) }}" text-anchor="middle"
                        fill="#fdba74" font-size="11" font-weight="700">{{ $visitors }}</text>
                    <text x="{{ $borrowersX + ($barWidth / 2) }}" y="{{ max(16, $borrowersY - 7) }}" text-anchor="middle"
                        fill="#e2e8f0" font-size="11" font-weight="700">{{ $borrowers }}</text>

                    <text x="{{ $labelX }}" y="282" text-anchor="middle" fill="rgb(148, 163, 184)" font-size="11" font-weight="700">
                        {{ $item['period'] }}
                    </text>
                @endforeach
            </svg>

            <div class="flex justify-center gap-5 pt-2">
                <div class="flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-orange-500"></span>
                    <span class="text-xs text-slate-300">Visitors</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-white"></span>
                    <span class="text-xs text-slate-300">Borrowers</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Overdue Books Table -->
    <livewire:overdue-books-table />
</div>
@endif

