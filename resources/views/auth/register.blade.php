<x-layouts.app title="Register">

    <div class="flex min-h-[calc(100vh-12rem)] items-center justify-center py-8">
        <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Register</h1>
            <p class="mt-2 text-sm text-slate-600">Create an account to get started.</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf

                <x-form-input
                    name="name"
                    label="Full Name"
                    placeholder="e.g. John Doe"
                    required
                    autofocus
                />

                <x-form-input
                    name="email"
                    label="Email Address"
                    type="email"
                    placeholder="e.g. john@example.com"
                    required
                />

                <x-form-input
                    name="password"
                    label="Password"
                    type="password"
                    placeholder="Minimum 8 characters"
                    required
                />

                <x-form-input
                    name="password_confirmation"
                    label="Confirm Password"
                    type="password"
                    placeholder="Re-enter your password"
                    required
                />

                <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Register</button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Already have an account? <a href="{{ route('login') }}" class="font-semibold text-blue-700 hover:text-blue-800 hover:underline">Login here</a>
            </p>
        </div>
        </div>
    </div>

</x-layouts.app>
