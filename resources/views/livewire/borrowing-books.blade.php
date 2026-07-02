<div class="min-h-screen bg-[#f8f4ec]">
    <div class="max-w-7xl mx-auto p-6 space-y-6">
        @if(session('message'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-900 shadow-sm">
                {{ session('message') }}
            </div>
        @endif

        <div class="rounded-2xl bg-white p-6 shadow-sm border border-amber-100">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-amber-700">My Library</p>
                    <h1 class="mt-1 text-3xl font-black text-slate-900">Borrowed Book</h1>
                    <p class="mt-2 max-w-xl text-sm text-slate-500">
                        View your borrowed books, active loans, overdue items, and returned book history.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-xl bg-amber-50 px-4 py-3 text-center">
                        <p class="text-2xl font-black text-amber-800">{{ $totalBorrowedCount }}</p>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-amber-700">Total</p>
                    </div>
                    <div class="rounded-xl bg-indigo-50 px-4 py-3 text-center">
                        <p class="text-2xl font-black text-indigo-700">{{ $activeLoansCount }}</p>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-indigo-700">Now Borrowed</p>
                    </div>
                    <div class="rounded-xl {{ $overdueLoansCount > 0 ? 'bg-red-50' : 'bg-emerald-50' }} px-4 py-3 text-center">
                        <p class="text-2xl font-black {{ $overdueLoansCount > 0 ? 'text-red-700' : 'text-emerald-700' }}">{{ $overdueLoansCount }}</p>
                        <p class="text-[10px] font-bold uppercase tracking-wide {{ $overdueLoansCount > 0 ? 'text-red-700' : 'text-emerald-700' }}">Overdue</p>
                    </div>
                    <div class="rounded-xl bg-slate-100 px-4 py-3 text-center">
                        <p class="text-2xl font-black text-slate-700">{{ $returnedLoansCount }}</p>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Returned</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="relative w-full lg:max-w-md">
                <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input wire:model.live.debounce.300ms="search" type="text"
                    placeholder="Search your borrowed books..."
                    class="w-full rounded-xl border border-amber-100 bg-white py-3 pl-12 pr-4 text-sm font-medium text-slate-700 shadow-sm outline-none transition focus:border-amber-400" />
            </div>

            <div class="flex flex-wrap gap-2 rounded-xl bg-white p-1.5 shadow-sm border border-amber-100">
                <button wire:click="setFilterStatus('active')" class="rounded-lg px-4 py-2 text-xs font-bold transition {{ $filterStatus === 'active' ? 'bg-indigo-600 text-white' : 'text-slate-500 hover:bg-slate-50' }}">Active</button>
                <button wire:click="setFilterStatus('overdue')" class="rounded-lg px-4 py-2 text-xs font-bold transition {{ $filterStatus === 'overdue' ? 'bg-red-600 text-white' : 'text-slate-500 hover:bg-slate-50' }}">Overdue</button>
                <button wire:click="setFilterStatus('returned')" class="rounded-lg px-4 py-2 text-xs font-bold transition {{ $filterStatus === 'returned' ? 'bg-emerald-600 text-white' : 'text-slate-500 hover:bg-slate-50' }}">Returned</button>
                <button wire:click="setFilterStatus('all')" class="rounded-lg px-4 py-2 text-xs font-bold transition {{ $filterStatus === 'all' ? 'bg-slate-700 text-white' : 'text-slate-500 hover:bg-slate-50' }}">All</button>
            </div>
        </div>

        @if($loans->isEmpty())
            <div class="rounded-2xl bg-white py-20 text-center shadow-sm border border-amber-100">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-amber-50 text-amber-600">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-slate-800">No borrowing details found</h2>
                <p class="mt-1 text-sm text-slate-500">Your borrowed books will appear here.</p>
            </div>
        @else
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm border border-amber-100">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px]">
                        <thead>
                            <tr class="border-b border-slate-100 bg-amber-50/50">
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Book</th>
                                <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wide text-slate-500">Borrowed</th>
                                <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wide text-slate-500">Due Date</th>
                                <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wide text-slate-500">Returned</th>
                                <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wide text-slate-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($loans as $loan)
                                <tr class="transition hover:bg-amber-50/30">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            @if($loan->book?->book_img)
                                                <img src="{{ asset($loan->book->book_img) }}" class="h-14 w-10 rounded-lg object-cover bg-slate-100" alt="{{ $loan->book->title }} cover" />
                                            @else
                                                <div class="flex h-14 w-10 items-center justify-center rounded-lg bg-amber-100 text-[10px] font-black text-amber-700">BOOK</div>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-bold text-slate-800">{{ $loan->book->title ?? 'Unknown Book' }}</p>
                                                <p class="truncate text-xs text-slate-400">by {{ $loan->book->auther_name ?? 'Unknown Author' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-center text-xs font-semibold text-slate-600">{{ $loan->borrowed_at?->format('M d, Y') ?? '-' }}</td>
                                    <td class="px-5 py-4 text-center text-xs font-semibold {{ !$loan->returned_at && $loan->due_date?->isPast() ? 'text-red-600' : 'text-slate-600' }}">{{ $loan->due_date?->format('M d, Y') ?? '-' }}</td>
                                    <td class="px-5 py-4 text-center text-xs font-semibold text-slate-500">{{ $loan->returned_at?->format('M d, Y') ?? '-' }}</td>
                                    <td class="px-5 py-4 text-center">
                                        @if($loan->returned_at)
                                            <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-bold uppercase tracking-wide text-emerald-700 ring-1 ring-emerald-200">Returned</span>
                                        @elseif($loan->due_date?->isPast())
                                            <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-[10px] font-bold uppercase tracking-wide text-red-700 ring-1 ring-red-200">Overdue</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-indigo-50 px-3 py-1 text-[10px] font-bold uppercase tracking-wide text-indigo-700 ring-1 ring-indigo-200">Active</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $loans->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
