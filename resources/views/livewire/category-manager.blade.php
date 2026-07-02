<div class="min-h-screen" style="background: linear-gradient(135deg, #f0f4ff 0%, #fdf0ff 50%, #fff0f6 100%);">

    <div class="max-w-7xl mx-auto p-6 space-y-8">
        @if($flashMessage)
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3500)"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-3"
            x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-3"
            class="relative z-30 flex items-center gap-3 px-5 py-4 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-900 shadow-sm"
            role="status" aria-live="polite">
            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </span>
            <p class="text-sm font-semibold">{{ $flashMessage }}</p>
            <button type="button" class="ml-auto rounded-lg p-1.5 text-emerald-700 hover:bg-emerald-100 hover:text-emerald-900"
                x-on:click="show = false" aria-label="Close message">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        @endif

        {{-- HERO SECTION --}}
        <div class="relative mb-4 overflow-hidden rounded-3xl p-8 text-white shadow-2xl"
            style="background: linear-gradient(135deg, #0a0653 0%, #3c187c 40%, #2e0317 100%);">

            <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <div class="p-2 rounded-xl bg-white/20 backdrop-blur-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-purple-200 uppercase tracking-widest">Library Management</span>
                    </div>
                    <h1 class="text-4xl font-extrabold tracking-tight drop-shadow">Book Category</h1>
                    <p class="mt-2 text-purple-100 max-w-md text-sm leading-relaxed">
                        Organize your entire library collection with rich, searchable categories. Add, edit and manage genres instantly.
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    {{-- total categories --}}
                    <div class="px-5 py-4 rounded-2xl text-center min-w-[100px]"
                        style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px);">
                        <p class="text-3xl font-black text-white">{{ $totalCategories }}</p>
                        <p class="text-xs text-purple-200 mt-1 font-semibold uppercase tracking-wide">Categories</p>
                    </div>
                    <div class="px-5 py-4 rounded-2xl text-center min-w-[100px]"
                        style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px);">
                        <p class="text-3xl font-black text-white">{{ $totalBooks }}</p>
                        <p class="text-xs text-purple-200 mt-1 font-semibold uppercase tracking-wide">Total Books</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- SEARCH, SORT & ACTIONS--}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex flex-wrap items-center gap-4">
                {{-- Search Input --}}
                <div class="relative w-full max-w-md">

                    <!-- Search Icon -->
                    <svg class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                    </svg>
                    
                    <!-- Input -->
                    <input
                     wire:model.live.debounce.300ms="search"
                     type="text"
                     placeholder="Search categories..."
                     class="w-full h-14 rounded-full
                        border border-gray-200
                        bg-white
                        pl-14 pr-14
                        text-base text-gray-700
                         placeholder:text-gray-400
                        shadow-md
                        focus:outline-none
                        focus:ring-2
                         focus:ring-indigo-500
                         focus:border-indigo-500
                        transition-all duration-300"
                    />

                   <!-- Clear Button -->
                    @if($search)
                    <button wire:click="$set('search','')" class="absolute right-5 top-1/2 -translate-y-1/2
                                    flex items-center justify-center
                                    w-8 h-8 rounded-full
                                    bg-gray-100
                                    hover:bg-gray-200
                                    transition">
                    
                        <svg class="w-4 h-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    @endif
                    </div>
                {{-- Sort Buttons Group --}}
                <div class="flex items-center gap-1 bg-white rounded-2xl shadow-sm p-1 border border-zinc-200">
                    <button wire:click="setSortBy('name')"
                        class="px-4 py-1.5 rounded-xl text-xs font-bold transition-all duration-200 {{ $sortBy === 'name' ? 'text-white shadow-sm' : 'text-zinc-600 hover:text-indigo-600' }}"
                        style="{{ $sortBy === 'name' ? 'background: linear-gradient(135deg, #6366f1, #8b5cf6);' : '' }}">
                        A to Z
                    </button>
                    <button wire:click="setSortBy('created_at')"
                        class="px-4 py-1.5 rounded-xl text-xs font-bold transition-all duration-200 {{ $sortBy === 'created_at' ? 'text-white shadow-sm' : 'text-zinc-600 hover:text-indigo-600' }}"
                        style="{{ $sortBy === 'created_at' ? 'background: linear-gradient(135deg, #6366f1, #8b5cf6);' : '' }}">
                        Newest
                    </button>
                </div>
            </div>

            {{-- Add Action Button --}}
            @role('user')
            @else
            @can('create categories')
            <button wire:click="openCreateModal"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white shadow-md hover:shadow-lg transition-all duration-200 hover:scale-[1.02]"
                style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Category
            </button>
            @else
            <button type="button" disabled
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-zinc-400 bg-zinc-100 border border-zinc-200 cursor-not-allowed"
                title="You do not have permission to create categories">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Category
            </button>
            @endcan
            @endrole


        </div>

        {{-- CATEGORY LIST TABLE --}}
        @if($categories->isEmpty())
        <div class="flex flex-col items-center justify-center py-24 bg-white rounded-2xl border border-zinc-200 shadow-sm">
            <div class="w-16 h-16 rounded-full flex items-center justify-center mb-4 bg-indigo-50 border border-indigo-100">
                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
            </div>
            <h3 class="text-lg font-bold text-zinc-900">No Categories Found</h3>
            <p class="text-zinc-500 mt-1 text-sm text-center max-w-xs">
                @if($search)
                No results for "<strong>{{ $search }}</strong>". Try a different search term.
                @else
                Get started by adding your first book category!
                @endif
            </p>
            @if(!$search)
            
            @role('user')
            @else
            @can('create categories')
            <flux:button wire:click="openCreateModal" variant="primary" size="sm" class="mt-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold">
                + Add First Category
            </flux:button>
            @else
            <flux:button variant="ghost" size="sm" class="mt-4 text-zinc-400 cursor-not-allowed" disabled>
                No permission to add categories
            </flux:button>
            @endcan
            @endrole


            @endif
        </div>
        @else
        <div class="bg-off-100 rounded-2xl border border-zinc-200/80 shadow-sm overflow-hidden p-6">
            
            <flux:table>
                <flux:table.columns>
                    <flux:table.column> <span class="font-bold  text-black">Category Name </span></flux:table.column>
                    <flux:table.column> <span class="font-bold  text-black">Quantity of Books </span></flux:table.column>
                    <flux:table.column> <span class="font-bold text-black">Description </span></flux:table.column>
                    <flux:table.column> <span class="font-bold text-black">Actions</span></flux:table.column>
                </flux:table.columns>

                <flux:table.rows>
                    @foreach($categories as $cat)
                    <flux:table.row :key="$cat->id" class="hover:bg-zinc-50/50 transition-all duration-150">
                        
                        {{-- Name --}}
                        <flux:table.cell>
                            <span class="font-bold text-black text-sm">{{ $cat->name }}</span>
                        </flux:table.cell>

                        {{-- Quantity of Book --}}
                        <flux:table.cell>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                {{ $cat->books_count }} {{ Str::plural('book', $cat->books_count) }}
                            </span>
                        </flux:table.cell>

                        {{-- Description --}}
                        <flux:table.cell class="max-w-xs truncate text-zinc-700 font-medium" title="{{ $cat->description }}">
                            {{ $cat->description ?: 'No description provided.' }}
                        </flux:table.cell>

                        {{-- Actions --}}
                        <flux:table.cell align="end">
                            <div class="flex flex-wrap items-center justify-end gap-2">

                                @can('view books')
                                <a href="{{ route('category.collection', $cat) }}" wire:navigate
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-purple-200 bg-purple-50 px-3 py-1.5 text-xs font-bold text-purple-700 shadow-sm transition-colors hover:border-purple-300 hover:bg-purple-100"
                                    title="Open collection">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                    Collection
                                </a>
                                @else
                                <button type="button" disabled
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-1.5 text-xs font-bold text-zinc-400 cursor-not-allowed"
                                    title="You do not have permission to view books">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                    Collection
                                </button>
                                @endcan

                                @role('user')
                                @else
                                @can('edit categories')
                                <button wire:click="openEditModal('{{ $cat->id }}')" 
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-bold text-indigo-700 shadow-sm transition-colors hover:border-indigo-300 hover:bg-indigo-100"
                                    title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                    </svg>
                                    Edit
                                </button>
                                @else
                                <button type="button" disabled
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-1.5 text-xs font-bold text-zinc-400 cursor-not-allowed"
                                    title="You do not have permission to edit categories">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                    </svg>
                                    Edit
                                </button>
                                @endcan
                                @endrole


                                @role('user')
                                @else
                                @can('delete categories')
                                <button wire:click="confirmDelete('{{ $cat->id }}')" 
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700 shadow-sm transition-colors hover:border-red-300 hover:bg-red-100"
                                    title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                    </svg>
                                    Delete
                                </button>
                                @else
                                <button type="button" disabled
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-1.5 text-xs font-bold text-zinc-400 cursor-not-allowed"
                                    title="You do not have permission to delete categories">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                    </svg>
                                    Delete
                                </button>
                                @endcan
                                @endrole

                                
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>

            {{-- Pagination --}}
            <div class="mt-6 border-t border-zinc-100 pt-4">
                {{ $categories->links() }}
            </div>
        </div>
        @endif

    </div>

    {{-- {{CREATE / EDIT MODAL}} --}}
    @if($showModal)
    <div class="fixed inset-0 z-40 flex items-start justify-center overflow-y-auto p-4 sm:items-center" x-data
        x-init="document.body.style.overflow='hidden'"
        x-effect="$wire.showModal || (document.body.style.overflow = '')">

        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" wire:click="closeModal"></div>

        {{-- Modal Panel --}}
        <div class="relative flex max-h-[calc(100vh-2rem)] w-full max-w-lg flex-col overflow-hidden bg-white rounded-2xl shadow-xl border border-zinc-200"
            style="animation: slideUp 0.3s ease-out;">
            
            {{-- Header --}}
            <div class="flex flex-shrink-0 items-center justify-between border-b border-zinc-100 px-6 py-5">
                <div>
                    <h2 class="text-lg font-bold text-zinc-900">
                        {{ $isEditing ? 'Edit Category' : 'New Category' }}
                    </h2>
                    <p class="text-xs text-zinc-500 mt-1">
                        {{ $isEditing ? 'Update the category name and description.' : 'Fill in the details to create a new category.' }}
                    </p>
                </div>
                <button wire:click="closeModal"
                    class="text-zinc-400 hover:text-zinc-500 transition-colors p-1.5 rounded-lg hover:bg-zinc-50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Form body --}}
            <div class="flex-1 overflow-y-auto p-6 space-y-5">
                {{-- Name --}}
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5" for="cat-name">
                        Category Name <span class="text-red-500">*</span>
                    </label>
                    <input wire:model="name" type="text" id="cat-name" maxlength="15"
                        placeholder="e.g. Sci-Fi, History, Romance..."
                        class="w-full px-3.5 py-2 rounded-lg border border-zinc-300 text-zinc-900 text-sm font-medium placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:border-transparent transition-all" />
                    @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5" for="cat-desc">
                        Description
                        <span class="ml-1 text-xs font-normal text-zinc-400">(optional)</span>
                    </label>
                    <textarea wire:model="description" id="cat-desc" rows="3"
                        placeholder="Briefly describe what kind of books belong to this category..."
                        class="w-full px-3.5 py-2 rounded-lg border border-zinc-300 text-zinc-900 text-sm font-medium placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:border-transparent transition-all resize-none"></textarea>
                    @error('description')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Preview slug --}}
                @if($name)
                <div class="flex items-center gap-2 px-4 py-3 rounded-lg bg-zinc-50 border border-zinc-150">
                    <svg class="w-4 h-4 text-zinc-400 flex-shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                    </svg>
                    <p class="text-xs text-zinc-600 font-mono">Slug Preview: <span class="font-bold">/{{
                            \Illuminate\Support\Str::slug($name) }}</span></p>
                </div>
                @endif
            </div>

            {{-- Footer --}}
            <div class="flex flex-shrink-0 items-center justify-end gap-2 border-t border-zinc-100 bg-zinc-50 px-6 py-4">
                <button type="button" wire:click="closeModal"
                    class="inline-flex items-center justify-center rounded-lg border border-zinc-300 bg-white px-4 py-2 text-sm font-bold text-zinc-700 shadow-sm transition-colors hover:bg-zinc-100 hover:text-zinc-900">
                    Cancel
                </button>
                @can($isEditing ? 'edit categories' : 'create categories')
                <button type="button" wire:click="save"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-bold text-green-600 shadow-sm transition-colors hover:bg-indigo-700">
                    {{ $isEditing ? 'Save Changes' : 'Create Category' }}
                </button>
                @else
                <button type="button"
                    class="inline-flex items-center justify-center rounded-lg border border-zinc-200 bg-zinc-100 px-4 py-2 text-sm font-bold text-zinc-400 cursor-not-allowed"
                    disabled>
                    No permission
                </button>
                @endcan
            </div>
        </div>
    </div>
    @endif

    {{-- DELETE CONFIRM MODAL --}}
    @if($showDeleteConfirm)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" wire:click="cancelDelete"></div>
        <div class="relative w-full max-w-sm bg-white rounded-2xl shadow-xl overflow-hidden border border-zinc-200"
            style="animation: slideUp 0.2s ease-out;">
            <div class="p-6 text-center">
                <div class="w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3 bg-red-50 border border-red-100">
                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
                <h3 class="text-base font-bold text-zinc-900">Delete Category?</h3>
                <p class="mt-1 text-xs text-zinc-500">This action cannot be undone. Books in this category may be affected.</p>
                <div class="mt-5 flex gap-2 justify-center">
                    <button type="button" wire:click="cancelDelete"
                        class="inline-flex items-center justify-center rounded-lg border border-zinc-300 bg-white px-4 py-2 text-sm font-bold text-zinc-700 shadow-sm transition-colors hover:bg-zinc-100 hover:text-zinc-900">
                        Cancel
                    </button>
                    @can('delete categories')
                    <button type="button" wire:click="deleteCategory"
                        class="inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-bold text-red-900 shadow-sm transition-colors hover:bg-red-700">
                        Delete
                    </button>
                    @else
                    <button type="button"
                        class="inline-flex items-center justify-center rounded-lg border border-zinc-200 bg-zinc-100 px-4 py-2 text-sm font-bold text-zinc-400 cursor-not-allowed"
                        disabled>
                        No permission
                    </button>
                    @endcan
                </div>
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
