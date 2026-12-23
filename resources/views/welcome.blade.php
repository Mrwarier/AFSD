<x-layouts.app title="Home">

    <div class="mb-6">
        <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Training Institute Management System</h1>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <p class="mb-4 leading-relaxed text-slate-600">
            Welcome to the Training Institute Management System (TIMS). Manage your training courses and student records securely from one place.
        </p>

        @auth
            <p class="mb-5 text-slate-600">
                Signed in as <strong class="font-semibold text-slate-900">{{ auth()->user()->name }}</strong>
                <span class="ml-1 inline-flex rounded-full {{ auth()->user()->role === 'admin' ? 'bg-emerald-100 text-emerald-800' : 'bg-sky-100 text-sky-800' }} px-2.5 py-1 text-xs font-medium">
                    {{ ucfirst(auth()->user()->role) }}
                </span>
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">View Courses</a>
                <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">View Students</a>
            </div>
        @else
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">Login</a>
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">Register</a>
            </div>
        @endauth
    </div>

</x-layouts.app>
