<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-semibold tracking-tight text-slate-900">Sign in to KontribusiKu</h1>
        <p class="mt-1 text-sm text-slate-500">Enter your account email and password.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <label class="block">
            <span class="app-label mb-1">Email</span>
            <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </label>

        <label class="block">
            <span class="app-label mb-1">Password</span>
            <x-text-input id="password" class="block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </label>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-blue-600 focus:ring-blue-600" name="remember">
                Remember me
            </label>
            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-blue-700 hover:text-blue-900" href="{{ route('password.request') }}">Forgot password?</a>
            @endif
        </div>

        <button type="submit" class="app-button mt-2 w-full">Sign in</button>
    </form>

    @if (Route::has('register'))
        <p class="mt-5 border-t border-slate-200 pt-4 text-center text-sm text-slate-600">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-medium text-blue-700 hover:text-blue-900">Create one</a>
        </p>
    @endif
</x-guest-layout>
