<x-layouts::app :title="__('Borrowed Book')">
    @can('view own book loans')
        <livewire:borrowing-books />
    @else
        <div class="min-h-screen flex items-center justify-center bg-zinc-50 px-6">
            <div class="w-full max-w-md rounded-2xl border border-zinc-200 bg-white p-8 text-center shadow-sm">
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-zinc-100 text-zinc-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h1 class="text-lg font-bold text-zinc-900">No Permission</h1>
                <p class="mt-2 text-sm text-zinc-500">Only library members can view their borrowed book details.</p>
            </div>
        </div>
    @endcan
</x-layouts::app>
