<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-semibold tracking-tight text-slate-900">Create an account</h1>
        <p class="mt-1 text-sm text-slate-500">Sign up to join a project workspace.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <label class="block">
            <span class="app-label mb-1">Full name</span>
            <x-text-input id="name" class="block w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </label>

        <label class="block">
            <span class="app-label mb-1">Email</span>
            <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </label>

        <label class="block">
            <span class="app-label mb-1">Password</span>
            <x-text-input id="password" class="block w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </label>

        <label class="block">
            <span class="app-label mb-1">Confirm password</span>
            <x-text-input id="password_confirmation" class="block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </label>

        <button type="submit" class="app-button w-full">Create account</button>
    </form>

    <p class="mt-5 border-t border-slate-200 pt-4 text-center text-sm text-slate-600">
        Already have an account?
        <a href="{{ route('login') }}" class="font-medium text-blue-700 hover:text-blue-900">Sign in</a>
    </p>
</x-guest-layout>
