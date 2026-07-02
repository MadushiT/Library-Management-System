<div class="min-h-screen" style="background: linear-gradient(135deg, #f0f4ff 0%, #fdf0ff 50%, #fff0f6 100%);">

    <div class="max-w-7xl mx-auto p-6 space-y-8">

        {{-- ===== HERO SECTION ===== --}}
        <div class="relative overflow-hidden rounded-3xl p-8 text-white shadow-2xl"
            style="background: linear-gradient(135deg, #0a0653 0%, #3c187c 40%, #2e0317 100%);">

            <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <div class="p-2 rounded-xl bg-white/20 backdrop-blur-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-purple-300 uppercase tracking-widest">Library
                            Management</span>
                    </div>
                    <h1 class="text-4xl font-extrabold tracking-tight drop-shadow">Members</h1>
                    <p class="mt-2 text-purple-200 max-w-md text-sm leading-relaxed">
                        View and manage all library members. Track borrowing activity, overdue items, and member
                        details at a glance.
                    </p>
                </div>

                {{-- Stats Cards --}}
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="px-5 py-4 rounded-2xl text-center"
                        style="background: rgba(241, 237, 237, 0.15); backdrop-filter: blur(10px);">
                        <p class="text-3xl font-black">{{ $totalMembers }}</p>
                        <p class="text-xs text-purple-300 mt-1 font-medium uppercase tracking-wide">Members</p>
                    </div>
                    <div class="px-5 py-4 rounded-2xl text-center"
                        style="background: rgba(255,255,255,0.15); backdrop-filter: blur(10px);">
                        <p class="text-3xl font-black">{{ $activeLoans }}</p>
                        <p class="text-xs text-purple-300 mt-1 font-medium uppercase tracking-wide">Active Loans</p>
                    </div>
                    <div class="px-5 py-4 rounded-2xl text-center {{ $overdueLoans > 0 ? '' : '' }}"
                        style="background: {{ $overdueLoans > 0 ? 'rgba(239,68,68,0.25)' : 'rgba(255,255,255,0.15)' }}; backdrop-filter: blur(10px);">
                        <p class="text-3xl font-black {{ $overdueLoans > 0 ? 'text-red-300' : '' }}">{{ $overdueLoans }}</p>
                        <p class="text-xs {{ $overdueLoans > 0 ? 'text-red-300' : 'text-purple-300' }} mt-1 font-medium uppercase tracking-wide">Overdue</p>
                    </div>
                </div>
            </div>
        </div>

        {{--  TO DO STEPS --}}
        <div class="grid gap-4 md:grid-cols-4">
            <div class="rounded-2xl bg-white p-5 shadow-md border border-indigo-100">
                <div class="mb-4 flex items-center justify-between">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-100 text-sm font-black text-indigo-700">1</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-400">Find</span>
                </div>
                <h2 class="text-sm font-black text-slate-800">Search Member</h2>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">Search by member name or email to find the correct library account.</p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-md border border-emerald-100">
                <div class="mb-4 flex items-center justify-between">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-sm font-black text-emerald-700">2</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-500">Check</span>
                </div>
                <h2 class="text-sm font-black text-slate-800">Review Status</h2>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">Use active and overdue filters to identify members who need attention.</p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-md border border-purple-100">
                <div class="mb-4 flex items-center justify-between">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-purple-100 text-sm font-black text-purple-700">3</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-purple-500">Open</span>
                </div>
                <h2 class="text-sm font-black text-slate-800">View Details</h2>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">Open the member profile to see loan counts and full borrowing history.</p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-md border border-red-100">
                <div class="mb-4 flex items-center justify-between">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-100 text-sm font-black text-red-700">4</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-red-500">Finish</span>
                </div>
                <h2 class="text-sm font-black text-slate-800">Take Action</h2>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">Follow up with overdue members or confirm that active loans are still valid.</p>
            </div>
        </div>

        {{-- ===== SEARCH & FILTER BAR ===== --}}
        <div class="flex flex-col sm:flex-row gap-4 items-center">
            {{-- Search --}}
            <div class="relative flex-1 w-full">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-indigo-400 pointer-events-none"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input wire:model.live.debounce.300ms="search" type="text"
                    placeholder="Search members by name or email…" id="member-search"
                    class="w-full pl-12 pr-5 py-3.5 rounded-2xl border-2 border-transparent bg-white shadow-md text-slate-700 placeholder-slate-400 focus:outline-none focus:border-indigo-400 transition-all duration-200 text-sm font-medium" />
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

            {{-- Filter Tabs --}}
            <div class="flex items-center gap-2 bg-white rounded-2xl shadow-md p-1.5">
                <button wire:click="setFilterStatus('all')"
                    class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ $filterStatus === 'all' ? 'text-white shadow-md' : 'text-slate-500 hover:text-indigo-600' }}"
                    style="{{ $filterStatus === 'all' ? 'background: linear-gradient(135deg, #6366f1, #8b5cf6);' : '' }}">
                    All
                </button>
                <button wire:click="setFilterStatus('active')"
                    class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ $filterStatus === 'active' ? 'text-white shadow-md' : 'text-slate-500 hover:text-indigo-600' }}"
                    style="{{ $filterStatus === 'active' ? 'background: linear-gradient(135deg, #10b981, #14b8a6);' : '' }}">
                    Active
                </button>
                <button wire:click="setFilterStatus('overdue')"
                    class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ $filterStatus === 'overdue' ? 'text-white shadow-md' : 'text-slate-500 hover:text-indigo-600' }}"
                    style="{{ $filterStatus === 'overdue' ? 'background: linear-gradient(135deg, #ef4444, #f97316);' : '' }}">
                    Overdue
                </button>
            </div>

            {{-- Sort --}}
            <div class="flex items-center gap-2 bg-white rounded-2xl shadow-md p-1.5">
                <button wire:click="setSortBy('name')"
                    class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ $sortBy === 'name' ? 'text-white shadow-md' : 'text-slate-500 hover:text-indigo-600' }}"
                    style="{{ $sortBy === 'name' ? 'background: linear-gradient(135deg, #6366f1, #8b5cf6);' : '' }}">
                    A → Z
                </button>
                <button wire:click="setSortBy('created_at')"
                    class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ $sortBy === 'created_at' ? 'text-white shadow-md' : 'text-slate-500 hover:text-indigo-600' }}"
                    style="{{ $sortBy === 'created_at' ? 'background: linear-gradient(135deg, #6366f1, #8b5cf6);' : '' }}">
                    Newest
                </button>
            </div>
        </div>

        {{-- MEMBERS TABLE --}}
        @if($members->isEmpty())
        <div class="flex flex-col items-center justify-center py-24 bg-white rounded-3xl shadow-sm">
            <div class="w-24 h-24 rounded-full flex items-center justify-center mb-6"
                style="background: linear-gradient(135deg, #eef2ff, #fdf4ff);">
                <svg class="w-12 h-12 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-700">No Members Found</h3>
            <p class="text-slate-400 mt-2 text-sm text-center max-w-xs">
                @if($search)
                No results for "<strong>{{ $search }}</strong>". Try a different search term.
                @else
                No members match the current filter.
                @endif
            </p>
        </div>
        @else
        <div class="bg-white rounded-3xl shadow-md overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="text-left px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Member</th>
                        <th class="text-left px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Email</th>
                        <th class="text-center px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Role</th>
                        <th class="text-center px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Total Loans</th>
                        <th class="text-center px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Active</th>
                        <th class="text-center px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Overdue</th>
                        <th class="text-center px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Status</th>
                        <th class="text-center px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($members as $member)
                    <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                        {{-- Avatar + Name --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold text-white shadow-md"
                                    style="background: linear-gradient(135deg, {{ ['#6366f1','#ec4899','#f59e0b','#10b981','#3b82f6','#8b5cf6','#f97316','#0ea5e9'][$loop->index % 8] }}, {{ ['#8b5cf6','#f43f5e','#ef4444','#14b8a6','#06b6d4','#d946ef','#facc15','#6366f1'][$loop->index % 8] }});">
                                    {{ strtoupper(substr($member->name, 0, 2)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800">{{ $member->name }}</p>
                                    <p class="text-[10px] text-slate-400 uppercase tracking-wide">
                                        Joined {{ $member->created_at->format('M d, Y') }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        {{-- Email --}}
                        <td class="px-6 py-4">
                            <span class="text-sm text-slate-600">{{ $member->email }}</span>
                        </td>

                        {{-- Role --}}
                        <td class="px-6 py-4 text-center">
                            @forelse($member->roles as $role)
                                <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-[10px] font-bold uppercase tracking-wide text-indigo-700 ring-1 ring-indigo-200">
                                    {{ $role->name }}
                                </span>
                            @empty
                                <span class="inline-flex items-center rounded-full bg-red-50 px-3 py-1 text-[10px] font-bold uppercase tracking-wide text-red-700 ring-1 ring-red-200">
                                    No Role
                                </span>
                            @endforelse
                        </td>

                        {{-- Total Loans --}}
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl text-xs font-bold bg-slate-100 text-slate-600">
                                {{ $member->book_loans_count }}
                            </span>
                        </td>

                        {{-- Active Loans --}}
                        <td class="px-6 py-4 text-center">
                            @if($member->active_loans_count > 0)
                            <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-bold text-emerald-700 bg-emerald-100">
                                {{ $member->active_loans_count }}
                            </span>
                            @else
                            <span class="text-xs text-slate-300">—</span>
                            @endif
                        </td>

                        {{-- Overdue --}}
                        <td class="px-6 py-4 text-center">
                            @if($member->overdue_loans_count > 0)
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold text-red-700 bg-red-100 animate-pulse">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ $member->overdue_loans_count }}
                            </span>
                            @else
                            <span class="text-xs text-slate-300">—</span>
                            @endif
                        </td>

                        {{-- Status Badge --}}
                        <td class="px-6 py-4 text-center">
                            @if($member->overdue_loans_count > 0)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider text-red-700 bg-red-50 ring-1 ring-red-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span>
                                Overdue
                            </span>
                            @elseif($member->active_loans_count > 0)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 ring-1 ring-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Active
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider text-slate-500 bg-slate-50 ring-1 ring-slate-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                Idle
                            </span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="px-6 py-4 text-center">
                            @can('view users')
                            <button wire:click="viewMember('{{ $member->id }}')"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 hover:scale-105"
                                style="background: linear-gradient(135deg, #eef2ff, #fdf4ff); color: #6366f1;">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                View
                            </button>
                            @else
                            <button type="button" disabled
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-zinc-400 bg-zinc-100 border border-zinc-200 cursor-not-allowed"
                                title="You do not have permission to view member details">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                No Access
                            </button>
                            @endcan
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $members->links() }}
            </div>
        </div>
        @endif

    </div>{{-- /max-w-7xl --}}

    {{-- VIEW MEMBER DETAIL MODAL  --}}
    @if($showViewModal && $this->viewingMember)
    @php $vm = $this->viewingMember; @endphp
    <div class="fixed inset-0 z-40 flex items-center justify-center p-4" x-data
        x-init="document.body.style.overflow='hidden'"
        x-effect="$wire.showViewModal || (document.body.style.overflow = '')">

        {{-- Backdrop --}}
        <div class="absolute inset-0" style="background: rgba(15,10,40,0.6); backdrop-filter: blur(4px);"
            wire:click="closeViewModal"></div>

        {{-- Modal Panel --}}
        <div class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col"
            style="animation: slideUp 0.3s ease-out;">

            {{-- Gradient header --}}
            <div class="px-8 pt-8 pb-6 flex-shrink-0"
                style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 60%, #db2777 100%);">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-lg font-bold text-indigo-700 bg-white shadow-lg">
                            {{ strtoupper(substr($vm->name, 0, 2)) }}
                        </div>
                        <div>
                            <h2 class="text-xl font-extrabold text-white">{{ $vm->name }}</h2>
                            <p class="text-purple-200 text-sm">{{ $vm->email }}</p>
                            <p class="mt-1 text-xs font-bold uppercase tracking-widest text-purple-100">
                                {{ $vm->roles->pluck('name')->join(', ') ?: 'No Role' }}
                            </p>
                        </div>
                    </div>
                    <button wire:click="closeViewModal"
                        class="text-white/70 hover:text-white transition-colors p-1 rounded-lg hover:bg-white/10">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Mini stats --}}
                <div class="flex gap-4 mt-4">
                    <div class="px-4 py-2 rounded-xl text-center" style="background: rgba(255,255,255,0.15);">
                        <p class="text-lg font-black text-white">{{ $vm->bookLoans->count() }}</p>
                        <p class="text-[10px] text-purple-200 uppercase tracking-wide">Total</p>
                    </div>
                    <div class="px-4 py-2 rounded-xl text-center" style="background: rgba(255,255,255,0.15);">
                        <p class="text-lg font-black text-white">{{ $vm->bookLoans->whereNull('returned_at')->count() }}</p>
                        <p class="text-[10px] text-purple-200 uppercase tracking-wide">Active</p>
                    </div>
                    <div class="px-4 py-2 rounded-xl text-center"
                        style="background: {{ $vm->bookLoans->whereNull('returned_at')->where('due_date', '<', now())->count() > 0 ? 'rgba(239,68,68,0.3)' : 'rgba(255,255,255,0.15)' }};">
                        <p class="text-lg font-black text-white">{{ $vm->bookLoans->whereNull('returned_at')->where('due_date', '<', now())->count() }}</p>
                        <p class="text-[10px] text-purple-200 uppercase tracking-wide">Overdue</p>
                    </div>
                </div>
            </div>

            {{-- Loan history --}}
            <div class="px-8 py-6 overflow-y-auto flex-1">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4">Borrowing History</h3>

                @if($vm->bookLoans->isEmpty())
                <div class="text-center py-8">
                    <p class="text-sm text-slate-400">No borrowing history yet.</p>
                </div>
                @else
                <div class="space-y-3">
                    @foreach($vm->bookLoans as $loan)
                    <div class="flex items-center justify-between p-4 rounded-2xl border border-slate-100 hover:border-indigo-200 transition-colors duration-200
                        {{ !$loan->returned_at && $loan->due_date < now() ? 'bg-red-50 border-red-200' : 'bg-slate-50' }}">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center
                                {{ !$loan->returned_at && $loan->due_date < now() ? 'bg-red-100' : ($loan->returned_at ? 'bg-emerald-100' : 'bg-indigo-100') }}">
                                <svg class="w-5 h-5 {{ !$loan->returned_at && $loan->due_date < now() ? 'text-red-500' : ($loan->returned_at ? 'text-emerald-500' : 'text-indigo-500') }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">{{ $loan->book->title ?? 'Unknown Book' }}</p>
                                <p class="text-[10px] text-slate-400">
                                    Borrowed: {{ $loan->borrowed_at->format('M d, Y') }}
                                    · Due: {{ $loan->due_date->format('M d, Y') }}
                                </p>
                            </div>
                        </div>
                        <div>
                            @if($loan->returned_at)
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[10px] font-bold uppercase text-emerald-700 bg-emerald-100">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Returned {{ $loan->returned_at->format('M d') }}
                            </span>
                            @elseif($loan->due_date < now())
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[10px] font-bold uppercase text-red-700 bg-red-100 animate-pulse">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd" />
                                </svg>
                                Overdue
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[10px] font-bold uppercase text-indigo-700 bg-indigo-100">
                                Borrowed
                            </span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- {{ Footer }} --}}
            <div class="px-8 pb-6 pt-2 flex-shrink-0">
                <button wire:click="closeViewModal"
                    class="w-full py-3 rounded-xl text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-all duration-200">
                    Close
                </button>
            </div>
        </div>
    </div>
    @endif

</div>

<style>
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
</style>
