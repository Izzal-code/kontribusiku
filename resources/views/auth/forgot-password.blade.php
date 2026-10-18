<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-semibold tracking-tight text-slate-900">Reset your password</h1>
        <p class="mt-1 text-sm leading-6 text-slate-500">Enter your account email. If email delivery is configured, we will send you a link to reset your password.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <label class="block">
            <span class="app-label mb-1">Email</span>
            <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="email" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </label>
        <div class="flex items-center justify-between gap-3 pt-1">
            <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Back to sign in</a>
            <button type="submit" class="app-button">Send reset link</button>
        </div>
    </form>
</x-guest-layout>
