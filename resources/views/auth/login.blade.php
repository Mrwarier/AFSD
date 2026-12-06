<x-layouts.app title="Login">

    <div class="auth-container">
        <div class="page-header">
            <h1>Login</h1>
        </div>

        <div class="card">
            <form action="{{ route('login') }}" method="POST">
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

                <div class="checkbox-group">
                    <input type="checkbox" id="remember" name="remember" value="1" @checked(old('remember'))>
                    <label for="remember">Remember me</label>
                </div>

                <button type="submit" class="btn btn-primary">Login</button>
            </form>

            <p class="auth-footer-link">
                Don't have an account? <a href="{{ route('register') }}">Register here</a>
            </p>
        </div>
    </div>

</x-layouts.app>
