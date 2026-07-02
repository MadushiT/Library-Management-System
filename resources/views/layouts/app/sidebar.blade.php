<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen m-0 bg-[#fdf8f2] text-[#3d2b1f]">

    <flux:sidebar sticky collapsible="mobile" class="border-e border-indigo-300 flex flex-col p-0"
        style="background: linear-gradient(180deg, #f4e39fff 0%, #544c29ff 40%, #564608ff 100%);">

        <!-- Top Logo -->
        <div class="flex-shrink-0 ">
            <a href="{{ route('dashboard') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-12 w-auto object-contain" />
            </a>
        </div>

        {{-- Admin profile card --}}
        <div class="flex-shrink-0 mx-2 mb-3 p-2">
            <div class="flex items-center gap-3">
                <div class="relative flex-shrink-0">
                    <img src="{{ asset('images/librarian_avatar.png') }}" alt="{{ auth()->user()->name }}"
                        class="w-10 h-10 rounded-full object-cover ring-2 ring-offset-2 ring-indigo-300"
                        style="ring-offset-color: transparent;" />
                    <span
                        class="absolute bottom-0 right-0 h-2.5 w-2.5 rounded-full bg-emerald-400 border-2 border-indigo-900"></span>
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] uppercase tracking-[0.12em] text-indigo-200">
                        {{ auth()->user()->roles->pluck('name')->map(fn ($role) => ucfirst($role))->join(', ') ?: 'No role assigned' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- ===== NAVIGATION ===== --}}
        <flux:sidebar.nav class="flex-1 px-2">
            <div class="mb-2 px-2">
                <p class="text-xs font-bold uppercase tracking-widest text-indigo-400"></p>
                <p></p>
            </div>

            <flux:sidebar.group class="grid gap-1">
                <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')"
                    wire:navigate
                    class="rounded-xl font-medium text-indigo-100 hover:bg-white/10 [&.active]:bg-white/20 [&.active]:text-white">
                    {{ __('Dashboard') }}
                </flux:sidebar.item>

                <flux:sidebar.item icon="tag" :href="route('category')" :current="request()->routeIs('category')"
                    wire:navigate
                    class="rounded-xl font-medium text-indigo-100 hover:bg-white/10 [&.active]:bg-white/20 [&.active]:text-white">
                    {{ __('Category') }}
                </flux:sidebar.item>

                {{-- <flux:sidebar.item icon="book-open-text" :href="route('collect-book')"
                    :current="request()->routeIs('collect-book')" wire:navigate
                    class="rounded-xl font-medium text-indigo-100 hover:bg-white/10 [&.active]:bg-white/20 [&.active]:text-white">
                    {{ __('Collect_Book') }}
                </flux:sidebar.item> --}}

                @role('user')
                @else
                @can('view book loans')
                    <flux:sidebar.item icon="book-open-text" :href="route('collect-book')"
                        :current="request()->routeIs('collect-book')" wire:navigate
                        class="rounded-xl font-medium text-indigo-100 hover:bg-white/10 [&.active]:bg-white/20 [&.active]:text-white">
                        {{ __('Collect Book') }}
                    </flux:sidebar.item>
                @endcan
                @endrole

                @role('user')
                    @can('view own book loans')
                        <flux:sidebar.item icon="book-open-text" :href="route('borrowed-book')"
                            :current="request()->routeIs('borrowed-book', 'borrowed-books', 'borrowing-books')" wire:navigate
                            class="rounded-xl font-medium text-indigo-100 hover:bg-white/10 [&.active]:bg-white/20 [&.active]:text-white">
                            {{ __('Borrowed Book') }}
                        </flux:sidebar.item>
                    @endcan
                @endrole

                @can('view users')
                    <flux:sidebar.item icon="users" :href="route('borrower')" :current="request()->routeIs('borrower')"
                        wire:navigate
                        class="rounded-xl font-medium text-indigo-100 hover:bg-white/10 [&.active]:bg-white/20 [&.active]:text-white">
                        {{ __('Members') }}
                    </flux:sidebar.item>
                @endcan

            </flux:sidebar.group>
        </flux:sidebar.nav>

        <flux:spacer />

        {{-- ===== HELP SECTION ===== --}}
        <div class="flex-shrink-0 mx-3 mb-3">

            {{-- Help Card --}}
                <a href="#"
                    class="flex items-center justify-center gap-1.5 w-full rounded-xl py-2 text-xs font-bold text-indigo-900 transition-all duration-200 hover:opacity-90"
                    style="background: linear-gradient(135deg, #a5f3fc, #818cf8);">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    Get Support
                </a>
            </div>


        {{-- ===== USER MENU (desktop) ===== --}}
        <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />

    </flux:sidebar>

    {{-- ===== MOBILE HEADER ===== --}}
    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />

        <flux:dropdown position="top" align="end">
            <flux:profile :initials="auth()->user()->initials()" icon-trailing="chevron-down" />

            <flux:menu>
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <flux:avatar :name="auth()->user()->name" :initials="auth()->user()->initials()" />
                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                        {{ __('Settings') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle"
                        class="w-full cursor-pointer" data-test="logout-button">
                        {{ __('Log out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    {{ $slot }}

    @persist('toast')
    <flux:toast.group>
        
        <flux:toast />
    </flux:toast.group>
    @endpersist

    @fluxScripts
</body>

</html>
