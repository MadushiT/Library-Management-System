<div class="min-h-screen" style="background: linear-gradient(135deg, #f0f4ff 0%, #fdf0ff 50%, #fff0f6 100%);">
    <div class="max-w-7xl mx-auto p-6 space-y-8">
        {{-- Category Header --}}
        <div class="relative mb-4 overflow-hidden rounded-3xl p-8 text-white shadow-2xl"
            style="background: linear-gradient(135deg, #0a0653 0%, #3c187c 40%, #2e0317 100%);">
            <div class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <div class="p-2 rounded-xl bg-white/20 backdrop-blur-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-purple-200 uppercase tracking-widest">Book Collection</span>
                    </div>
                    <h1 class="text-4xl font-extrabold tracking-tight drop-shadow">{{ $category->name }}</h1>
                    <p class="mt-2 text-purple-100 max-w-md text-sm leading-relaxed">
                        {{ $category->description ?: 'Books available in this category.' }}
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="px-5 py-4 rounded-2xl text-center min-w-[100px]"
                        style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px);">
                        <p class="text-3xl font-black text-white">{{ $category->books->count() }}</p>
                        <p class="text-xs text-purple-200 mt-1 font-semibold uppercase tracking-wide">Books</p>
                    </div>
                    <a href="{{ route('category') }}" wire:navigate
                        class="inline-flex items-center gap-1.5 rounded-xl bg-white/15 px-4 py-2 text-xs font-bold text-white ring-1 ring-white/20 transition hover:bg-white/20">
                        Back
                    </a>
                </div>
            </div>
        </div>

        {{-- Flash messages & errors --}}
        @if(session('message'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-900 shadow-sm">
                {{ session('message') }}
            </div>
        @endif
        @if(session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-semibold text-red-900 shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        {{-- Books Empty State --}}
        @if($category->books->isEmpty())
            <div class="flex flex-col items-center justify-center rounded-2xl border border-zinc-200 bg-white py-24 shadow-sm">
                <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full border border-indigo-100 bg-indigo-50">
                    <svg class="h-8 w-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-zinc-900">No Books Found</h2>
                <p class="mt-1 text-sm text-zinc-500">This category does not have books yet.</p>
            </div>
        @else
            {{-- Books Grid --}}
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($category->books as $book)
                    <article class="flex min-h-[300px] flex-col rounded-2xl border border-zinc-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-purple-200 hover:shadow-lg">
                        <div class="flex gap-4">
                            <div class="h-32 w-24 flex-shrink-0 overflow-hidden rounded-xl border border-zinc-200 shadow-sm bg-zinc-150 relative group">
                                @if($book->book_img)
                                    <img src="{{ asset($book->book_img) }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105" alt="{{ $book->title }} cover" loading="lazy" />
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-[10px] font-black text-indigo-700 bg-gradient-to-br from-indigo-50 to-purple-50">
                                        BOOK
                                    </div>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="mb-2 flex flex-wrap items-center gap-1.5">
                                    @if($book->quantity > 2)
                                        <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-black uppercase tracking-wide text-emerald-700 ring-1 ring-emerald-200">
                                            Available
                                        </span>
                                    @elseif($book->quantity > 0)
                                        <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-black uppercase tracking-wide text-amber-700 ring-1 ring-amber-200 animate-pulse">
                                            Low Stock
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-red-50 px-2.5 py-1 text-[10px] font-black uppercase tracking-wide text-red-700 ring-1 ring-red-200">
                                            Out of Stock
                                        </span>
                                    @endif
                                    <span class="text-[11px] font-bold text-zinc-400">{{ $book->quantity }} left</span>
                                </div>
                                <h2 class="line-clamp-2 text-base font-black text-zinc-900">{{ $book->title }}</h2>
                                <p class="mt-1 truncate text-xs font-semibold text-zinc-500">by {{ $book->auther_name }}</p>
                                <p class="mt-3 text-sm font-black text-purple-700">Rs. {{ number_format($book->price, 2) }}</p>
                            </div>
                        </div>

                        @if($book->description)
                            <p class="mt-4 line-clamp-3 text-xs leading-relaxed text-zinc-500">{{ $book->description }}</p>
                        @endif

                        @role('user')
                            <div class="mt-auto pt-5">
                                @if($book->quantity > 0)
                                    @if(in_array($book->id, $cart))
                                        <button type="button" wire:click="removeFromCart('{{ $book->id }}')"
                                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-50 border border-indigo-200 px-5 py-3 text-sm font-black text-indigo-700 shadow-sm transition hover:bg-red-50 hover:text-red-700 hover:border-red-200 group">
                                            <svg class="h-4 w-4 text-indigo-600 group-hover:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                            </svg>
                                            <svg class="h-4 w-4 text-red-600 hidden group-hover:block" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            <span class="group-hover:hidden">In Cart</span>
                                            <span class="hidden group-hover:inline">Remove</span>
                                        </button>
                                    @else
                                        <button type="button" wire:click="addToCart('{{ $book->id }}')"
                                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-black px-5 py-3 text-sm font-black text-white shadow-lg transition hover:bg-zinc-800 focus:outline-none focus:ring-4 focus:ring-zinc-300">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                            </svg>
                                            Borrow Book
                                        </button>
                                    @endif
                                @else
                                    <button type="button" disabled
                                        class="inline-flex w-full items-center justify-center rounded-xl bg-zinc-100 px-5 py-3 text-sm font-black text-zinc-400">
                                        Not Available
                                    </button>
                                @endif
                            </div>
                        @endrole
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Floating Cart Button --}}
    @role('user')
        @if(count($cart) > 0)
            <button wire:click="toggleCart" 
                class="fixed bottom-6 right-6 z-40 flex items-center justify-center gap-2 rounded-full px-6 py-4 text-white shadow-2xl transition hover:scale-105 hover:shadow-indigo-500/30"
                style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 50%, #3730a3 100%); border: 1px solid rgba(255, 255, 255, 0.2);">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                </svg>
                <span class="font-black text-sm">Borrow Cart</span>
                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-white text-xs font-black text-indigo-700 animate-pulse">
                    {{ count($cart) }}
                </span>
            </button>
        @endif

        {{-- Slide-over Cart Drawer --}}
        @if($showCart)
            <div class="fixed inset-0 z-50 overflow-hidden" aria-labelledby="slide-over-title" role="dialog" aria-modal="true">
                <div class="absolute inset-0 overflow-hidden">
                    <!-- Backdrop -->
                    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" 
                         wire:click="toggleCart"
                         style="animation: fadeIn 0.2s ease-out;"></div>

                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                        <!-- Drawer Panel -->
                        <div class="pointer-events-auto w-screen max-w-md transform bg-white shadow-2xl border-l border-zinc-200 transition-all flex flex-col"
                             style="animation: slideInRight 0.3s cubic-bezier(0.16, 1, 0.3, 1);">
                            <div class="flex h-full flex-col bg-white py-6 shadow-xl overflow-hidden">
                                <!-- Header -->
                                <div class="px-6 border-b border-zinc-100 pb-5">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <h2 class="text-xl font-black text-zinc-900" id="slide-over-title">Borrow Cart</h2>
                                            <p class="text-xs text-zinc-500 mt-1">Review the books you've selected to borrow.</p>
                                        </div>
                                        <div class="ml-3 flex h-7 items-center">
                                            <button type="button" wire:click="toggleCart" 
                                                    class="rounded-xl bg-zinc-50 p-2 text-zinc-400 hover:text-zinc-500 hover:bg-zinc-100 transition">
                                                <span class="sr-only">Close panel</span>
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Cart Items -->
                                <div class="relative mt-6 flex-1 px-6 overflow-y-auto">
                                    @if(empty($cart))
                                        <div class="flex flex-col items-center justify-center py-20 text-center">
                                            <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-indigo-50 text-indigo-600">
                                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                        d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                                                </svg>
                                            </div>
                                            <h3 class="text-sm font-bold text-zinc-900">Your cart is empty</h3>
                                            <p class="mt-1 text-xs text-zinc-500">Go back and select some books to borrow.</p>
                                        </div>
                                    @else
                                        <ul role="list" class="-my-6 divide-y divide-zinc-100">
                                            @foreach($this->cartBooks as $book)
                                                <li class="flex py-6 transition hover:bg-zinc-50/50 rounded-xl px-2">
                                                    <div class="h-24 w-16 flex-shrink-0 overflow-hidden rounded-lg border border-zinc-200 shadow-sm bg-zinc-100">
                                                        @if($book->book_img)
                                                            <img src="{{ asset($book->book_img) }}" class="h-full w-full object-cover" alt="{{ $book->title }}" />
                                                        @else
                                                            <div class="flex h-full w-full items-center justify-center text-[10px] font-black text-indigo-700 bg-indigo-50">BOOK</div>
                                                        @endif
                                                    </div>

                                                    <div class="ml-4 flex flex-1 flex-col">
                                                        <div>
                                                            <div class="flex justify-between text-base font-bold text-zinc-900">
                                                                <h3 class="line-clamp-2 text-sm font-bold text-zinc-800">{{ $book->title }}</h3>
                                                            </div>
                                                            <p class="mt-1 text-xs text-zinc-500">by {{ $book->auther_name }}</p>
                                                            <p class="mt-2 text-xs font-semibold text-purple-700">Rs. {{ number_format($book->price, 2) }}</p>
                                                        </div>
                                                        <div class="flex flex-1 items-end justify-between text-xs">
                                                            <span class="text-zinc-400 font-medium">1 Unit</span>
                                                            <div class="flex">
                                                                <button type="button" wire:click="removeFromCart('{{ $book->id }}')" 
                                                                        class="font-black text-red-600 hover:text-red-500 flex items-center gap-1 bg-red-50 hover:bg-red-100 px-2.5 py-1.5 rounded-lg border border-red-100 transition">
                                                                    Remove
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>

                                <!-- Footer -->
                                @if(!empty($cart))
                                    <div class="border-t border-zinc-100 px-6 pt-6 space-y-4">
                                        <div class="flex justify-between text-base font-bold text-zinc-900">
                                            <p class="text-sm">Total Books</p>
                                            <p class="text-lg font-black text-purple-700">{{ count($cart) }}</p>
                                        </div>
                                        <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-3.5 flex gap-2">
                                            <svg class="w-5 h-5 text-indigo-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <div>
                                                <p class="text-xs font-bold text-indigo-950">Loan Period: 14 Days</p>
                                                <p class="text-[11px] text-indigo-700 mt-0.5">Please ensure all borrowed books are returned by their due date to avoid fines.</p>
                                            </div>
                                        </div>
                                        <div class="pt-2">
                                            <button wire:click="borrowCartBooks" 
                                                    class="flex w-full items-center justify-center gap-2 rounded-xl px-5 py-3.5 text-sm font-black text-white shadow-lg transition hover:bg-zinc-800 focus:outline-none focus:ring-4 focus:ring-zinc-300"
                                                    style="background: linear-gradient(135deg, #1e1b4b 0%, #0f172a 100%);">
                                                <span wire:loading.remove wire:target="borrowCartBooks">Confirm Borrowing</span>
                                                <span wire:loading wire:target="borrowCartBooks" class="flex items-center gap-2">
                                                    <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                    Processing...
                                                </span>
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endrole

    {{-- Animations CSS --}}
    <style>
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
            }
            to {
                transform: translateX(0);
            }
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
    </style>
</div>
