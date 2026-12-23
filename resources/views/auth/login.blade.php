<x-layouts.app title="Login">

    <div class="flex min-h-[calc(100vh-12rem)] items-center justify-center py-8">
        <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Login</h1>
            <p class="mt-2 text-sm text-slate-600">Sign in to manage your institute.</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf

                <x-form-input
                    name="email"
                    label="Email Address"
                    type="email"
                    placeholder="e.g. user@example.com"
                    required
                    autofocus
                />

                <x-form-input
                    name="password"
                    label="Password"
                    type="password"
                    placeholder="Enter your password"
                    required
                />

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="remember" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-2 focus:ring-blue-500" @checked(old('remember'))>
                    <label for="remember" class="text-sm font-medium text-slate-700">Remember me</label>
                </div>

                <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Login</button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Don't have an account? <a href="{{ route('register') }}" class="font-semibold text-blue-700 hover:text-blue-800 hover:underline">Register here</a>
            </p>
        </div>
        </div>
    </div>

</x-layouts.app>
