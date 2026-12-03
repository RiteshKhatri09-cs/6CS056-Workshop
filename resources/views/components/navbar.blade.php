<nav class="navbar">

    <a href="{{ url('/') }}" class="brand">
        Training Institute
    </a>

    <div>

        @auth

            <span style="color: white;">
                Welcome, {{ Auth::user()->name }}
            </span>

            <a href="{{ route('students.index') }}"
                class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                Students
            </a>

            <a href="{{ route('courses.index') }}"
                class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                Courses
            </a>

            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>

        @else

            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>

        @endauth

    </div>

</nav>