<x-layouts.app title="Register">

    <div class="auth-container">
        <div class="page-header">
            <h1>Register</h1>
        </div>

        <div class="card">
            <form action="{{ route('register') }}" method="POST">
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

                <button type="submit" class="btn btn-success">Register</button>
            </form>

            <p class="auth-footer-link">
                Already have an account? <a href="{{ route('login') }}">Login here</a>
            </p>
        </div>
    </div>

</x-layouts.app>
