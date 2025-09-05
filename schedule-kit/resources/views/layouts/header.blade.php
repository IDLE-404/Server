<header class="header" id="header">
    <div class="logo">
        <h2>KIT Schedule</h2>
    </div>
    <div class="login">
        @if (Auth::check())
            <p>{{ Auth::user()->role }}</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout_btn">Выйти</button>
            </form>
        @else
            <!-- Гость -->
            <a href="{{ route('login') }}">Войти</a>
        @endif
    </div>
</header>