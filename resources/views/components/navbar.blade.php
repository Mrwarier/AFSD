<nav class="navbar">
    <a href="{{ route('home') }}" class="navbar-brand">🎓 TIMS</a>
    <ul class="navbar-nav">
        @auth
            <li>
                <a href="{{ route('courses.index') }}"
                   class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                    Courses
                </a>
            </li>
            <li>
                <a href="{{ route('students.index') }}"
                   class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                    Students
                </a>
            </li>
            <li>
                <form action="{{ route('logout') }}" method="POST" class="inline-form">
                    @csrf
                    <button type="submit" class="navbar-logout-btn">Logout</button>
                </form>
            </li>
        @endauth

        @guest
            <li>
                <a href="{{ route('register') }}"
                   class="{{ request()->routeIs('register') ? 'active' : '' }}">
                    Register
                </a>
            </li>
            <li>
                <a href="{{ route('login') }}"
                   class="{{ request()->routeIs('login') ? 'active' : '' }}">
                    Login
                </a>
            </li>
        @endguest
    </ul>
</nav>
