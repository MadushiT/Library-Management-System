<div class="min-h-screen" style="background: linear-gradient(135deg, #f0f4ff 0%, #fdf0ff 50%, #fff0f6 100%);">

    <div class="max-w-7xl mx-auto p-6 space-y-8">

        {{-- hero section --}}
        <div class="relative mb-4 overflow-hidden rounded-3xl p-8 text-white shadow-2xl"
            style="background: linear-gradient(135deg, #0f172a 0%, #312e81 40%, #581c87 100%);">
            
            
            <div class="absolute top-0 right-0 -mt-12 -me-12 w-64 h-64 rounded-full bg-indigo-500/10 blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 -mb-12 -ms-12 w-64 h-64 rounded-full bg-purple-500/10 blur-3xl pointer-events-none"></div>

            <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <div class="p-2 rounded-xl bg-white/20 backdrop-blur-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2m-4-1v8m0 0l3-3m-3 3L9 8m-5 5h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 001.414 0l2.414-2.414a1 1 0 01.707-.293H20" />
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-indigo-300 uppercase tracking-widest">Library Operations</span>
                    </div>
                    <h1 class="text-4xl font-extrabold tracking-tight drop-shadow">Book Collection</h1>
                    <p class="mt-2 text-indigo-200 max-w-md text-sm leading-relaxed">
                        Process book returns, review loan logs, and update the library inventory instantly as items are returned.
                    </p>
                </div>

                {{-- Dashboard stats --}}
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="px-5 py-4 rounded-2xl text-center min-w-[110px]"
                        style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px);">
                        <p class="text-3xl font-black text-indigo-200">{{ $activeLoansCount }}</p>
                        <p class="text-xs text-indigo-300 mt-1 font-medium uppercase tracking-wide">Active Loans</p>
                    </div>
                    <div class="px-5 py-4 rounded-2xl text-center min-w-[110px]"
                        style="background: {{ $overdueLoansCount > 0 ? 'rgba(239, 68, 68, 0.25)' : 'rgba(255, 255, 255, 0.1)' }}; backdrop-filter: blur(10px);">
                        <p class="text-3xl font-black {{ $overdueLoansCount > 0 ? 'text-red-300' : 'text-indigo-200' }}">{{ $overdueLoansCount }}</p>
                        <p class="text-xs {{ $overdueLoansCount > 0 ? 'text-red-300' : 'text-indigo-300' }} mt-1 font-medium uppercase tracking-wide">Overdue</p>
                    </div>
                    <div class="px-5 py-4 rounded-2xl text-center min-w-[110px]"
                        style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px);">
                        <p class="text-3xl font-black text-emerald-300">{{ $totalCollectedToday }}</p>
                        <p class="text-xs text-emerald-300 mt-1 font-medium uppercase tracking-wide">Collected Today</p>
                    </div>
                </div>
            </div>
        </div>

