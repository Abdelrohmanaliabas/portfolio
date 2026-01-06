<x-admin.layouts.app>
    <div class="mx-auto max-w-md">
        <div class="glass rounded-3xl p-8">
            <h1 class="text-2xl font-semibold">Login</h1>
            <p class="mt-2 text-sm text-stone-700 dark:text-stone-300">Sign in with your admin account.</p>

            <form class="mt-6 space-y-4" method="post" action="{{ route('admin.login.store') }}">
                @csrf

                <div>
                    <label class="label" for="email">Email</label>
                    <input id="email" name="email" type="email" class="input" value="{{ old('email') }}" />
                    @error('email') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="label" for="password">Password</label>
                    <input id="password" name="password" type="password" class="input" />
                    @error('password') <p class="error">{{ $message }}</p> @enderror
                </div>

                <button class="primary-button w-full" type="submit">Sign in</button>
            </form>
        </div>
    </div>
</x-admin.layouts.app>
