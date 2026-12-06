<x-layouts.app title="Home">

    <div class="page-header">
        <h1>Training Institute Management System</h1>
    </div>

    <div class="card">
        <p style="margin-bottom: 16px; line-height: 1.6;">
            Welcome to the Training Institute Management System (TIMS). Manage your training courses and student records securely from one place.
        </p>

        @auth
            <p style="margin-bottom: 20px; color: #555;">
                Signed in as <strong>{{ auth()->user()->name }}</strong>
                <span class="badge {{ auth()->user()->role === 'admin' ? 'badge-success' : 'badge-info' }}">
                    {{ ucfirst(auth()->user()->role) }}
                </span>
            </p>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="{{ route('courses.index') }}" class="btn btn-primary">View Courses</a>
                <a href="{{ route('students.index') }}" class="btn btn-success">View Students</a>
            </div>
        @else
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                <a href="{{ route('register') }}" class="btn btn-success">Register</a>
            </div>
        @endauth
    </div>

</x-layouts.app>
