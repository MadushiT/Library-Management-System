<x-layouts::auth :title="__('Welcome Back')">
    <div class="grid gap-6">
        <div class="space-y-4 text-center">
            <flux:heading size="2xl">{{ __('Welcome back') }}</flux:heading>
            <flux:text class="text-zinc-600 dark:text-zinc-400">
                {{ __('Sign in to access your library dashboard and manage books, categories, borrowers, and loans.') }}
            </flux:text>
        </div>

        <x-auth-session-status class="text-center" :status="session('status')" />

        <x-passkey-verify />

        <form method="POST" action="{{ route('login.store') }}" class="grid gap-4">
            @csrf

            <flux:input
                name="email"
                :label="__('Email address')"
                type="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="email"
                placeholder="email@example.com"
            />

            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('Password')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Password')"
                    viewable
                />

                @if (Route::has('password.request'))
                    <flux:link class="absolute top-0 text-sm end-0" :href="route('password.request')" wire:navigate>
                        {{ __('Forgot your password?') }}
                    </flux:link>
                @endif
            </div>

            <flux:checkbox name="remember" :label="__('Remember me')" :checked="old('remember')" />

            <flux:button variant="primary" type="submit" class="w-full py-3">
                {{ __('Log in') }}
            </flux:button>
        </form>

        <div class="text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Need an account?') }}</span>
            @if (Route::has('register'))
                <flux:link :href="route('register')" wire:navigate>{{ __('Create one') }}</flux:link>
            @endif
        </div>
    </div>
</x-layouts::auth>
