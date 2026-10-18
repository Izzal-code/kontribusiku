<section class="space-y-6">
    <header>
        <h2 class="app-section-title text-red-800">Delete account</h2>

        <p class="mt-1 text-sm text-slate-600">Deleting your account cannot be undone. Make sure you no longer need this account before continuing.</p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Delete account</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-semibold text-slate-900">Permanently delete your account?</h2>

            <p class="mt-1 text-sm text-slate-600">All access to this account will be removed. Enter your password to confirm.</p>

            <div class="mt-6">
                <x-input-label for="password" value="Password" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4"
                    placeholder="Enter password"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Cancel
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    Delete permanently
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
