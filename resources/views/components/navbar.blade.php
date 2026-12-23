<nav class="bg-slate-900 text-white shadow-sm">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-4 px-4 py-4 md:flex-row md:items-center md:justify-between md:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3 text-lg font-bold tracking-tight text-white transition hover:text-blue-200">
            <span class="text-2xl" aria-hidden="true">🎓</span>
            <span>Training Institute <span class="text-blue-300">Management System</span></span>
        </a>
        <ul class="flex flex-col gap-1 md:flex-row md:items-center md:gap-2">
            @auth
                <li>
                    <a href="{{ route('courses.index') }}"
                       class="block rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-slate-700 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Courses
                    </a>
                </li>
                <li>
                    <a href="{{ route('students.index') }}"
                       class="block rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-slate-700 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Students
                    </a>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="inline-flex">
                        @csrf
                        <button type="submit" class="block rounded-md px-3 py-2 text-left text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">Logout</button>
                    </form>
                </li>
            @endauth

            @guest
                <li>
                    <a href="{{ route('register') }}"
                       class="block rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('register') ? 'bg-slate-700 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Register
                    </a>
                </li>
                <li>
                    <a href="{{ route('login') }}"
                       class="block rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-slate-700 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Login
                    </a>
                </li>
            @endguest
        </ul>
    </div>
</nav>
