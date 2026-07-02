

<div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 overflow-hidden" wire:poll.10s>
    <div class="border-b border-slate-200 px-6 py-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-slate-900">Overdue book loans</h2>
            <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">See All</a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    {{-- <th class="px-6 py-3 text-left text-xs font-semibold text-slate-700">ID</th> --}}
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-700">Member</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-700">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-700">Overdue</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-700">Return date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($overdueLoans as $loan)
                    <tr class="hover:bg-slate-50">
                        {{-- <td class="px-6 py-4 text-sm text-slate-900">{{ $loan->id }}</td> --}}
                        <td class="px-6 py-4 text-sm text-slate-900">{{ $loan->user->name ?? 'Unknown' }}</td>
                        <td class="px-6 py-4 text-sm text-slate-900">{{ Str::limit($loan->book->title ?? 'Unknown Book', 20) }}</td>
                        <td class="px-6 py-4 text-sm text-slate-900">{{ Carbon\Carbon::parse($loan->due_date)->diffForHumans() }}</td>
                        <td class="px-6 py-4 text-sm text-slate-900">{{ Carbon\Carbon::parse($loan->due_date)->format('M jS, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-sm text-center text-slate-500">
                            No overdue books!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