{{-- filters and search bar --}}
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            
            {{-- Text Search --}}
            <div class="relative w-full lg:max-w-md">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-indigo-400 pointer-events-none"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input wire:model.live.debounce.300ms="search" type="text"
                    placeholder="Search by title, author, member name..." id="loan-search"
                    class="w-full pl-12 pr-10 py-3.5 rounded-2xl border border-indigo-100 bg-white shadow-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all duration-200 text-sm font-medium" />
                @if($search)
                <button wire:click="$set('search', '')"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                @endif
            </div>

            {{-- Controls Group --}}
            <div class="flex w-full flex-col gap-3 lg:w-auto xl:flex-row xl:items-center xl:justify-start">
                
                {{-- Status Filter Tabs --}}
                <div class="flex flex-wrap items-center gap-1.5">
                    <button wire:click="setFilterStatus('active')"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 {{ $filterStatus === 'active' ? 'text-white shadow-md' : 'bg-white text-slate-500 shadow-sm hover:text-indigo-600' }}"
                        style="{{ $filterStatus === 'active' ? 'background: linear-gradient(135deg, #6366f1, #8b5cf6);' : '' }}">
                        Active Loans
                    </button>
                    <button wire:click="setFilterStatus('overdue')"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 {{ $filterStatus === 'overdue' ? 'text-white shadow-md' : 'bg-white text-slate-500 shadow-sm hover:text-red-600' }}"
                        style="{{ $filterStatus === 'overdue' ? 'background: linear-gradient(135deg, #ef4444, #f97316);' : '' }}">
                        Overdue
                    </button>
                    <button wire:click="setFilterStatus('returned')"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 {{ $filterStatus === 'returned' ? 'text-white shadow-md' : 'bg-white text-slate-500 shadow-sm hover:text-emerald-600' }}"
                        style="{{ $filterStatus === 'returned' ? 'background: linear-gradient(135deg, #10b981, #14b8a6);' : '' }}">
                        Returned
                    </button>
                    <button wire:click="setFilterStatus('all')"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 {{ $filterStatus === 'all' ? 'text-white shadow-md' : 'bg-white text-slate-500 shadow-sm hover:text-slate-700' }}"
                        style="{{ $filterStatus === 'all' ? 'background: linear-gradient(135deg, #64748b, #475569);' : '' }}">
                        All Logs
                    </button>
                </div>

            </div>
        </div>

        {{-- book loan table --}}
        @if($loans->isEmpty())
        <div class="flex flex-col items-center justify-center py-24 bg-white rounded-3xl shadow-sm">
            <div class="w-24 h-24 rounded-full flex items-center justify-center mb-6"
                style="background: linear-gradient(135deg, #eef2ff, #fdf4ff);">
                <svg class="w-12 h-12 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-700">No Loans Found</h3>
            <p class="text-slate-400 mt-2 text-sm text-center max-w-xs">
                @if($search)
                No matching loan records found for "<strong>{{ $search }}</strong>".
                @else
                No book loans in the current selection.
                @endif
            </p>
        </div>
        @else
        <div class="bg-white rounded-3xl shadow-md overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="text-left px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Book Details</th>
                        <th class="text-left px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Borrower</th>
                        <th class="text-center px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Borrowed Date</th>
                        <th class="text-center px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Due Date</th>
                        <th class="text-center px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Return Date</th>
                        <th class="text-center px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Status</th>

                        <th class="text-center px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($loans as $loan)
                    <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                        
                        {{-- Book Info --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                @if($loan->book->book_img)
                                    <img src="{{ asset($loan->book->book_img) }}" class="w-10 h-14 rounded-lg object-cover shadow-sm bg-slate-100" alt="Book Cover" />
                                @else
                                    <div class="w-10 h-14 rounded-lg flex items-center justify-center text-xs font-bold text-white shadow-inner"
                                        style="background: linear-gradient(135deg, #818cf8, #c084fc);">
                                        BOOK
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-800 truncate max-w-[200px]" title="{{ $loan->book->title }}">{{ $loan->book->title }}</p>
                                    <p class="text-xs text-slate-400 truncate max-w-[200px]">by {{ $loan->book->auther_name }}</p>
                                </div>
                            </div>
                        </td>

                        {{-- Borrower Info --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-[11px] font-bold text-white shadow-sm"
                                    style="background: linear-gradient(135deg, #a78bfa, #f472b6);">
                                    {{ strtoupper(substr($loan->user->name ?? 'U', 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-700 truncate max-w-[150px]">{{ $loan->user->name ?? 'Unknown Member' }}</p>
                                    <p class="text-[10px] text-slate-400 truncate max-w-[150px]">{{ $loan->user->email ?? '' }}</p>
                                </div>
                            </div>
                        </td>

                        {{-- borrowed Date --}}
                        <td class="px-6 py-4 text-center">
                            <span class="text-xs font-medium text-slate-600">
                                {{ $loan->borrowed_at ? $loan->borrowed_at->format('M d, Y') : '—' }}
                            </span>
                        </td>
                        {{-- Due Date --}}
                        <td class="px-6 py-4 text-center">
                            <span class="text-xs font-semibold {{ !$loan->returned_at && $loan->due_date->isPast() ? 'text-red-600 font-bold' : 'text-slate-600' }}">
                                {{ $loan->due_date ? $loan->due_date->format('M d, Y') : '—' }}
                            </span>
                        </td>

                        {{-- Return Date --}}
                        <td class="px-6 py-4 text-center">
                            <span class="text-xs font-medium text-slate-500">
                                {{ $loan->returned_at ? $loan->returned_at->format('M d, Y g:i A') : '—' }}
                            </span>
                        </td>

                        {{-- Status Indicator --}}
                        <td class="px-6 py-4 text-center">
                            @if($loan->returned_at)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 ring-1 ring-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Returned
                                </span>
                            @elseif($loan->due_date->isPast())
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider text-red-700 bg-red-50 ring-1 ring-red-200 animate-pulse">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                    Overdue
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider text-indigo-700 bg-indigo-50 ring-1 ring-indigo-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                    Active
                                </span>
                            @endif
                        </td>

                        {{-- Action Button --}}
                        <td class="px-6 py-4 text-center">
                            @if(!$loan->returned_at)
                                @can('edit book loans')
                                <button wire:click="confirmReturn('{{ $loan->id }}')"
                                    class="inline-flex items-center gap-1 px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 hover:scale-105 text-white shadow-md hover:shadow-lg"
                                    style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                    </svg>
                                    Collect
                                </button>
                                @else
                                <button type="button" disabled
                                    class="inline-flex items-center gap-1 px-4 py-2 rounded-xl text-xs font-bold text-zinc-400 bg-zinc-100 border border-zinc-200 cursor-not-allowed"
                                    title="You do not have permission to collect returned books">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                    </svg>
                                    No Access
                                </button>
                                @endcan
                            @else
                                <span class="text-xs font-bold text-slate-300">—</span>
                            @endif
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Pagination controls --}}
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $loans->links() }}
            </div>
        </div>
        @endif

    </div> {{-- /max-w-7xl --}}


    

</div>

   {{-- SECTOR: CUSTOM STYLE TRANSITIONS --}}
   
{{-- <style>
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(24px) scale(0.97);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
</style> --}}
